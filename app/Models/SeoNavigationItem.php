<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeoNavigationItem extends Model
{
    protected $fillable = [
        'menu_id', 'parent_id', 'seo_page_id', 'external_url',
        'label_json', 'badge_text', 'icon', 'sort_order',
        'open_in_new_tab', 'is_active',
    ];

    protected $casts = [
        'label_json' => 'array',
        'open_in_new_tab' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(SeoNavigationMenu::class, 'menu_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(SeoNavigationItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(SeoNavigationItem::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(SeoPage::class, 'seo_page_id');
    }

    public function getLabelForLocale(string $code, string $fallback = 'en'): string
    {
        $labels = $this->label_json ?? [];
        return $labels[$code] ?? $labels[$fallback] ?? (count($labels) ? reset($labels) : '');
    }
}
