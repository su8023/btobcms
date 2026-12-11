<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;

/**
 * 服务页（/services）：核心服务能力详情 + 询盘转化。
 * 文案驱动自 lang/{locale}/services.php（8 语言）。
 */
class ServiceController extends Controller
{
    public function index()
    {
        return view('pages.services', [
            'services' => [
                ['icon' => 'M12 4v16m-8-8h16', 'title' => __('services.service_1_title'), 'text' => __('services.service_1_text')],
                ['icon' => 'M12 3l8 3v6c0 4.5-3.2 7.7-8 9-4.8-1.3-8-4.5-8-9V6l8-3Z', 'title' => __('services.service_2_title'), 'text' => __('services.service_2_text')],
                ['icon' => 'M5 18h14M5 14h14v4H5Zm2-4l1.5-6h9L18 13M8 13h8', 'title' => __('services.service_3_title'), 'text' => __('services.service_3_text')],
                ['icon' => 'M21 8l-9-5-9 5v8l9 5 9-5V8Z', 'title' => __('services.service_4_title'), 'text' => __('services.service_4_text')],
            ],
            // TDK 统一走 Seo::page（后台设置 → 语言包 → 配置），页面标题含关键词且 ≥25 字符
            'seo' => Seo::page('services.index'),
        ]);
    }

    /**
     * 钱页 A：/sourcing-agent-china —— 吃 "china sourcing agent" 商业意图词簇。
     * 正文按语种存在 lang/{locale}/money.php（nowdoc），FAQ 由 h3/p 自动提取成 FAQPage。
     */
    public function sourcingAgent()
    {
        return $this->moneyPage('sourcing_agent');
    }

    /**
     * 钱页 B：/verify-chinese-supplier-checklist —— 吃 "verify chinese supplier" 词簇。
     */
    public function verifySupplier()
    {
        return $this->moneyPage('verify_supplier');
    }

    /**
     * 长文钱页渲染：H1 + 语言包 HTML 正文 + 询盘表单 + FAQPage 结构化数据。
     */
    private function moneyPage(string $key)
    {
        $body = (string) __('money.'.$key.'_body');
        $h1 = (string) __('money.'.$key.'_h1');

        return view('pages.money', [
            'h1' => $h1,
            'body' => $body,
            'source' => $key,
            'seo' => Seo::page($key),
            'jsonLd' => $this->faqJsonLd($body),
        ]);
    }

    /**
     * 从正文里抽取 <h3>问题</h3><p>答案</p> 组，生成 FAQPage。
     * 钱页的 H3 只有 FAQ 段使用，因此不会误抓正文小标题。
     */
    private function faqJsonLd(string $body): ?array
    {
        if (preg_match_all('#<h3[^>]*>(.*?)</h3>\s*<p[^>]*>(.*?)</p>#s', $body, $rows, PREG_SET_ORDER) === 0) {
            return null;
        }

        $items = [];
        foreach ($rows as $row) {
            $q = trim(html_entity_decode(strip_tags($row[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $a = trim(html_entity_decode(strip_tags($row[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($q === '' || $a === '') {
                continue;
            }
            $items[] = [
                '@type' => 'Question',
                'name' => $q,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a],
            ];
        }

        return $items === [] ? null : [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $items,
        ];
    }
}
