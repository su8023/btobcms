<?php

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Lang;

/**
 * 全站多语言路由辅助函数。
 */
if (! function_exists('site_setting')) {
    /**
     * 读取全站设置（Setting 表，全局），未设置时回退到传入默认值。
     */
    function site_setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('site_name')) {
    /**
     * 站点品牌名：后台「站点设置」优先，回退 env SITE_NAME。
     *
     * 站点名有两个来源——config('site.name')（env，默认 BtoBcms）与
     * site_setting('site.name')（后台可改）。混用会让同站输出两个品牌名：
     * 首页标题带后台设的名字，模型页标题带 env 默认名。
     * 全站一律走这里。
     */
    function site_name(): string
    {
        // 按语种本地化的品牌名优先（lang/<locale>/site.php 的 'name'）。
        // 背景：settings 表的 site.name 是单一全局字符串（英文 "Chinese supplier"），
        // Seo::page() 的语言包模板用 {site} 拼标题尾巴 → 7 个语种都拖英文尾巴。
        // 回退链：语言包 → 后台设置 → env SITE_NAME。
        $locale = app()->getLocale();
        if (Lang::has('site.name', $locale)) {
            $localized = trim((string) __('site.name', [], $locale));
            if ($localized !== '') {
                return $localized;
            }
        }

        return (string) site_setting('site.name', config('site.name'));
    }
}

if (! function_exists('plugin_setting')) {
    /**
     * 读取插件设置：后台插件中心保存的数据库值优先，其次插件 config（.env），最后默认值。
     *
     * @param  string  $configPrefix  插件配置前缀，如 feishu-notifier（同时用于推导模块名）
     * @param  string  $field  设置字段名（与插件 settings schema 的 key 一致）
     */
    function plugin_setting(string $configPrefix, string $field, mixed $default = null): mixed
    {
        // 连续大写的模块名（如 WhatsAppChat）无法由 ucwords 推导，需显式映射；
        // 新插件若含连续大写，请在此补充。
        $moduleMap = [
            'whatsapp-chat' => 'WhatsAppChat',
        ];

        $module = $moduleMap[$configPrefix] ?? str_replace('-', '', ucwords($configPrefix, '-'));

        try {
            $values = Setting::get("plugin.{$module}");
        } catch (Throwable) {
            $values = null;
        }

        // 数据库中的显式值（含 false）优先；空串视为未覆盖，回落到 config
        if (is_array($values) && array_key_exists($field, $values) && $values[$field] !== null && $values[$field] !== '') {
            return $values[$field];
        }

        return config("{$configPrefix}.{$field}", $default);
    }
}

if (! function_exists('user_is_admin')) {
    /**
     * 当前登录用户是否管理员。
     *
     * 后台高危面板（插件中心 / 主题中心 / 更新中心 / 站点设置 / 属性 code 等）
     * 统一用这个判定收口：插件 ZIP 上传等价 RCE，主题安装是任意文件写，
     * 站点设置里的自定义 CSS 是存储型 XSS，插件设置里的 LLM base_url 可外泄密钥。
     */
    function user_is_admin(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }
}

if (! function_exists('site_locales')) {
    function site_locales(): array
    {
        return config('site.locales', ['en']);
    }
}

if (! function_exists('default_locale')) {
    function default_locale(): string
    {
        return config('site.default_locale', 'en');
    }
}

if (! function_exists('is_rtl_locale')) {
    function is_rtl_locale(?string $locale = null): bool
    {
        return in_array($locale ?? app()->getLocale(), config('site.rtl_locales', []), true);
    }
}

if (! function_exists('localized_route')) {
    /**
     * 按语言生成命名路由 URL：默认语言不带前缀，其余带 /es/ 等前缀。
     */
    function localized_route(string $name, array $params = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $name = ($locale === default_locale() ? '' : $locale.'.').$name;

        return route($name, $params);
    }
}

if (! function_exists('locale_alternates')) {
    /**
     * 生成某页面在所有语言下的 URL 映射（hreflang 用）。
     *
     * @return array<string, string>
     */
    function locale_alternates(string $name, array $params = []): array
    {
        $alternates = [];
        foreach (site_locales() as $locale) {
            $alternates[$locale] = localized_route($name, $params, $locale);
        }

        return $alternates;
    }
}
