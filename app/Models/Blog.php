<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_ARTICLE = 'article';
    public const TYPE_NEWS = 'news';
    public const TYPE_UPDATE = 'update';
    public const TYPE_EDUCATION = 'education';
    public const TYPE_ANNOUNCEMENT = 'announcement';

    public const ROBOTS_OPTIONS = [
        'index,follow' => 'Index, Follow (Recommended)',
        'noindex,follow' => 'Noindex, Follow',
        'index,nofollow' => 'Index, Nofollow',
        'noindex,nofollow' => 'Noindex, Nofollow',
    ];

    public static function types(): array
    {
        return [
            self::TYPE_ARTICLE => 'Article',
            self::TYPE_NEWS => 'News',
            self::TYPE_UPDATE => 'Update',
            self::TYPE_EDUCATION => 'Education',
            self::TYPE_ANNOUNCEMENT => 'Announcement',
        ];
    }

    /**
     * Public editorial blog topic categories (matches Astrotalk parity).
     *
     * @return list<array{slug: string, label: string, icon: string}>
     */
    public static function categories(): array
    {
        return [
            ['slug' => 'tarot',              'label' => 'Tarot',              'icon' => 'fa-wand-magic-sparkles'],
            ['slug' => 'vastu',              'label' => 'Vastu',              'icon' => 'fa-house-chimney'],
            ['slug' => 'vedic',              'label' => 'Vedic',              'icon' => 'fa-om'],
            ['slug' => 'kundli',             'label' => 'Kundli',             'icon' => 'fa-scroll'],
            ['slug' => 'transits',           'label' => 'Transits',           'icon' => 'fa-globe'],
            ['slug' => 'festivals',          'label' => 'Festivals',          'icon' => 'fa-fire'],
            ['slug' => 'business',           'label' => 'Business',           'icon' => 'fa-briefcase'],
            ['slug' => 'gemstones',          'label' => 'Gemstones',          'icon' => 'fa-gem'],
            ['slug' => 'numerology',         'label' => 'Numerology',         'icon' => 'fa-hashtag'],
            ['slug' => 'zodiac-signs',       'label' => 'Zodiac Signs',       'icon' => 'fa-star'],
            ['slug' => 'compatibility',      'label' => 'Compatibility',      'icon' => 'fa-heart'],
            ['slug' => 'entertainment',      'label' => 'Entertainment',      'icon' => 'fa-clapperboard'],
            ['slug' => 'current-affairs',    'label' => 'Current Affairs',    'icon' => 'fa-newspaper'],
            ['slug' => 'mythological-tales', 'label' => 'Mythological Tales', 'icon' => 'fa-book-open'],
        ];
    }

    protected $fillable = [
        'language_id',
        'title',
        'slug',
        'subtitle',
        'tldr',
        'content',
        'author',
        'type',
        'blog_image',
        'image_alt',
        'blog_tags',
        'meta_title',
        'meta_description',
        'primary_keyword',
        'meta_keywords',
        'robots',
        'canonical_url',
        'faqs',
        'reading_time_minutes',
        'views_count',
        'is_active',
        'published_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'blog_tags' => 'array',
        'meta_keywords' => 'array',
        'faqs' => 'array',
        'reading_time_minutes' => 'integer',
        'views_count' => 'integer',
        'published_at' => 'datetime',
    ];

    protected $appends = ['blog_image_url'];

    public function getBlogImageUrlAttribute(): ?string
    {
        return \App\Helpers\MediaHelper::getFullUrl($this->blog_image);
    }

    public function getFormattedViewsAttribute(): string
    {
        $n = (int) ($this->views_count ?? 0);
        if ($n >= 1000000) {
            return rtrim(rtrim(number_format($n / 1000000, 1), '0'), '.') . 'M';
        }
        if ($n >= 1000) {
            return rtrim(rtrim(number_format($n / 1000, 1), '0'), '.') . 'K';
        }
        return (string) $n;
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}
