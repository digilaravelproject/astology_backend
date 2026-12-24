<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoRedirect extends Model
{
    protected $fillable = ['from_path', 'to_path', 'status_code', 'hits', 'is_active', 'created_by'];

    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->from_path = trim(strtolower((string) $model->from_path), '/');
        });
    }
}
