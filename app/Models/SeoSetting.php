<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class SeoSetting extends Model
{
    public const SECRET_KEYS = [
        'astrologyapi_api_key',
        'astrologyapi_access_token',
    ];

    protected $fillable = ['key', 'value', 'group', 'description'];

    public static function isSecretKey(string $key): bool
    {
        return in_array($key, self::SECRET_KEYS, true);
    }

    public static function isMaskedValue(?string $value): bool
    {
        if ($value === null) {
            return false;
        }
        return str_starts_with(trim($value), '••••');
    }

    public static function maskSecret(?string $value): string
    {
        $plain = (string) ($value ?? '');
        if ($plain === '') {
            return '';
        }
        $len = strlen($plain);
        if ($len <= 4) {
            return str_repeat('•', max(4, $len));
        }
        return '••••••••' . substr($plain, -4);
    }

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

    public static function getDecryptedValue(string $key, ?string $default = null): ?string
    {
        $raw = static::getValue($key);
        if (! is_string($raw) || trim($raw) === '') {
            return $default;
        }
        if (! static::isSecretKey($key)) {
            return $raw;
        }
        try {
            return Crypt::decryptString($raw);
        } catch (\Throwable) {
            // Backward compatibility if a secret was saved unencrypted
            return $raw;
        }
    }

    public static function setValue(string $key, ?string $value, string $group = 'general', ?string $description = null): self
    {
        $storedValue = $value;
        if ($value !== null && $value !== '' && static::isSecretKey($key)) {
            $storedValue = Crypt::encryptString($value);
        }

        $row = static::updateOrCreate(
            ['key' => $key],
            array_filter([
                'value' => $storedValue,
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
