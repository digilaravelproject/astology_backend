<?php

declare(strict_types=1);

namespace App\Services\AstrologyEngine;

use App\Models\SeoSetting;
use App\Services\AstrologyEngine\Contracts\AstrologyEngineInterface;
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
            'prokerala' => $this->hasCredentials('prokerala') ? 'prokerala' : 'null',
            'divineapi' => $this->hasCredentials('divineapi') ? 'divineapi' : 'null',
            'panchangclick' => $this->hasCredentials('panchangclick') ? 'panchangclick' : 'null',
            default => 'null',
        };
    }

    private function hasCredentials(string $driver): bool
    {
        return match ($driver) {
            'prokerala' => (string) config('seo.prokerala.client_id', '') !== ''
                && (string) config('seo.prokerala.client_secret', '') !== '',
            'divineapi' => (string) config('seo.divineapi.auth_token', '') !== ''
                && (string) config('seo.divineapi.api_key', '') !== '',
            'panchangclick' => (string) config('seo.panchangclick.api_key', '') !== ''
                && (string) config('seo.panchangclick.base_url', '') !== '',
            default => false,
        };
    }
}
