<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Seo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PageController extends Controller
{
    public function contact()
    {
        return view('pages.contact', [
            'seo' => Seo::page('contact'),
        ]);
    }

    public function about()
    {
        // GEO：FAQPage 结构化数据 + 页面 FAQ（AI 引擎优先引用问答格式内容）
        $faq = collect(__('site.faq.items'))->map(fn (array $item) => [
            'q' => $item['q'],
            'a' => $item['a'],
        ]);

        return view('pages.about', [
            'seo' => Seo::page('about'),
            'faq' => $faq,
            // 注意：必须是图的列表（单个图也要包一层数组），布局按列表遍历输出
            'jsonLd' => $faq->isNotEmpty() ? [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $faq->map(fn (array $item) => [
                        '@type' => 'Question',
                        'name' => $item['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                    ])->values()->all(),
                ],
            ] : null,
        ]);
    }

    /**
     * FAQ 枢纽页：站点通用 FAQ + 最新采购指南的结构化问答（GEO「看得懂」门）。
     * 问答内容随日更文章流水线自动增长，无需人工维护。
     */
    public function faq()
    {
        $general = collect(__('site.faq.items'))
            ->filter(fn ($item) => is_array($item))
            ->map(fn (array $item) => [
                'q' => trim((string) ($item['q'] ?? '')),
                'a' => trim((string) ($item['a'] ?? '')),
            ])
            ->filter(fn (array $item) => $item['q'] !== '' && $item['a'] !== '')
            ->values();

        $grouped = collect();

        if (Schema::hasTable('geo_faqs')) {
            // 只取窄列（title/slug），posts 单行 content 可达 15MB+，全列加载会撞排序内存上限
            $posts = Post::query()
                ->published()
                ->where('type', 'post')
                ->orderByDesc('published_at')
                ->limit(12)
                ->get(['id', 'slug', 'title']);

            if ($posts->isNotEmpty()) {
                $rows = collect(DB::table('geo_faqs')
                    ->where('faqable_type', 'App\Models\Post')
                    ->where('locale', app()->getLocale())
                    ->whereIn('faqable_id', $posts->pluck('id'))
                    ->orderBy('faqable_id')
                    ->orderBy('sort')
                    ->get(['faqable_id', 'question', 'answer']));

                $grouped = $posts
                    ->map(function ($post) use ($rows) {
                        $items = $rows
                            ->where('faqable_id', $post->id)
                            ->take(8)
                            ->map(fn ($row) => [
                                'q' => trim(strip_tags((string) $row->question)),
                                'a' => trim(strip_tags((string) $row->answer)),
                            ])
                            ->filter(fn (array $item) => $item['q'] !== '' && $item['a'] !== '')
                            ->values();

                        return [
                            'title' => (string) $post->title,
                            'url' => localized_route('blog.show', ['slug' => $post->slug]),
                            'items' => $items,
                        ];
                    })
                    ->filter(fn (array $group) => $group['items']->isNotEmpty())
                    ->values();
            }
        }

        $allFaq = $general->concat($grouped->flatMap(fn (array $group) => $group['items']));

        return view('pages.faq', [
            'seo' => Seo::page('faq'),
            'general' => $general,
            'grouped' => $grouped,
            // 注意：必须是图的列表（单个图也要包一层数组），布局按列表遍历输出
            'jsonLd' => $allFaq->isNotEmpty() ? [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $allFaq->take(30)->map(fn (array $item) => [
                        '@type' => 'Question',
                        'name' => $item['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                    ])->values()->all(),
                ],
            ] : null,
        ]);
    }

    /**
     * 询盘篮（RFQ）：列出已选产品并统一提交询盘，页面本身不收录。
     */
    public function basket()
    {
        return view('basket', [
            'noindex' => true,
        ]);
    }
    public function privacy()
    {
        return view('pages.legal', [
            'kind' => 'privacy',
            'seo' => Seo::page('privacy'),
        ]);
    }

    public function terms()
    {
        return view('pages.legal', [
            'kind' => 'terms',
            'seo' => Seo::page('terms'),
        ]);
    }
}
