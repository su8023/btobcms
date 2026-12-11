<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\LazyCollection;
use Modules\TrustBuilder\Models\TrustCase;
use Nwidart\Modules\Facades\Module;

class SitemapController extends Controller
{
    /**
     * 单个 sitemap 文件的 URL 上限。
     *
     * 搜索引擎协议规定单个 sitemap 文件最多 5 万条 <url>；
     * 留出余量，超过就自动分片（products-1.xml / products-2.xml …）。
     */
    private const SHARD_SIZE = 45000;

    /**
     * sitemap 索引：拆分为分片，产品量大时独立分页。
     */
    public function index(): Response
    {
        $sections = [];

        foreach (['pages', 'industries', 'categories', 'products', 'posts', 'text', 'cases'] as $section) {
            if (! $this->sectionAvailable($section)) {
                continue;
            }

            foreach ($this->shardsOf($section) as $shard) {
                $sections[] = route('sitemap.section', ['section' => $shard]);
            }
        }

        return response()
            ->view('sitemap.index', ['sections' => $sections])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function section(string $section): Response
    {
        // 形如 products / products-2：数字后缀是分片号
        $base = $section;
        $shard = 0;

        if (preg_match('/^(.+)-(\d+)$/', $section, $m) === 1) {
            $base = $m[1];
            $shard = max(0, ((int) $m[2]) - 1);
        }

        if (! $this->sectionAvailable($base)) {
            abort(404);
        }

        $urls = match ($base) {
            'pages' => $this->pageUrls(),
            'industries' => $this->industryUrls(),
            'categories' => $this->modelUrls(
                $this->shardQuery(Category::query()->where('status', true)->orderBy('id'), $shard),
                'categories.show',
            ),
            'products' => $this->modelUrls(
                $this->shardQuery(Product::published()->orderBy('id'), $shard),
                'products.show',
            ),
            'posts' => $this->modelUrls(
                $this->shardQuery(Post::published()->orderBy('id'), $shard),
                'blog.show',
            ),
            'text' => $this->textUrls(),
            'cases' => $this->modelUrls(
                $this->shardQuery(TrustCase::query()->published()->orderBy('id'), $shard),
                'cases.show',
            ),
            default => abort(404),
        };

        return response()
            ->view('sitemap.urlset', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * 该分片是否存在（模块停用/被删除时不应再对外暴露）。
     */
    private function sectionAvailable(string $section): bool
    {
        if ($section === 'cases') {
            // TrustBuilder 是可选插件，四种失效都要挡住：
            // 1. 目录被删除 → 类不存在
            // 2. stale classmap → class_exists 触发 include 缺失文件抛 ErrorException
            // 3. 插件被停用 → 模块未启用
            // 4. 表不存在 → 全新库里该插件从未启用过，迁移没跑，表根本没建
            //    （class_exists 为 true 但表缺失 → 查询直接 QueryException 500）
            try {
                $classExists = class_exists(TrustCase::class);
            } catch (\Throwable) {
                $classExists = false;
            }

            return $classExists
                && $this->trustBuilderEnabled()
                && $this->trustCasesTableExists();
        }

        return in_array($section, ['pages', 'industries', 'categories', 'products', 'posts', 'text'], true);
    }

    /**
     * trust_cases 表是否存在。
     *
     * 模块迁移在插件自身 Provider 的 boot() 里注册，而 Provider 对所有模块
     * 都会加载——但表是「迁移真的跑过」才有的。全新安装时若 TrustBuilder
     * 处于停用状态再执行 migrate，表不会建，此时类存在但表缺失，
     * 直接 count() 会抛 QueryException。
     */
    private function trustCasesTableExists(): bool
    {
        try {
            return Schema::hasTable('trust_cases');
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * TrustBuilder 模块是否处于启用状态（模块被删除时 isEnabled 会抛异常）。
     */
    private function trustBuilderEnabled(): bool
    {
        try {
            return (bool) Module::isEnabled('TrustBuilder');
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * 某分区需要几个分片（至少 1 个）。
     *
     * @return list<string>
     */
    private function shardsOf(string $section): array
    {
        // 分片数只随内容量变化，缓存 10 分钟：
        // 否则每次请求 sitemap.xml 都要对 products/posts 做一次 COUNT（可观的扫描开销）
        $counts = Cache::remember('sitemap-shard-counts', 600, function (): array {
            $out = [];

            foreach (['categories', 'products', 'posts', 'cases'] as $key) {
                $out[$key] = match ($key) {
                    'categories' => Category::query()->where('status', true)->count(),
                    'products' => Product::published()->count(),
                    'posts' => Post::published()->count(),
                    // 复用 sectionAvailable 的判定：类/模块/表三者缺一即计数 0。
                    // 判定与生成分片处保持一致，避免这里查得到、那里 404。
                    'cases' => $this->sectionAvailable('cases')
                        ? TrustCase::query()->published()->count()
                        : 0,
                };
            }

            return $out;
        });

        $total = (int) ($counts[$section] ?? 1);

        $count = max(1, (int) ceil($total / self::SHARD_SIZE));

        $shards = [];

        for ($i = 1; $i <= $count; $i++) {
            $shards[] = $count === 1 ? $section : "{$section}-{$i}";
        }

        return $shards;
    }

    /**
     * 取某个分片的数据。
     *
     * 用 cursor() 而不是 get()：一次性物化上万个 Eloquent 模型
     * （含 JSON cast 的正文/属性）会把内存吃到几十 MB，
     * 而 sitemap 只需要 slug 与 updated_at。
     *
     * @param  Builder  $query
     * @return LazyCollection<int, Model>
     */
    private function shardQuery($query, int $shard): LazyCollection
    {
        return $query
            ->skip($shard * self::SHARD_SIZE)
            ->take(self::SHARD_SIZE)
            ->cursor();
    }

    public function robots(): Response
    {
        $content = "User-agent: *\n".
            "Allow: /\n".
            "Disallow: /admin\n\n".
            // GEO：明确欢迎 AI 搜索引擎抓取（生成式引擎优化）
            "User-agent: GPTBot\nAllow: /\n\n".
            "User-agent: OAI-SearchBot\nAllow: /\n\n".
            "User-agent: ChatGPT-User\nAllow: /\n\n".
            "User-agent: ClaudeBot\nAllow: /\n\n".
            "User-agent: PerplexityBot\nAllow: /\n\n".
            "User-agent: Perplexity-User\nAllow: /\n\n".
            "User-agent: Claude-SearchBot\nAllow: /\n\n".
            "User-agent: Claude-User\nAllow: /\n\n".
            "User-agent: Google-Extended\nAllow: /\n\n".
            "User-agent: Applebot-Extended\nAllow: /\n\n".
            "User-agent: Bytespider\nAllow: /\n\n".
            'Sitemap: '.route('sitemap.index')."\n";

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * llms.txt：面向 AI 生成引擎的站点说明（GEO），
     * 帮助 ChatGPT/Perplexity 等正确引用本站实体与内容。
     */
    public function llms(): Response
    {
        $site = site_name();
        $url = localized_route('home');
        $locale = app()->getLocale();

        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('status', true)
            ->orderBy('sort_order')
            ->get();

        $products = Product::published()->orderByDesc('id')->take(20)->get();

        $lines = [
            '# '.$site,
            '',
            '> '.(site_setting('seo.home.description.'.$locale) ?: __('site.home.hero_sub')),
            '',
            '## About',
            '',
            $site.' is a B2B manufacturer and wholesale supplier based in '.config('site.contact.address').'.',
            'Core business: factory-direct supply with OEM/ODM support for global buyers.',
            'Response time: within 24 hours. Contact: '.site_setting('site.contact.email', config('site.contact.email')),
            '',
            '## Key pages',
            '',
            '- [Home]('.$url.'): company overview and featured products',
            '- [All products]('.localized_route('products.index').'): full catalog',
            '- [Contact]('.localized_route('contact').'): request a quote',
            '- [Blog]('.localized_route('blog.index').'): sourcing guides',
            '- [FAQ]('.localized_route('faq').'): buyer FAQ on MOQ, inspection standards and sourcing process',
            '- [Industries]('.localized_route('industries.index').'): industry-specific sourcing solutions',
            '- [Services]('.localized_route('services.index').'): OEM/ODM, quality control, logistics, sourcing',
        ];

        // 案例页来自可选插件 TrustBuilder：插件停用时该路由不存在，
        // 直接调 localized_route 会抛 RouteNotFoundException 让整个 llms.txt 500。
        if ($this->sectionAvailable('cases')) {
            $lines[] = '- [Case studies]('.localized_route('cases.index').'): customer success stories and delivery records';
        }

        // 行业清单：纯线索站的核心实体导航（AI 引擎按行业引用落地页）
        $lines[] = '## Industries we serve';
        $lines[] = '';

        foreach (config('industries') as $industry) {
            $name = $industry['name'][$locale] ?? $industry['name']['en'];
            $link = localized_route('industries.show', ['slug' => $industry['slug']]);
            $lines[] = '- ['.$name.']('.$link.')';
        }

        // 目录区块仅在有内容时输出，避免给 AI 引擎空清单
        if ($categories->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Product categories';
            $lines[] = '';

            foreach ($categories as $category) {
                $link = localized_route('categories.show', ['slug' => $category->slug]);
                $lines[] = '- ['.$category->name.']('.$link.')';
            }
        }

        if ($products->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Popular products';
            $lines[] = '';

            foreach ($products as $product) {
                $link = localized_route('products.show', ['slug' => $product->slug]);
                $lines[] = '- ['.$product->name.']('.$link.')';
            }
        }

        // 近期文章 + 一句话摘要：AI 引擎引用内容的直接素材（含 excerpt 才列出）
        $posts = Post::published()
            ->where('type', 'post')
            ->orderByDesc('published_at')
            ->take(15)
            ->get()
            ->filter(fn ($post) => filled($post->excerpt));

        if ($posts->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Recent articles';
            $lines[] = '';

            foreach ($posts as $post) {
                $link = localized_route('blog.show', ['slug' => $post->slug]);
                $lines[] = '- ['.$post->title.']('.$link.'): '.mb_substr(strip_tags((string) $post->excerpt), 0, 140);
            }
        }

        // GEO「看得懂」门：AI 可直接解析的纯文本版入口（text/plain，无 HTML/JS 噪音）。
        // FAQ 枢纽 + 全部类目 + 全部标杆样品，规格以键值对输出。
        $lines[] = '';
        $lines[] = '## Machine-readable text versions (AI crawler friendly)';
        $lines[] = '';
        $lines[] = '- [Buyer FAQ (text version)]('.localized_route('text.faq').'): all buyer questions and answers as plain text';

        $textCategories = Category::query()
            ->whereNull('parent_id')
            ->where('status', true)
            ->orderBy('sort_order')
            ->get();

        foreach ($textCategories as $category) {
            $link = localized_route('text.categories.show', ['slug' => $category->slug]);
            $lines[] = '- ['.$category->name.' — text version]('.$link.'): category description and benchmark products with MOQ / FOB price / lead time / certifications';
        }

        $textProducts = Product::published()->orderByDesc('id')->get();

        foreach ($textProducts as $product) {
            $link = localized_route('text.products.show', ['slug' => $product->slug]);
            $lines[] = '- ['.$product->name.' — text version]('.$link.'): full specification sheet as plain text';
        }

        return response(implode("\n", $lines)."\n", 200)
            ->header('Content-Type', 'text/markdown; charset=UTF-8');
    }

    /**
     * 纯文本版页面（AI 爬虫专用，text/plain）：FAQ 枢纽 + 全部类目 + 全部标杆样品。
     * 与 modelUrls 同构：每个语种各出一条 <url>、互相引用 hreflang。
     *
     * @return array<int, array{url: string, lastmod: ?string, alternates: array<string, string>}>
     */
    private function textUrls(): array
    {
        $urls = [];

        $faqAlternates = locale_alternates('text.faq');
        foreach ($faqAlternates as $href) {
            $urls[] = ['url' => $href, 'lastmod' => null, 'alternates' => $faqAlternates];
        }

        foreach ($this->modelUrls(
            Category::query()->where('status', true)->orderBy('id')->cursor(),
            'text.categories.show',
        ) as $url) {
            $urls[] = $url;
        }

        foreach ($this->modelUrls(
            Product::published()->orderBy('id')->cursor(),
            'text.products.show',
        ) as $url) {
            $urls[] = $url;
        }

        return $urls;
    }

    /**
     * @return array<int, array{url: string, lastmod: ?string, alternates: array<string, string>}>
     */
    private function pageUrls(): array
    {
        $names = ['home', 'contact', 'about', 'faq', 'services.index', 'sourcing_agent', 'verify_supplier', 'tools.index', 'tools.aql', 'tools.landed_cost', 'tools.cbm', 'industries.index', 'privacy', 'terms'];

        // 目录/博客空库时不提交空壳列表页（纯线索模式：有内容再进 sitemap）
        if (Product::published()->exists()) {
            $names[] = 'products.index';
        }
        if (Post::published()->exists()) {
            $names[] = 'blog.index';
        }

        $urls = [];
        foreach ($names as $name) {
            $alternates = locale_alternates($name);
            foreach ($alternates as $href) {
                $urls[] = ['url' => $href, 'lastmod' => null, 'alternates' => $alternates];
            }
        }

        return $urls;
    }

    /**
     * 行业落地页（config 驱动，增删行业自动同步 sitemap）。
     *
     * @return array<int, array{url: string, lastmod: ?string, alternates: array<string, string>}>
     */
    private function industryUrls(): array
    {
        // lastmod 用行业配置文件真实修改时间（内容变更即更新，Google 抓取调度友好）
        $lastmod = date('c', (int) filemtime(config_path('industries.php')));

        $urls = [];
        foreach (config('industries') as $industry) {
            $alternates = locale_alternates('industries.show', ['slug' => $industry['slug']]);
            foreach ($alternates as $href) {
                $urls[] = ['url' => $href, 'lastmod' => $lastmod, 'alternates' => $alternates];
            }
        }

        return $urls;
    }

    /**
     * @param  iterable<Model>  $models
     * @return array<int, array{url: string, lastmod: ?string, alternates: array<string, string>}>
     */
    private function modelUrls(iterable $models, string $routeName): array
    {
        $urls = [];
        foreach ($models as $model) {
            $params = ['slug' => $model->slug];
            $lastmod = $model->updated_at?->toAtomString();
            $alternates = locale_alternates($routeName, $params);

            // GSC 的 sitemap API 只把 <loc> 当作提交的 URL，xhtml:link 的
            // alternate 不计入 submitted/indexed（实测 30 条 vs 232 个真实页面）。
            // 每个语种各出一条 <url>、互相引用 hreflang，8 语才全部进入
            // Google 的 sitemap 覆盖统计。
            // 产品页附 <image:image>，让 Google Images 能拿到每个 SKU 的图。
            // 规范要求同一 URL 最多 1000 张图，这里每个产品只有 1 张主图。
            $images = [];
            if ($model instanceof Product) {
                $img = $model->images()->first();
                if ($img) {
                    // image:loc 必须是绝对 URL，Google 不会解析相对路径
                    $images[] = [
                        'loc' => rtrim((string) config('app.url'), '/').'/'.ltrim(Storage::url($img->path), '/'),
                        'title' => (string) $model->getTranslation('name', app()->getLocale()),
                    ];
                }
            }

            foreach ($alternates as $href) {
                $urls[] = [
                    'url' => $href,
                    'lastmod' => $lastmod,
                    'alternates' => $alternates,
                    'images' => $images,
                ];
            }
        }

        return $urls;
    }
}
