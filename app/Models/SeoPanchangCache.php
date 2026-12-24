<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoPanchangCache extends Model
{
    protected $table = 'seo_panchang_cache';

    protected $fillable = [
        'city_id', 'date', 'language_code', 'payload_json',
        'source', 'fetched_at', 'expires_at',
    ];

    protected $casts = [
        'date' => 'date',
        'payload_json' => 'array',
        'fetched_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(SeoPanchangCity::class, 'city_id');
    }
}
