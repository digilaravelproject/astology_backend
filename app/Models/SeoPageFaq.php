<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPageFaq extends Model
{
    protected $fillable = [
        'page_key', 'question', 'answer', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
