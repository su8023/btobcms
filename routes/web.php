<?php

use App\Http\Controllers\InstallController;
use App\Http\Controllers\Site\CategoryController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\IndustryController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PostController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\ServiceController;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Controllers\Site\AdvertiseController;
use App\Http\Controllers\Site\TextPageController;
use App\Http\Controllers\Site\ToolController;
use App\Http\Middleware\DetectVisitorLocale;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 多语言前台路由
|--------------------------------------------------------------------------
| 默认语言（en）不带前缀；其余语言带 /es/ /ar/ /ru/ 前缀，
| 路由名同样带语言前缀（es.home），由 localized_route() 辅助函数解析。
*/

// ── 安装向导（storage/app/installed.lock 存在即 404，防重装/防接管）──
Route::get('/install', [InstallController::class, 'index'])->name('install.index');
Route::post('/install', [InstallController::class, 'store'])->name('install.store');
Route::get('/install/done', [InstallController::class, 'done'])->name('install.done');
$registerSiteRoutes = function (string $locale): void {
    $name = $locale === config('site.default_locale') ? '' : "{$locale}.";

    Route::get('/', [HomeController::class, 'index'])->name("{$name}home");
    Route::get('/industries', [IndustryController::class, 'index'])->name("{$name}industries.index");
    Route::get('/industries/{slug}', [IndustryController::class, 'show'])->name("{$name}industries.show");
    Route::get('/services', [ServiceController::class, 'index'])->name("{$name}services.index");
    // 钱页（商业化落地页）：SERP 由内页/服务页占位，这两页吃 "china sourcing agent" 与 "verify supplier" 词簇
    Route::get('/sourcing-agent-china', [ServiceController::class, 'sourcingAgent'])->name("{$name}sourcing_agent");
    Route::get('/verify-chinese-supplier-checklist', [ServiceController::class, 'verifySupplier'])->name("{$name}verify_supplier");
    Route::get('/tools', [ToolController::class, 'index'])->name("{$name}tools.index");
    Route::get('/tools/aql-calculator', [ToolController::class, 'aql'])->name("{$name}tools.aql");
    Route::get('/tools/landed-cost-calculator', [ToolController::class, 'landedCost'])->name("{$name}tools.landed_cost");
    Route::get('/tools/cbm-calculator', [ToolController::class, 'cbm'])->name("{$name}tools.cbm");
    Route::get('/products', [ProductController::class, 'index'])->name("{$name}products.index");
    Route::get('/product/{slug}', [ProductController::class, 'show'])->name("{$name}products.show");
    Route::get('/category/{slug}', [CategoryController::class, 'show'])->name("{$name}categories.show");
    // GEO「看得懂」门：AI 爬虫纯文本版（text/plain），由 llms.txt 与 sitemap-text.xml 同步收录
    Route::get('/text/faq', [TextPageController::class, 'faq'])->name("{$name}text.faq");
    Route::get('/text/categories/{slug}', [TextPageController::class, 'category'])->name("{$name}text.categories.show");
    Route::get('/text/products/{slug}', [TextPageController::class, 'product'])->name("{$name}text.products.show");
    Route::get('/blog', [PostController::class, 'index'])->name("{$name}blog.index");
    Route::get('/blog/{slug}', [PostController::class, 'show'])->name("{$name}blog.show");
    // 草稿签名预览：仅凭带签名 URL 可看（AI 写作室「预览草稿」），无效/过期签名 403
    Route::get('/blog/{slug}/preview', [PostController::class, 'preview'])
        ->name("{$name}blog.preview")
        ->middleware('signed');
    Route::get('/contact', [PageController::class, 'contact'])->name("{$name}contact");
    Route::get('/about', [PageController::class, 'about'])->name("{$name}about");
    Route::get('/faq', [PageController::class, 'faq'])->name("{$name}faq");
    Route::get('/privacy', [PageController::class, 'privacy'])->name("{$name}privacy");
    Route::get('/terms', [PageController::class, 'terms'])->name("{$name}terms");
    Route::get('/inquiry-basket', [PageController::class, 'basket'])->name("{$name}basket");
};

$default = config('site.default_locale');

Route::middleware([DetectVisitorLocale::class, SetLocale::class.":{$default}"])
    ->group(function () use ($registerSiteRoutes, $default) {
        $registerSiteRoutes($default);
    });

foreach (array_values(array_diff(config('site.locales'), [$default])) as $locale) {
    Route::prefix($locale)
        ->middleware([SetLocale::class.":{$locale}"])
        ->group(function () use ($registerSiteRoutes, $locale) {
            $registerSiteRoutes($locale);
        });
}

/*
|--------------------------------------------------------------------------
| 插件前台路由约定
|--------------------------------------------------------------------------
| 模块提供 routes/site.php 即在每个语言组内被 include：
| 文件内可用 $locale（当前语言），路由名需按约定带语言前缀
| （默认语言 'cases.index'，其他 "{$locale}.cases.index"），
| 以配合 localized_route()/locale_alternates() 的解析规则。
*/

foreach (\Nwidart\Modules\Facades\Module::allEnabled() as $siteRoutesModule) {
    $siteRoutesFile = module_path($siteRoutesModule->getName(), 'routes/site.php');
    if (! is_file($siteRoutesFile)) {
        continue;
    }

    foreach (array_merge([$default], array_values(array_diff(config('site.locales'), [$default]))) as $locale) {
        $prefix = $locale === $default ? '' : $locale;

        $siteMiddleware = [SetLocale::class.":{$locale}"];
        if ($locale === $default) {
            // 与核心默认语言组一致：插件前台页也做访客语言检测
            $siteMiddleware[] = DetectVisitorLocale::class;
        }

        Route::prefix($prefix)
            ->middleware($siteMiddleware)
            ->group(function () use ($siteRoutesFile, $locale): void {
                include $siteRoutesFile;
            });
    }
}

/*
|--------------------------------------------------------------------------
| SEO 路由
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');

// 分片名可带序号后缀（products-2.xml），见 SitemapController::shardsOf()
Route::get('/sitemap-{section}.xml', [SitemapController::class, 'section'])
    ->where('section', 'pages|industries|categories|products|posts|cases|text(-[0-9]+)?')
    ->name('sitemap.section');

Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// GEO：面向 AI 生成引擎的站点说明
Route::get('/llms.txt', [SitemapController::class, 'llms'])->name('llms');

// KB99 任务二：站内第一块钱（Featured Supplier Placement）。
// 双闸门：Setting monetization.featured.enabled + checkout_url 齐备才可见，否则 404（不许半成品上线）。
// 上线前必须走飞书卡片审批（大哥拍板收款账号与定价）。
Route::get('/advertise', [AdvertiseController::class, 'show'])->name('advertise');

/*
|--------------------------------------------------------------------------
| 后台语言切换
|--------------------------------------------------------------------------
| 独立于前台多语言路由组：仅登录用户可访问，路径参数限定 en/zh_CN，
| 由 AdminLocaleController 写入用户资料与会话后返回来源页。
*/

Route::middleware(['web', 'auth'])
    ->get('/admin/locale/{locale}', [\App\Http\Controllers\Admin\AdminLocaleController::class, 'switch'])
    ->whereIn('locale', ['en', 'zh_CN'])
    ->name('admin.locale');

/*
|--------------------------------------------------------------------------
| 询盘 CSV 导出
|--------------------------------------------------------------------------
| 后台登录用户导出询盘 CSV（UTF-8 带 BOM，Excel 可直接打开），
| 支持 ?status= 按状态筛选。
*/

Route::middleware(['web', 'auth'])
    ->get('/admin/inquiries/export', function (\Illuminate\Http\Request $request) {
        $status = (string) $request->query('status', '');

        $query = \App\Models\Inquiry::query()->orderBy('id');

        if ($status !== '' && in_array($status, \App\Models\Inquiry::STATUSES, true)) {
            $query->where('status', $status);
        }

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM：让 Excel 正确识别中文
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'id', 'name', 'email', 'phone', 'company', 'country', 'status',
                'source', 'utm_source', 'utm_medium', 'utm_campaign',
                'landing_url', 'message', 'created_at',
            ]);

            $query->chunk(500, function ($inquiries) use ($out) {
                foreach ($inquiries as $inquiry) {
                    $utm = is_array($inquiry->utm) ? $inquiry->utm : [];

                    fputcsv($out, [
                        $inquiry->id,
                        $inquiry->name,
                        $inquiry->email,
                        $inquiry->phone,
                        $inquiry->company,
                        $inquiry->country,
                        $inquiry->status,
                        $inquiry->source,
                        $utm['source'] ?? '',
                        $utm['medium'] ?? '',
                        $utm['campaign'] ?? '',
                        $inquiry->landing_url,
                        $inquiry->message,
                        $inquiry->created_at?->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($out);
        }, 'inquiries-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    })
    ->name('admin.inquiries.export');

/*
|--------------------------------------------------------------------------
| APP_URL 一键同步
|--------------------------------------------------------------------------
| 宝塔开启强制 HTTPS 后，管理员点击表单按钮即可把 .env 的 APP_URL
| 跟随当前访问地址并刷新配置缓存（免 SSH 手改）。纯 HTML 表单：
| 混合内容拦截后台 JS 时它是唯一可用的修复入口。
*/

Route::middleware(['web', 'auth'])
    ->post('/admin/app-url/sync', \App\Http\Controllers\Admin\AppUrlSyncController::class)
    ->name('admin.app-url.sync');

// 未登录访问受保护路由时，auth 中间件寻找名为 login 的路由——指向后台登录页
Route::get('/login', fn () => redirect('/admin/login'))->name('login');

/*
|--------------------------------------------------------------------------
| 产品 CSV 导出
|--------------------------------------------------------------------------
| 后台登录用户导出产品 CSV（UTF-8 带 BOM），供 ListProducts 工具栏
| “导出 CSV”按钮跳转（路由名 admin.products.export）。
*/

Route::middleware(['web', 'auth'])
    ->get('/admin/products/export', function () {
        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM：让 Excel 正确识别编码
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'id', 'slug', 'category_slug', 'sku', 'status', 'currency',
                'price_min', 'price_max', 'moq', 'unit', 'sort_order',
                'name_en', 'name_es', 'name_ar', 'name_ru',
                'summary_en', 'summary_es', 'summary_ar', 'summary_ru',
                'created_at', 'updated_at',
            ]);

            \App\Models\Product::query()
                ->with('category')
                ->orderBy('id')
                ->chunk(500, function ($products) use ($out): void {
                    foreach ($products as $product) {
                        $name = $product->getTranslations('name');
                        $summary = $product->getTranslations('summary');

                        fputcsv($out, [
                            $product->id,
                            $product->slug,
                            $product->category?->slug,
                            $product->sku,
                            $product->status,
                            $product->currency,
                            $product->price_min,
                            $product->price_max,
                            $product->moq,
                            $product->unit,
                            $product->sort_order,
                            $name['en'] ?? '', $name['es'] ?? '', $name['ar'] ?? '', $name['ru'] ?? '',
                            $summary['en'] ?? '', $summary['es'] ?? '', $summary['ar'] ?? '', $summary['ru'] ?? '',
                            $product->created_at?->toDateTimeString(),
                            $product->updated_at?->toDateTimeString(),
                        ]);
                    }
                });

            fclose($out);
        }, 'products-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    })
    ->name('admin.products.export');
