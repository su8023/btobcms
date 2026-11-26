<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * GEO「看得懂」门：面向 AI 爬虫的纯文本版页面（text/plain）。
 *
 * KB98 GEO SOP：AI 引擎解析不了富 HTML/JS 页面，参数表再密也白做。
 * 这里把类目页、标杆样品页、FAQ 页输出为结构化键值对 + 原子事实的
 * 纯文本版，由 llms.txt 与 sitemap-text.xml 同步收录。
 */
class TextPageController extends Controller
{
    /**
     * 类目页纯文本版：类目说明 + 全部标杆样品的关键采购参数。
     */
    public function category(string $slug): Response
    {
        $category = Category::query()
            ->where('status', true)
            ->where('slug', $slug)
            ->first();

        abort_if($category === null, 404);

        $locale = app()->getLocale();
        $htmlUrl = localized_route('categories.show', ['slug' => $category->slug]);

        $products = Product::published()
            ->where('category_id', $category->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $lines = [
            '# '.$category->getTranslation('name', $locale).' — factory-direct sourcing',
            '',
            'HTML page: '.$htmlUrl,
            'Text version of: '.$htmlUrl,
            'Site: '.site_name(),
            '',
            '## What this category covers',
            '',
            $this->plain($category->getTranslation('description', $locale)),
        ];

        if ($products->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Benchmark products ('.$products->count().')';
            $lines[] = '';
            $lines[] = 'Each entry: product name, MOQ, FOB price range, lead time, port, certifications, AQL standard.';

            foreach ($products as $product) {
                $lines[] = '';
                $lines[] = '### '.$product->getTranslation('name', $locale);

                foreach ($this->productFacts($product, $locale) as $fact) {
                    $lines[] = $fact;
                }

                $lines[] = 'Full specification sheet (text): '.localized_route('text.products.show', ['slug' => $product->slug]);
                $lines[] = 'HTML page: '.localized_route('products.show', ['slug' => $product->slug]);
            }
        }

        $lines[] = '';
        $lines[] = '## How to source from this category';
        $lines[] = '';
        $lines[] = '1. Send your target product, quantity and destination port via the inquiry form: '.localized_route('contact');
        $lines[] = '2. We match qualified factories in the manufacturing belt within 48 hours.';
        $lines[] = '3. You receive factory-direct quotations with neutral white-label specifications.';
        $lines[] = '4. Orders are inspected against AQL 2.5 (ISO 2859-1) before shipment.';
        $lines[] = '';
        $lines[] = 'Category text version: '.localized_route('text.categories.show', ['slug' => $category->slug]);

        return $this->textResponse($lines);
    }

    /**
     * 标杆样品页纯文本版：完整规格表（键值对，AI 可直接摘取）。
     */
    public function product(string $slug): Response
    {
        $product = Product::published()
            ->where('slug', $slug)
            ->first();

        abort_if($product === null, 404);

        $locale = app()->getLocale();
        $htmlUrl = localized_route('products.show', ['slug' => $product->slug]);
        $category = $product->category;

        $lines = [
            '# '.$product->getTranslation('name', $locale),
            '',
            'HTML page: '.$htmlUrl,
            'Text version of: '.$htmlUrl,
            'Site: '.site_name(),
        ];

        if ($category !== null) {
            $lines[] = 'Category: '.$category->getTranslation('name', $locale);
            $lines[] = 'Category page (text): '.localized_route('text.categories.show', ['slug' => $category->slug]);
        }

        $sku = trim((string) $product->sku);
        if ($sku !== '') {
            $lines[] = 'SKU: '.$sku;
        }

        $summary = $this->plain($product->getTranslation('summary', $locale));
        if ($summary !== '') {
            $lines[] = '';
            $lines[] = '## Summary';
            $lines[] = '';
            $lines[] = $summary;
        }

        $lines[] = '';
        $lines[] = '## Specifications';
        $lines[] = '';

        $facts = $this->productFacts($product, $locale);
        $lines = array_merge($lines, $facts ?: ['Contact us for the full specification sheet.']);

        $description = $this->plain($product->getTranslation('description', $locale));
        if ($description !== '') {
            $lines[] = '';
            $lines[] = '## Description';
            $lines[] = '';
            $lines[] = $description;
        }

        $lines[] = '';
        $lines[] = '## How to order (B2B)';
        $lines[] = '';
        $lines[] = '1. Submit an inquiry with your target quantity and destination port: '.localized_route('contact');
        $lines[] = '2. Factory-direct quotation within 48 hours (OEM/ODM supported).';
        $lines[] = '3. Pre-shipment inspection against AQL 2.5 (ISO 2859-1) with photo report.';
        $lines[] = '4. Export packing and worldwide shipping by sea, air or express.';
        $lines[] = '';
        if ($category !== null) {
            $lines[] = 'All products in this category (text): '.localized_route('text.categories.show', ['slug' => $category->slug]);
        } else {
            $lines[] = 'All products: '.localized_route('products.index');
        }

        return $this->textResponse($lines);
    }

    /**
     * FAQ 页纯文本版：站点通用 FAQ + 最新采购指南的结构化问答。
     */
    public function faq(): Response
    {
        $locale = app()->getLocale();

        $lines = [
            '# Buyer FAQ — '.site_name(),
            '',
            'HTML page: '.localized_route('faq'),
            'Text version of: '.localized_route('faq'),
            '',
            '## General questions',
            '',
        ];

        foreach ($this->generalFaq() as $item) {
            $lines[] = 'Q: '.$item['q'];
            $lines[] = 'A: '.$item['a'];
            $lines[] = '';
        }

        $lines[] = '## Sourcing guide FAQ';
        $lines[] = '';
        $lines[] = 'Questions and answers extracted from our sourcing guides:';

        $groups = $this->guideFaq(12, 8);

        foreach ($groups as $group) {
            $lines[] = '';
            $lines[] = '### From: '.$group['title'];
            $lines[] = 'Guide: '.$group['url'];
            $lines[] = '';

            foreach ($group['items'] as $item) {
                $lines[] = 'Q: '.$item['q'];
                $lines[] = 'A: '.$item['a'];
                $lines[] = '';
            }
        }

        if (empty($groups)) {
            $lines[] = '(No guide FAQ published yet.)';
            $lines[] = '';
        }

        return $this->textResponse($lines);
    }

    // ── 内部方法 ──────────────────────────────────────────────

    /**
     * 站点通用 FAQ（语言包，8 语已译）。
     *
     * @return array<int, array{q: string, a: string}>
     */
    private function generalFaq(): array
    {
        return collect(__('site.faq.items'))
            ->filter(fn ($item) => is_array($item))
            ->map(fn (array $item) => [
                'q' => $this->plain($item['q'] ?? ''),
                'a' => $this->plain($item['a'] ?? ''),
            ])
            ->filter(fn (array $item) => $item['q'] !== '' && $item['a'] !== '')
            ->values()
            ->all();
    }

    /**
     * 最新已发布文章的结构化问答（geo_faqs），按文章分组。
     *
     * @return array<int, array{title: string, url: string, items: array<int, array{q: string, a: string}>}>
     */
    private function guideFaq(int $postLimit, int $perPost): array
    {
        if (! Schema::hasTable('geo_faqs')) {
            return [];
        }

        $posts = Post::query()
            ->published()
            ->where('type', 'post')
            ->orderByDesc('published_at')
            ->limit($postLimit)
            ->get(['id', 'slug', 'title']);

        if ($posts->isEmpty()) {
            return [];
        }

        $rows = DB::table('geo_faqs')
            ->where('faqable_type', 'App\Models\Post')
            ->where('locale', app()->getLocale())
            ->whereIn('faqable_id', $posts->pluck('id'))
            ->orderBy('faqable_id')
            ->orderBy('sort')
            ->get(['faqable_id', 'question', 'answer']);

        $out = [];

        foreach ($posts as $post) {
            $items = $rows
                ->where('faqable_id', $post->id)
                ->take($perPost)
                ->map(fn ($row) => [
                    'q' => $this->plain((string) $row->question),
                    'a' => $this->plain((string) $row->answer),
                ])
                ->filter(fn (array $item) => $item['q'] !== '' && $item['a'] !== '')
                ->values();

            if ($items->isEmpty()) {
                continue;
            }

            $out[] = [
                'title' => (string) $post->title,
                'url' => localized_route('blog.show', ['slug' => $post->slug]),
                'items' => $items->all(),
            ];
        }

        return $out;
    }

    /**
     * 样品的原子化采购参数（键值对形态，AI 抽取准确率最高）。
     *
     * @return array<int, string>
     */
    private function productFacts(Product $product, string $locale): array
    {
        $facts = [];

        // specs JSON 是唯一事实源；缺列时回退到独立列
        $specs = is_array($product->specs) ? $product->specs : [];

        $simple = [
            'moq' => trim((string) ($specs['moq'] ?? $product->moq ?? '')),
            'price_range' => trim((string) ($specs['price_range'] ?? '')),
            'lead_time' => trim((string) ($specs['lead_time'] ?? $product->lead_time ?? '')),
            'port' => trim((string) ($specs['port'] ?? '')),
            'certification' => trim((string) ($specs['certification'] ?? $product->certification ?? '')),
            'aql' => trim((string) ($specs['aql'] ?? $product->aql ?? '')),
        ];

        if ($simple['moq'] !== '') {
            $facts[] = 'MOQ: '.$simple['moq'];
        }

        $range = $simple['price_range'];
        if ($range === '' && filled($product->price_min) && filled($product->price_max)) {
            $range = trim((string) $product->currency).' '.trim((string) $product->price_min).' - '.trim((string) $product->price_max);
        }
        if ($range !== '') {
            $facts[] = 'FOB price range: '.$range;
        }

        $unit = trim((string) $product->unit);
        if ($unit !== '' && isset($facts[0]) && str_starts_with($facts[0], 'MOQ:') && ! str_contains($facts[0], $unit)) {
            $facts[0] .= ' ('.$unit.')';
        }

        if ($simple['lead_time'] !== '') {
            $facts[] = 'Lead time: '.$simple['lead_time'];
        }
        if ($simple['port'] !== '') {
            $facts[] = 'Port: '.$simple['port'];
        }
        if ($simple['certification'] !== '') {
            $facts[] = 'Certifications: '.$simple['certification'];
        }
        if ($simple['aql'] !== '') {
            $facts[] = 'Inspection standard: '.$simple['aql'];
        }

        // specs 里的其余键（材质、公差、BOM 等）全部输出，AI 抽取的价值所在
        $known = ['moq', 'price_range', 'lead_time', 'port', 'certification', 'aql'];

        foreach ($specs as $key => $value) {
            if (in_array((string) $key, $known, true) || ! is_scalar($value)) {
                continue;
            }

            $label = ucfirst(str_replace(['_', '-'], ' ', (string) $key));
            $value = trim((string) $value);

            if ($value !== '') {
                $facts[] = $label.': '.$value;
            }
        }

        // 注：不输出 core_keywords/hot_trending_keywords —— 实测为全站通用热词池
        // （耳机产品挂着充电宝/充电器热词），写进规格表对 AI 抽取是误导性噪音。

        return $facts;
    }

    /**
     * HTML → 纯文本：去标签 + 折叠空白（含中文标点后的多余空格）。
     */
    private function plain(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/u', ' ', $text);
        $text = preg_replace('/\r/u', '', $text);
        $text = trim((string) $text);

        return $text;
    }

    private function textResponse(array $lines): Response
    {
        return response(implode("\n", $lines)."\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
