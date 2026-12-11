<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use App\Models\Post;

/**
 * 面包屑构建器：产出视觉面包屑与 BreadcrumbList JSON-LD 共用的数据。
 *
 * 为什么要结构化数据：Google 搜索结果会用 URL 片段当面包屑，
 * 但只有页面提供 BreadcrumbList，引擎才认得层级顺序（指南 fundamentals/seo-starter-guide 明确提到）。
 * 视觉面包屑早已存在（products/show、blog/show、categories/show），
 * 这里把同一套层级喂给 JSON-LD，保证两者一致。
 */
class Breadcrumb
{
    /**
     * @return array<int, array{name: string, url: string}>
     */
    public static function forModel(mixed $model): array
    {
        $crumbs = [
            ['name' => __('site.nav.home'), 'url' => localized_route('home')],
        ];

        if ($model instanceof Product) {
            $crumbs[] = ['name' => __('site.nav.products'), 'url' => localized_route('products.index')];

            if ($model->category) {
                $crumbs[] = [
                    'name' => (string) $model->category->getTranslation('name', app()->getLocale()),
                    'url' => localized_route('categories.show', ['slug' => $model->category->slug]),
                ];
            }

            $crumbs[] = [
                'name' => trim((string) $model->getTranslation('name', app()->getLocale())),
                'url' => localized_route('products.show', ['slug' => $model->slug]),
            ];
        } elseif ($model instanceof Category) {
            $crumbs[] = ['name' => __('site.nav.products'), 'url' => localized_route('products.index')];
            $crumbs[] = [
                'name' => trim((string) $model->getTranslation('name', app()->getLocale())),
                'url' => localized_route('categories.show', ['slug' => $model->slug]),
            ];
        } elseif ($model instanceof Post) {
            $crumbs[] = ['name' => __('site.nav.blog'), 'url' => localized_route('blog.index')];
            $crumbs[] = [
                'name' => trim((string) $model->getTranslation('title', app()->getLocale())),
                'url' => localized_route('blog.show', ['slug' => $model->slug]),
            ];
        }

        return $crumbs;
    }

    /**
     * BreadcrumbList JSON-LD 图。最后一项不带 item（当前页）。
     *
     * @param  array<int, array{name: string, url: string}>  $crumbs
     * @return array<string, mixed>
     */
    public static function jsonLd(array $crumbs): array
    {
        $items = [];
        $count = count($crumbs);

        foreach ($crumbs as $i => $c) {
            $item = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $c['name'],
            ];
            if ($i < $count - 1) {
                $item['item'] = $c['url'];
            }
            $items[] = $item;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }
}
