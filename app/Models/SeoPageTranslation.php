<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class SeoPageTranslation extends Model
{
    protected $fillable = [
        'seo_page_id', 'language_id', 'slug', 'full_path', 'title', 'h1',
        'subtitle', 'meta_title', 'meta_description', 'canonical_override',
        'intro_html', 'body_html', 'faqs_json', 'howto_steps_json',
        'custom_schema_json', 'status', 'updated_by',
    ];

    protected $casts = [
        'faqs_json' => 'array',
        'howto_steps_json' => 'array',
        'custom_schema_json' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->full_path = trim(strtolower((string) $model->full_path), '/');
            $model->slug = trim(strtolower((string) $model->slug), '/');
        });

        static::updated(function (self $model) {
            if ($model->wasChanged('full_path')) {
                $oldPath = trim(strtolower((string) $model->getOriginal('full_path')), '/');
                $newPath = trim(strtolower((string) $model->full_path), '/');

                if ($oldPath !== '' && $newPath !== '' && $oldPath !== $newPath) {
                    SeoRedirect::updateOrCreate(
                        ['from_path' => $oldPath],
                        [
                            'to_path' => '/' . $newPath,
                            'status_code' => 301,
                            'is_active' => true,
                            'created_by' => $model->updated_by,
                        ]
                    );
                }
            }
            self::bustCache($model->full_path);
        });

        static::saved(function (self $model) {
            self::bustCache($model->full_path);
        });

        static::deleted(function (self $model) {
            self::bustCache($model->full_path);
        });
    }

    protected static function bustCache(string $path): void
    {
        try {
            $store = Cache::store(config('seo.cache_store', 'seo_failover'));
            $store->forget('seo:nav:all');
            $store->forget('seo:sitemap:index');
            $store->forget('seo:page:' . md5($path));
        } catch (\Throwable $e) {
            // Never break admin writes if cache store is temporarily unavailable
        }
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(SeoPage::class, 'seo_page_id');
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    public function getUrlAttribute(): string
    {
        return '/' . ltrim($this->full_path, '/');
    }
}
