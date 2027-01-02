<?php

declare(strict_types=1);

namespace App\Services\AstrologyEngine;

use App\Models\SeoSetting;
use App\Services\AstrologyEngine\Contracts\AstrologyEngineInterface;
use App\Services\AstrologyEngine\Drivers\AstrologyApiEngine;
use App\Services\AstrologyEngine\Drivers\DivineApiEngine;
use App\Services\AstrologyEngine\Drivers\NullMockEngine;
use App\Services\AstrologyEngine\Drivers\PanchangClickEngine;
use App\Services\AstrologyEngine\Drivers\ProkeralaEngine;

final class AstrologyEngineManager
{
    /** @var array<string, AstrologyEngineInterface> */
    private array $drivers = [];

    public function driver(?string $name = null): AstrologyEngineInterface
    {
        $resolved = $this->resolveDriverName($name);

        if (! isset($this->drivers[$resolved])) {
            $this->drivers[$resolved] = match ($resolved) {
                'astrologyapi' => new AstrologyApiEngine(),
                'prokerala' => new ProkeralaEngine(),
                'divineapi' => new DivineApiEngine(),
                'panchangclick' => new PanchangClickEngine(),
                default => new NullMockEngine(),
            };
        }

        return $this->drivers[$resolved];
    }

    public function resolveDriverName(?string $name = null): string
    {
        $candidate = $name;

        if ($candidate === null || trim($candidate) === '') {
            try {
                $dbDriver = SeoSetting::getValue('astrology_engine_driver');
                $candidate = is_string($dbDriver) && trim($dbDriver) !== '' ? $dbDriver : null;
            } catch (\Throwable $e) {
                $candidate = null;
            }
        }

        $candidate = strtolower(trim((string) ($candidate ?? config('seo.engine.driver', 'null'))));

        return match ($candidate) {
            'astrologyapi' => $this->hasCredentials('astrologyapi') ? 'astrologyapi' : 'null',
            'prokerala' => $this->hasCredentials('prokerala') ? 'prokerala' : 'null',
            'divineapi' => $this->hasCredentials('divineapi') ? 'divineapi' : 'null',
            'panchangclick' => $this->hasCredentials('panchangclick') ? 'panchangclick' : 'null',
            default => 'null',
        };
    }

    public function hasCredentials(string $driver): bool
    {
        return match ($driver) {
            'astrologyapi' => (function (): bool {
                $creds = AstrologyApiEngine::resolveCredentials();

                return $creds['user_id'] !== '' && $creds['api_key'] !== '';
            })(),
            'prokerala' => $this->settingOrConfig('prokerala_client_id', 'seo.prokerala.client_id') !== ''
                && $this->settingOrConfig('prokerala_client_secret', 'seo.prokerala.client_secret') !== '',
            'divineapi' => $this->settingOrConfig('divineapi_auth_token', 'seo.divineapi.auth_token') !== ''
                && $this->settingOrConfig('divineapi_api_key', 'seo.divineapi.api_key') !== '',
            'panchangclick' => $this->settingOrConfig('panchangclick_api_key', 'seo.panchangclick.api_key') !== ''
                && $this->settingOrConfig('panchangclick_base_url', 'seo.panchangclick.base_url') !== '',
            default => false,
        };
    }

    private function settingOrConfig(string $settingKey, string $configKey): string
    {
        try {
            $val = SeoSetting::getDecryptedValue($settingKey);
            if (is_string($val) && trim($val) !== '') {
                return trim($val);
            }
        } catch (\Throwable) {
        }

        return trim((string) config($configKey, ''));
    }
}
