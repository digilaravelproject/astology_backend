<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeoPage extends Model
{
    protected $fillable = [
        'page_key', 'page_type', 'template_view', 'service_handler', 'parent_id',
        'default_language_id', 'enabled_language_ids', 'priority', 'robots',
        'is_in_sitemap', 'sitemap_priority', 'sitemap_changefreq', 'is_active',
        'author_id', 'reviewer_id', 'schema_types', 'cache_ttl_seconds',
        'config_json', 'sort_order',
    ];

    protected $casts = [
        'enabled_language_ids' => 'array',
        'schema_types' => 'array',
        'config_json' => 'array',
        'is_in_sitemap' => 'boolean',
        'is_active' => 'boolean',
        'sitemap_priority' => 'float',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(SeoPage::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(SeoPage::class, 'parent_id')->orderBy('sort_order');
    }

    public function defaultLanguage(): BelongsTo
    {
        return $this->belongsTo(Language::class, 'default_language_id');
    }

    public function translations(): HasMany
    {
        return $this->hasMany(SeoPageTranslation::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(SeoAuthor::class, 'author_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(SeoAuthor::class, 'reviewer_id');
    }

    public function translationFor(int $languageId): ?SeoPageTranslation
    {
        return $this->translations->firstWhere('language_id', $languageId);
    }

    public function defaultTranslation(): ?SeoPageTranslation
    {
        return $this->translations->firstWhere('language_id', $this->default_language_id)
            ?? $this->translations->first();
    }

    public function getBestTranslation(int $languageId): array
    {
        $exact = $this->translations->firstWhere('language_id', $languageId);
        if ($exact && $exact->status === 'published') {
            return ['translation' => $exact, 'is_fallback' => false];
        }
        $fallback = $this->defaultTranslation();
        return ['translation' => $fallback, 'is_fallback' => $fallback !== null && $fallback->language_id !== $languageId];
    }
}
