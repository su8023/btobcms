<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Post extends Model
{
    use HasTranslations;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_REVIEW = 'review';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'site_id', 'type', 'slug', 'status', 'author_id', 'is_ai_generated',
        'cover', 'published_at', 'views', 'title', 'excerpt', 'content',
    ];

    public array $translatable = ['title', 'excerpt', 'content'];

    protected static function booted(): void
    {
        static::saving(static function (self $post): void {
            if ($post->status === self::STATUS_PUBLISHED && $post->published_at === null) {
                $post->published_at = now();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_ai_generated' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * 发布日期（按站点展示时区 Asia/Shanghai）。
     *
     * ponytail: 存 UTC、显示 CST，所以凌晨 08:00 前发的文在列表页会显示成前一天。
     * 这里不改存储时区（历史数据不动），只在渲染层换算。
     * 要改展示时区就改 config('site.display_timezone')，默认取 env。
     */
    public function getPublishedOnAttribute(): ?string
    {
        if (!$this->published_at) {
            return null;
        }
        $tz = config('site.display_timezone', 'Asia/Shanghai');

        return $this->published_at->timezone($tz)->format('Y-m-d');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function seoMeta()
    {
        return $this->morphOne(SeoMeta::class, 'metable');
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
