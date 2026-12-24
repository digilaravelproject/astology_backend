<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoAstrologerTaxonomy extends Model
{
    protected $fillable = [
        'type', 'slug', 'name', 'filter_criteria_json',
        'seo_page_id', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'filter_criteria_json' => 'array',
        'is_active' => 'boolean',
    ];

    public function seoPage(): BelongsTo
    {
        return $this->belongsTo(SeoPage::class, 'seo_page_id');
    }
}
