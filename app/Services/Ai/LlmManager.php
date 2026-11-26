<?php

namespace App\Services\Ai;

use App\Models\AiCall;
use App\Support\SafeUrl;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class LlmManager
{
    /**
     * 通过 OpenAI 兼容协议调用大模型（DeepSeek / GLM / Kimi / OpenAI 等）。
     *
     * @param  array<int, array{role: string, content: string}>  $messages
     * @param  string  $tier  能力档位，见 config/ai.php tiers
     *
     * @throws RuntimeException 未配置或调用失败
     */
    public function chat(
        array $messages,
        string $purpose = 'chat',
        string $tier = 'chat',
        float $temperature = 0.7,
    ): string {
        return $this->chatResult($messages, $purpose, $tier, $temperature)['content'];
    }

    /**
     * 与 chat() 相同，但返回完整元数据：finish_reason（length=被长度上限截断）
     * 与原始响应体。长文生成（写作室正文）需要感知截断与留档排障。
     *
     * @return array{content: string, finish_reason: ?string, raw: string}
     *
     * @throws RuntimeException 未配置或调用失败
     */
    public function chatResult(
        array $messages,
        string $purpose = 'chat',
        string $tier = 'chat',
        float $temperature = 0.7,
    ): array {
        $providerName = config("ai.tiers.{$tier}", config('ai.tiers.chat'));
        $provider = config("ai.providers.{$providerName}");

        if (! $provider || blank($provider['key'] ?? null)) {
            // 抛错文案面向运营小白：所有 AI 功能（写作室/填充/翻译/FAQ/自动 SEO）共用此处
            throw new RuntimeException(
                'AI 服务还没配置好：请联系管理员，在「插件中心 → AI 内容写作 → 设置」里填入 AI 接口密钥并保存。'
            );
        }

        $response = $this->send($provider, $messages, $temperature, $providerName);

        $ok = $response->successful();
        $json = (array) $this->decodeBody((string) $response->body());

        AiCall::create([
            'provider' => $providerName,
            'model' => $provider['model'],
            'purpose' => $purpose,
            'prompt_tokens' => data_get($json, 'usage.prompt_tokens', 0),
            'completion_tokens' => data_get($json, 'usage.completion_tokens', 0),
            'status' => $ok ? 'ok' : 'failed',
            'error' => $ok ? null : $this->redact((string) $response->body()),
        ]);

        if (app()->environment('local', 'testing')) {
            logger()->info('llm resp', [
                'status' => $response->status(),
                'body' => mb_substr((string) $response->body(), 0, 60),
                'url_used' => rtrim((string) $provider['base_url'], '/').'/chat/completions',
                'model' => $provider['model'],
            ]);
        }

        if (! $ok) {
            throw new RuntimeException(
                "LLM 调用失败 [{$providerName}]：".mb_substr($this->redact((string) $response->body()), 0, 300)
            );
        }

        return [
            'content' => (string) data_get($json, 'choices.0.message.content', ''),
            'finish_reason' => data_get($json, 'choices.0.finish_reason'),
            'raw' => (string) $response->body(),
        ];
    }

    /**
     * 发起请求。
     *
     * 两道防线：
     *   1. base_url 必须是 http/https 且不得指向回环/链路本地（云元数据）等保留地址，
     *      否则 API Key 会被送到攻击者主机，或让服务端去打内网端点；
     *   2. 显式给出 max_tokens，避免模型一路生成到供应商输出上限（成本不可控）。
     */
    protected function send(array $provider, array $messages, float $temperature, string $providerName): Response
    {
        $baseUrl = rtrim((string) ($provider['base_url'] ?? ''), '/');

        $reason = SafeUrl::reason(
            $baseUrl,
            (bool) config('ai.allow_private_hosts', false)
        );

        if ($reason !== null) {
            // 提示里不要回显完整地址（可能含内网拓扑信息）
            throw new RuntimeException(
                "AI 接口地址不可用（{$providerName}）：{$reason}。"
                .'若确为自建内网模型，请在 .env 设置 AI_ALLOW_PRIVATE_HOSTS=true 后重试。'
            );
        }

        $payload = [
            'model' => $provider['model'],
            'messages' => $messages,
            'temperature' => $temperature,
            // 必须显式关闭流式：部分中转网关默认返回 SSE 文本流，
            // 而 chat() 的调用方都要求一次性拿到完整字符串。
            // decodeBody 虽有 SSE 重组兜底，但重组只拼 delta.content，
            // 遇 reasoning_content 分块会得到残缺文本（表现为「AI 返回无法解析」）。
            'stream' => false,
        ];

        $maxTokens = (int) config('ai.max_tokens', 0);

        if ($maxTokens > 0) {
            $payload['max_tokens'] = $maxTokens;
        }

        return Http::withToken($provider['key'])
            ->timeout(config('ai.timeout', 120))
            ->retry((int) config('ai.retries', 2), 2000, throw: false)
            ->post($baseUrl.'/chat/completions', $payload);
    }

    /**
     * 解析上游响应体，容忍中转/代理的三类非标准形态。
     *
     * 正规 OpenAI 兼容 API 在非流式请求下返回纯 JSON。实测中转常见三种劣化：
     *   1. JSON 尾部追加流式终止符 `data: [DONE]`（严格 json_decode 返回 null）；
     *   2. 无视 stream=false，直接返回 SSE 流（text/event-stream，多个
     *      `data: {chunk}` 行 + 结尾 `data: [DONE]`）——需按 delta 重组；
     *   3. 正常纯 JSON（严格解析直接命中）。
     * 任一形态解析失败都会让 content 取不到，表现为「AI 返回无法解析」
     * （线上实锤：自建中转 glm 通道是形态 1、MiniMax 通道是形态 2）。
     *
     * @return array<string, mixed>
     */
    protected function decodeBody(string $body): array
    {
        $decoded = json_decode($body, true);

        if (is_array($decoded)) {
            return $decoded;
        }

        // 形态 2：SSE 流——逐行取 data: 后的 chunk，拼 delta.content，
        // 重组为标准非流式结构（finish_reason/usage 取最后一个带值的 chunk）
        $content = '';
        $finish = null;
        $usage = [];

        foreach (preg_split('/\R/', $body) ?: [] as $line) {
            $line = trim($line);

            if (! str_starts_with($line, 'data:')) {
                continue;
            }

            $payload = trim(substr($line, 5));

            if ($payload === '' || stripos($payload, '[DONE]') !== false) {
                continue;
            }

            $chunk = json_decode($payload, true);

            if (! is_array($chunk)) {
                continue;
            }

            $delta = $chunk['choices'][0]['delta'] ?? null;

            if (is_array($delta) && isset($delta['content'])) {
                $content .= (string) $delta['content'];
            } elseif (is_array($delta) && isset($delta['reasoning_content'])) {
                // 推理模型（如 MiniMax-M3）在部分网关下把正文放在
                // reasoning_content 分块里。只拼 content 会得到残缺文本。
                $content .= (string) $delta['reasoning_content'];
            }

            foreach ((array) ($chunk['choices'] ?? []) as $choice) {
                if (! empty($choice['finish_reason'])) {
                    $finish = (string) $choice['finish_reason'];
                }
            }

            if (! empty($chunk['usage']) && is_array($chunk['usage'])) {
                $usage = $chunk['usage'];
            }
        }

        if ($content !== '' || $finish !== null) {
            return [
                'choices' => [['message' => ['content' => $content], 'finish_reason' => $finish]],
                'usage' => $usage,
            ];
        }

        // 形态 1：剥掉流式终止符及其后的全部尾巴（真换行、字面 "\n"、SSE 残片都不要），
        // 再去掉紧贴 JSON 的 `data:` 前缀。不用 $ 锚：字面 "\n"（反斜杠+n 两个普通
        // 字符）不被 $ 认作行尾。
        $pos = stripos($body, '[DONE]');
        $cleaned = $pos !== false ? substr($body, 0, $pos) : $body;
        $cleaned = preg_replace('/\s*data:\s*$/i', '', $cleaned) ?? $cleaned;
        $decoded = json_decode(rtrim($cleaned, " \t\r\n"), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * 脱敏上游返回体：抹掉可能出现在报错里的密钥片段。
     *
     * 原始报错会被存进 ai_calls 表并回显到后台界面，
     * 上游/代理的细节（含 URL、请求头片段）不该原样外泄。
     */
    protected function redact(string $body): string
    {
        $redacted = preg_replace('/(sk-[A-Za-z0-9_\-]{8})[A-Za-z0-9_\-]+/', '$1***', $body) ?? $body;
        $redacted = preg_replace('/(GOCSPX-[A-Za-z0-9_\-]{4})[A-Za-z0-9_\-]+/', '$1***', $redacted) ?? $redacted;
        $redacted = preg_replace('/("?(?:api[_-]?key|authorization|token)"?\s*[:=]\s*"?)[^"\s,}]{6,}/i', '$1***', $redacted) ?? $redacted;

        return $redacted;
    }
}
