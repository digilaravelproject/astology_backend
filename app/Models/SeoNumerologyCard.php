<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoNumerologyCard extends Model
{
    protected $fillable = [
        'number', 'planet', 'theme_title', 'short_card_text',
        'calculator_description', 'badge_classes',
    ];

    protected $casts = [
        'number' => 'integer',
    ];
}
