<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Lang;

/**
 * SEO 元信息解析器：优先读 SeoMeta 覆盖值，其次内容摘要，最后回退到配置模板。
 */
class Seo
{
    /**
     * 模型页（产品/分类/文章）的 SEO 信息包。
     *
     * @return array{title: string, description: string, canonical: string, alternates: array<string, string>, og: array<string, string>}
     */
    public static function for(Model $model, string $routeName, array $routeParams = []): array
    {
        $locale = app()->getLocale();
        $site = (string) site_name();

        $type = match (true) {
            $model instanceof Product => 'product',
            $model instanceof Category => 'category',
            $model instanceof Post => 'post',
            default => 'page',
        };

        $nameField = $type === 'post' ? 'title' : 'name';
        $descField = match ($type) {
            'post' => 'excerpt',
            'category' => 'description',
            default => 'summary',
        };

        $name = trim((string) $model->getTranslation($nameField, $locale));
        $summary = self::plainText($model->getTranslation($descField, $locale));

        $categoryName = '';
        if ($model instanceof Product && $model->category) {
            $categoryName = trim((string) $model->category->getTranslation('name', $locale));
        }

        $replace = [
            '{name}' => $name,
            '{site}' => $site,
            '{category}' => $categoryName ?: $name,
            '{moq}' => (string) ($model->moq ?? ''),
        ];

        $meta = method_exists($model, 'seoMeta') ? $model->seoMeta : null;

        // 优先级：单条 seoMeta → 当前语言语言包模板（seo.<type>.title）→ config 兜底
        // 语言包模板是 8 语本地化的，否则产品页标题里的
        // "Manufacturer & Supplier" 在 /de、/ru 页面上仍是英文。
        $langTitleTpl = Lang::has("seo.{$type}.title", $locale)
            ? strtr((string) __("seo.{$type}.title"), $replace)
            : null;

        $title = trim((string) ($meta?->getTranslation('title', $locale) ?? ''));
        if ($title === '') {
            $title = $langTitleTpl ?? strtr((string) config("site.seo.{$type}.title", '{name} | {site}'), $replace);
        }

        $langDescTpl = Lang::has("seo.{$type}.description", $locale)
            ? strtr((string) __("seo.{$type}.description"), $replace)
            : null;

        $description = trim((string) ($meta?->getTranslation('description', $locale) ?? ''));
        if ($description === '') {
            $description = $summary !== ''
                ? $summary
                : ($langDescTpl ?? strtr((string) config("site.seo.{$type}.description", ''), $replace));
        }

        return self::bag(
            $title,
            $description,
            $routeName,
            $routeParams,
            $type === 'post' ? 'article' : 'product',
            Breadcrumb::forModel($model),
        );
    }

    /**
     * 静态页面（首页/列表/联系页）的 SEO 信息包。
     *
     * @param  string  $key  配置键，同时也是路由名，如 home / products.index / contact
     */
    public static function page(string $key): array
    {
        $locale = app()->getLocale();
        $cfg = config("site.seo.{$key}") ?? [];
        $site = (string) site_name();

        // 优先级：后台设置的每语言文案 → 当前语言的语言包模板 → 配置模板（英文兜底）
        // 后台把字段清空时存的是空串（不是 null），所以必须显式判空，
        // 否则 ?? 不会回退，首页会直接输出 <title></title>。
        $settingTitle = self::blankToNull(site_setting("seo.{$key}.title.{$locale}"));
        $settingDescription = self::blankToNull(site_setting("seo.{$key}.description.{$locale}"));

        $langTitle = Lang::has("seo.{$key}.title", $locale)
            ? strtr((string) __("seo.{$key}.title"), ['{site}' => $site])
            : null;
        $langDescription = Lang::has("seo.{$key}.description", $locale)
            ? strtr((string) __("seo.{$key}.description"), ['{site}' => $site])
            : null;

        $title = $settingTitle ?? $langTitle ?? strtr((string) ($cfg['title'] ?? $site), ['{site}' => $site]);
        $description = $settingDescription ?? $langDescription ?? strtr((string) ($cfg['description'] ?? ''), ['{site}' => $site]);

        $pageCrumbs = [
            ['name' => __('site.nav.home'), 'url' => localized_route('home')],
        ];
        if ($title !== '') {
            $pageCrumbs[] = ['name' => $title, 'url' => localized_route($key)];
        }

        return self::bag($title, $description, $key, [], 'website', $pageCrumbs);
    }

    /**
     * 空串视为「未设置」。
     *
     * 后台表单清空字段后存的是 ''，而 ?? 只跳过 null：
     * 直接用 ?? 链会让空串赢下优先级，首页输出空的 <title>。
     */
    private static function blankToNull(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /**
     * 富文本摘要转纯文本。
     *
     * 分类 description 是 RichEditor（存 HTML），产品 summary / 文章 excerpt 是 textarea。
     * 但 meta description 必须是纯文本：直接吐 HTML 会让 Google 抓到
     * `<p></p>` 这种编辑器空内容占位——线上 9 个分类页的 description 就这么变成了 7 字符。
     *
     * 只剥真正的标签（`</?[a-z]...>`），不用 strip_tags：后者会把正文里的
     * "MOQ<100"、"Lead <5 days" 一起吃掉。
     */
    private static function plainText(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $text = preg_replace('/<\/?[a-z][a-z0-9]*(?:\s[^<>]*)?>/i', '', $value) ?? $value;
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    /**
     * @param  array<string, string>  $routeParams
     * @return array{title: string, description: string, canonical: string, alternates: array<string, string>, og: array<string, string>}
     */
    private static function bag(string $title, string $description, string $routeName, array $routeParams, string $ogType, array $breadcrumbs = []): array
    {
        $canonical = localized_route($routeName, $routeParams);

        return [
            'title' => $title,
            'description' => mb_substr($description, 0, 300),
            'canonical' => $canonical,
            'alternates' => locale_alternates($routeName, $routeParams),
            'breadcrumbs' => $breadcrumbs,
            'og' => [
                'title' => $title,
                'description' => $description,
                'type' => $ogType,
                'url' => $canonical,
                'image' => self::ogImage($routeName, $routeParams),
            ],
        ];
    }

    /**
     * 每页专属的 og:image。
     *
     * 背景：全站此前只输出 images/og-default.png 一张默认图 → 搜索结果与社交分享
     * 没有任何差异化，AI 抓取器也取不到页面级图像语义。
     * 规则：
     *   - 文章页   → public/images/og/post-<slug>.jpg
     *   - 产品页   → public/images/og/product-<slug>.jpg（缺失时回退 page-home）
     *   - 静态页   → public/images/og/page-<key>.jpg（缺失时回退 page-home）
     *   - 分类页   → page-products
     * 找不到就返回 null，让 partial 落到默认图。
     */
    private static function ogImage(string $routeName, array $routeParams): ?string
    {
        $public = '/public/images/og';
        $slug = (string) ($routeParams['slug'] ?? '');

        $candidates = [];

        // 注意：blog.index 也含 "blog."，所以要先判定「单条详情页」再回退到静态页。
        if ($routeName === 'blog.show') {
            $candidates[] = 'post-'.$slug.'.jpg';
        } elseif ($routeName === 'products.show') {
            $candidates[] = 'product-'.$slug.'.jpg';
        } elseif ($routeName === 'categories.show') {
            $candidates[] = 'page-products.jpg';
        } elseif ($routeName === 'home') {
            $candidates[] = 'page-home.jpg';
        } else {
            // 静态页：key 形如 blog.index / products.index / faq / tools.index
            $key = preg_replace('/\.index$/', '', $routeName);

            // 特殊键位映射（Seo::page 的 key 与 OG 文件名不一致的）
            $map = [
                'sourcing_agent' => 'page-sourcing-agent-china.jpg',
                'verify_supplier' => 'page-verify-chinese-supplier-checklist.jpg',
                'tools' => 'page-tools.jpg',
                'tools.aql' => 'page-tools.jpg',
                'tools.landed_cost' => 'page-tools.jpg',
                'tools.cbm' => 'page-tools.jpg',
                'blog' => 'page-blog.jpg',
                'products' => 'page-products.jpg',
                'services' => 'page-services.jpg',
                'industries' => 'page-industries.jpg',
                'contact' => 'page-contact.jpg',
                'about' => 'page-about.jpg',
                'faq' => 'page-faq.jpg',
                'home' => 'page-home.jpg',
            ];
            if (isset($map[$routeName])) {
                $candidates[] = $map[$routeName];
            }
            if (isset($map[$key])) {
                $candidates[] = $map[$key];
            }
            $candidates[] = 'page-'.$key.'.jpg';
        }

        $candidates[] = 'page-home.jpg';

        foreach ($candidates as $file) {
            if (is_file(public_path('images/og/'.$file))) {
                return asset('images/og/'.$file);
            }
        }

        return null;
    }
}
