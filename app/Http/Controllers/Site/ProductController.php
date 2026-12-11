<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Seo;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::published()
            ->with(['category', 'images'])
            ->when($q !== '', function ($query) use ($q) {
                // name 是多语言 JSON 列：直接在整列上 LIKE 会跨语言命中
                // （搜 "de" 命中任何含 "de" 的语言名），且结果渲染成当前语言后看起来不匹配。
                // 改为只在当前语言的键内做前缀无关的包含匹配。
                //
                // core_keywords / hot_trending_keywords 是单语（英文）关键词数组，
                // 不做语言切分：整列 CAST 后做包含匹配即可。
                $like = '%'.mb_strtolower($q).'%';

                $query->where(function ($query) use ($like) {
                    $query->whereRaw(
                        'json_extract(name, ?) like ?',
                        ['$."'.app()->getLocale().'"', $like]
                    )
                        ->orWhereRaw('cast(core_keywords as char) like ?', [$like])
                        ->orWhereRaw('cast(hot_trending_keywords as char) like ?', [$like]);
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'q' => $q,
            'hotChips' => Product::hotKeywordChips(2),
            'seo' => Seo::page('products.index'),
        ]);
    }

    public function show(string $slug)
    {
        $product = Product::published()
            ->with(['category', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->increment('views');

        $related = Product::published()
            ->with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->take(4)
            ->get();

        $routeParams = ['slug' => $product->slug];
        $qa = $this->productQa($product);

        return view('products.show', [
            'product' => $product,
            'related' => $related,
            'hotChips' => Product::hotKeywordChips(5, $product->category_id),
            'seo' => Seo::for($product, 'products.show', $routeParams),
            'qa' => $qa,
            'jsonLd' => $this->productJsonLd($product, $qa),
        ]);
    }

    /**
     * 产品页"采购问答"（BLUF）：直接回答采购方最先问的 6 个问题，
     * 答案 <= ~150 字符并带参数，供 AI 摘要引用。数据全部来自产品字段，
     * 不生成任何未经记录的价格/认证承诺。
     *
     * @return array<int, array{q: string, a: string}>
     */
    private function productQa(Product $product): array
    {
        $specs = is_array($product->specs) ? $product->specs : [];
        $val = function (string $key, $fallback = null) use ($specs) {
            $v = $specs[$key] ?? null;
            if (is_array($v)) {
                $v = implode(', ', array_filter($v, 'is_scalar'));
            }
            return filled($v) ? (string) $v : (filled($fallback) ? (string) $fallback : null);
        };

        $qa = [];
        $moq = $val('moq', $product->moq);
        $cert = $val('certification', $product->certification);
        $lead = $val('lead_time', $product->lead_time);
        $aql = $val('aql', $product->aql);
        $port = $val('port');

        if ($moq) {
            $qa[] = ['q' => __('product_qa.moq_q'), 'a' => __('product_qa.moq_a', ['moq' => $moq])];
        }

        if ($product->price_min !== null) {
            $min = rtrim(rtrim((string) $product->price_min, '0'), '.');
            $max = $product->price_max !== null
                ? rtrim(rtrim((string) $product->price_max, '0'), '.')
                : $min;
            $qa[] = ['q' => __('product_qa.price_q'), 'a' => __('product_qa.price_a', [
                'currency' => (string) $product->currency,
                'min' => $min,
                'max' => $max,
            ])];
        }

        if ($lead) {
            $qa[] = ['q' => __('product_qa.lead_q'), 'a' => __('product_qa.lead_a', ['lead_time' => $lead])];
        }
        if ($cert) {
            $qa[] = ['q' => __('product_qa.cert_q'), 'a' => __('product_qa.cert_a', ['cert' => $cert])];
        }
        if ($aql) {
            $qa[] = ['q' => __('product_qa.qc_q'), 'a' => __('product_qa.qc_a', ['aql' => $aql])];
        }
        if ($port) {
            $qa[] = ['q' => __('product_qa.port_q'), 'a' => __('product_qa.port_a', ['port' => $port])];
        }

        return $qa;
    }

    /**
     * @param  array<int, array{q: string, a: string}>  $qa
     */
    private function productJsonLd(Product $product, array $qa = []): array
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => (string) ($product->summary ?? $product->name),
            'sku' => (string) ($product->sku ?? $product->slug),
            'brand' => ['@type' => 'Brand', 'name' => site_name()],
        ];

        // 规格也进结构化数据：AI 摘要更容易抽到参数与认证
        $props = [];
        foreach ((is_array($product->specs) ? $product->specs : []) as $code => $value) {
            $value = is_array($value) ? implode(', ', array_filter($value, 'is_scalar')) : $value;
            if (! is_scalar($value) || ! filled($value)) {
                continue;
            }
            $props[] = [
                '@type' => 'PropertyValue',
                'name' => ucfirst(str_replace('_', ' ', (string) $code)),
                'value' => (string) $value,
            ];
        }
        if ($props !== []) {
            $data['additionalProperty'] = $props;
        }

        if ($product->price_min !== null) {
            $data['offers'] = [
                '@type' => 'AggregateOffer',
                'priceCurrency' => $product->currency,
                'lowPrice' => (float) $product->price_min,
                'highPrice' => $product->price_max !== null ? (float) $product->price_max : (float) $product->price_min,
                'availability' => 'https://schema.org/InStock',
                'url' => localized_route('products.show', ['slug' => $product->slug]),
                ...(filled($product->moq) ? ['eligibleQuantity' => [
                    '@type' => 'QuantitativeValue',
                    'name' => 'MOQ',
                    'value' => $product->moq,
                ]] : []),
            ];
        }

        if ($qa !== []) {
            return [
                $data,
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(fn ($item) => [
                        '@type' => 'Question',
                        'name' => $item['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                    ], $qa),
                ],
            ];
        }

        return $data;
    }
}
