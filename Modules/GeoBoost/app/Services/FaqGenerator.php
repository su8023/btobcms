<?php

namespace Modules\GeoBoost\Services;

use App\Models\Post;
use App\Services\Ai\LlmManager;
use App\Support\PluginGuard;
use Modules\AiContentWriter\Services\ArticleStudio;
use Modules\AiContentWriter\Support\JsonExtractor;
use Modules\AiContentWriter\Support\LlmOutput;
use Modules\GeoBoost\Models\GeoFaq;

/**
 * FAQ 生成器：文章正文 → N 组买家问答（FAQPage JSON-LD + 前台渲染共用）。
 * 生成结果整体替换该语言已有的 AI 来源 FAQ（manual 来源不动）。
 */
class FaqGenerator
{
    /**
     * 单次 LLM 调用生成的条数上限。
     *
     * ponytail: ai.max_tokens=4000（生产全局上限）。阿拉伯语/俄语 8 条 × 80 词
     * 的输出必然超过这个上限，模型被截断 → JSON 不完整 → 解析失败。
     * 分批生成把单次输出压到安全线内；命中 finish_reason=length 时再自动降批。
     * 想一次多出条就调大 ai.max_tokens，但那是全局成本上限。
     */
    private const BATCH_SIZE = 4;

    private const MIN_BATCH_SIZE = 2;

    public function __construct(
        private readonly LlmManager $llm,
    ) {
        if (PluginGuard::available(ArticleStudio::class, 'AiContentWriter')) {
            ArticleStudio::applyCustomProvider();
        }
    }

    /**
     * 为文章生成 FAQ 并落库，返回写入条数。
     *
     * @throws \RuntimeException AI 返回无法解析时
     */
    public function generateFor(Post $post, string $locale): int
    {
        $content = (string) $post->getTranslation('content', $locale, false);
        if ($content === '') {
            throw new \RuntimeException('该语言还没有正文，先填充内容再生成 FAQ');
        }

        $content = mb_substr(strip_tags($content), 0, 6000);

        $count = (int) config('geo-boost.faq_count', 5);
        $title = (string) $post->getTranslation('title', $locale, false);

        $faqs = collect();
        $lastRaw = '';

        // 分批：每批 BATCH_SIZE 条，避免输出 token 超限被截断
        $batches = (int) ceil($count / self::BATCH_SIZE);
        for ($batch = 0; $batch < $batches; $batch++) {
            $want = min(self::BATCH_SIZE, $count - ($batch * self::BATCH_SIZE));
            $result = $this->generateBatch($title, $content, $locale, $want);
            $faqs = $faqs->concat($result['faqs']);
            $lastRaw = $result['raw'] !== '' ? $result['raw'] : $lastRaw;
        }

        if ($faqs->isEmpty()) {
            $dump = LlmOutput::dumpRaw($lastRaw, 'geoboost-faq');

            throw new \RuntimeException("AI 返回的 FAQ 无法解析（重试后仍失败），原始响应已存档：{$dump}");
        }

        \DB::transaction(function () use ($post, $locale, $faqs): void {
            // 只替换 AI 来源：人工编辑过的 FAQ 保留
            GeoFaq::where('faqable_type', Post::class)
                ->where('faqable_id', $post->id)
                ->where('locale', $locale)
                ->where('source', 'ai')
                ->delete();

            foreach ($faqs->values() as $i => $faq) {
                GeoFaq::create([
                    'faqable_type' => Post::class,
                    'faqable_id' => $post->id,
                    'locale' => $locale,
                    'sort' => $i,
                    'question' => mb_substr((string) $faq['q'], 0, 500),
                    'answer' => (string) $faq['a'],
                    'source' => 'ai',
                ]);
            }
        });

        cache()->forget('geoboost.faqs.'.$post->id.'.'.$locale);

        return $faqs->count();
    }

    /**
     * 生成一批 FAQ。
     *
     * @return array{faqs: array<int, array{q: string, a: string}>, raw: string}
     */
    protected function generateBatch(string $title, string $content, string $locale, int $want): array
    {
        $prompt = <<<PROMPT
根据以下文章生成 {$want} 组海外买家常见问答（{$locale}）。

标题：{$title}
正文：
{$content}

要求：
1. 问题来自采购决策场景：MOQ、交期、认证、定制、物流、售后等；
2. 答案 40~60 词，信息密度高，可直接被 AI 搜索引擎引用；
3. 不编造具体参数；
4. 只输出 JSON，不要任何解释文字：{"faqs":[{"q":"...","a":"..."}]}
PROMPT;

        $lastRaw = '';
        $batchSize = $want;

        while ($batchSize >= self::MIN_BATCH_SIZE) {
            $raw = $this->llm->chat([
                ['role' => 'system', 'content' => '你是 B2B 外贸 SEO 专家。只输出 JSON，不要输出任何其他文本或代码块标记。'],
                ['role' => 'user', 'content' => $prompt],
            ], purpose: 'geo.faq');

            $lastRaw = $raw;

            $data = json_decode($this->extractJson($raw), true);
            $faqs = collect($data['faqs'] ?? [])->filter(
                fn ($f) => is_array($f) && filled($f['q'] ?? null) && filled($f['a'] ?? null),
            );

            if ($faqs->isNotEmpty()) {
                return ['faqs' => $faqs->all(), 'raw' => $lastRaw];
            }

            // 解析失败：降批重试（命中 max_tokens 截断时输出必然不完整）
            $batchSize = (int) floor($batchSize / 2);
        }

        LlmOutput::dumpRaw($lastRaw, 'geoboost-faq');

        return ['faqs' => [], 'raw' => $lastRaw];
    }

    protected function extractJson(string $raw): string
    {
        return JsonExtractor::extract($raw) ?? $raw;
    }
}
