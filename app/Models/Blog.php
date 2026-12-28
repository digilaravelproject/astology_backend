<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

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
        'is_active',
        'published_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'blog_tags' => 'array',
        'meta_keywords' => 'array',
        'faqs' => 'array',
        'reading_time_minutes' => 'integer',
        'published_at' => 'datetime',
    ];

    protected $appends = ['blog_image_url'];

    public function getBlogImageUrlAttribute(): ?string
    {
        return \App\Helpers\MediaHelper::getFullUrl($this->blog_image);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}
