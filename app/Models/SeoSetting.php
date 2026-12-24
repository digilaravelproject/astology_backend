<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SeoSetting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'description'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        try {
            $store = Cache::store(config('seo.cache_store', 'seo_failover'));
            return $store->remember("seo:setting:{$key}", 3600, function () use ($key, $default) {
                $row = static::where('key', $key)->first();
                return $row ? $row->value : $default;
            });
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value, string $group = 'general', ?string $description = null): self
    {
        $row = static::updateOrCreate(
            ['key' => $key],
            array_filter([
                'value' => $value,
                'group' => $group,
                'description' => $description,
            ], fn ($v) => $v !== null)
        );
        try {
            Cache::store(config('seo.cache_store', 'seo_failover'))->forget("seo:setting:{$key}");
        } catch (\Throwable $e) {
        }
        return $row;
    }
}
