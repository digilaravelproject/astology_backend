<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoTarotCard extends Model
{
    protected $fillable = [
        'numeral', 'name', 'slug', 'arcana_type', 'suit',
        'image_path', 'icon_class', 'keywords', 'yes_no',
        'upright_meaning', 'reversed_meaning', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (!empty($this->image_path)) {
            if (str_starts_with($this->image_path, 'http')) {
                return $this->image_path;
            }
            return asset('storage/' . ltrim($this->image_path, '/'));
        }
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
            if (file_exists(public_path("images/tarot/{$this->slug}.{$ext}"))) {
                return asset("images/tarot/{$this->slug}.{$ext}");
            }
        }
        return null;
    }
}
