<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoZodiacSign extends Model
{
    protected $fillable = [
        'sign', 'hindi_name', 'date_range', 'glyph', 'element',
        'ruling_planet', 'symbol', 'tarot_card', 'lucky_stone',
        'swatch_color_1', 'swatch_color_2', 'auspicious_time',
        'default_mood', 'default_lucky_number', 'badge_classes', 'sort_order',
    ];

    protected $casts = [
        'default_lucky_number' => 'integer',
        'sort_order' => 'integer',
    ];
}
