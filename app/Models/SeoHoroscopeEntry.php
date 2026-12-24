<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoHoroscopeEntry extends Model
{
    protected $fillable = [
        'sign', 'period', 'category', 'period_key', 'language_id',
        'headline', 'content_json', 'source', 'is_published', 'reviewed_by',
    ];

    protected $casts = [
        'content_json' => 'array',
        'is_published' => 'boolean',
    ];

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(SeoAuthor::class, 'reviewed_by');
    }
}
