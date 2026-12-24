<?php

declare(strict_types=1);

namespace App\Services\AstrologyEngine\Contracts;

interface AstrologyEngineInterface
{
    public function getDriverName(): string;

    /**
     * @return array<string, mixed>
     */
    public function getPanchang(
        float $lat,
        float $lng,
        string $timezone,
        string $date,
        string $locale = 'en'
    ): array;

    /**
     * @param array<string, mixed> $birthData
     * @return array<string, mixed>
     */
    public function getKundli(array $birthData, string $locale = 'en'): array;

    /**
     * @param array<string, mixed> $maleData
     * @param array<string, mixed> $femaleData
     * @return array<string, mixed>
     */
    public function getKundliMatching(
        array $maleData,
        array $femaleData,
        string $locale = 'en'
    ): array;

    /**
     * @return array<string, mixed>
     */
    public function getDailyHoroscope(
        string $sign,
        string $date,
        string $locale = 'en'
    ): array;

    /**
     * @return array<string, mixed>
     */
    public function getPlanetaryTransits(string $date, string $locale = 'en'): array;
}
