<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPanchangCity extends Model
{
    protected $fillable = [
        'name', 'slug', 'state', 'country', 'latitude', 'longitude',
        'timezone', 'is_pilot', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_pilot' => 'boolean',
        'is_active' => 'boolean',
    ];
}
