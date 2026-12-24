<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoAuthor extends Model
{
    protected $fillable = [
        'name', 'slug', 'role', 'credentials', 'bio_json',
        'photo', 'social_links_json', 'is_active',
    ];

    protected $casts = [
        'bio_json' => 'array',
        'social_links_json' => 'array',
        'is_active' => 'boolean',
    ];

    public function writtenPages()
    {
        return $this->hasMany(SeoPage::class, 'author_id');
    }

    public function reviewedPages()
    {
        return $this->hasMany(SeoPage::class, 'reviewer_id');
    }

    public function getBioForLocale(string $code, string $fallback = 'en'): ?string
    {
        $bios = $this->bio_json ?? [];
        return $bios[$code] ?? $bios[$fallback] ?? (count($bios) ? reset($bios) : null);
    }
}
