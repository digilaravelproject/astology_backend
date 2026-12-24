<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeoNavigationMenu extends Model
{
    protected $fillable = ['code', 'location', 'name', 'label_json', 'sort_order', 'is_active'];

    protected $casts = ['label_json' => 'array', 'is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(SeoNavigationItem::class, 'menu_id')->orderBy('sort_order');
    }

    public function rootItems(): HasMany
    {
        return $this->hasMany(SeoNavigationItem::class, 'menu_id')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function getLabelForLocale(string $code, string $fallback = 'en'): string
    {
        $labels = $this->label_json ?? [];
        return $labels[$code] ?? $labels[$fallback] ?? $this->name;
    }
}
