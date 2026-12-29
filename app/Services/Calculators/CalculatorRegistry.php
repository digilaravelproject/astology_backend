<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use InvalidArgumentException;

final class CalculatorRegistry
{
    /** @var array<string, array{0: class-string, 1: string}> */
    private const HANDLERS = [
        'name-numerology' => [NameNumerologyService::class, 'calculate'],
        'chaldean-numerology' => [NameNumerologyService::class, 'calculateChaldean'],
        'life-path' => [LifePathNumerologyService::class, 'calculate'],
        'mulank' => [LifePathNumerologyService::class, 'calculateMulank'],
        'destiny-number' => [LifePathNumerologyService::class, 'calculateDestinyNumber'],
        'mobile-number' => [LuckyNumberNumerologyService::class, 'calculateMobileNumber'],
        'vehicle-number' => [LuckyNumberNumerologyService::class, 'calculateVehicleNumber'],
        'lucky-name' => [NameNumerologyService::class, 'calculateLuckyName'],
        'business-name' => [LuckyNumberNumerologyService::class, 'calculateBusinessName'],
        'baby-name' => [LuckyNumberNumerologyService::class, 'calculateBabyName'],
        'lo-shu-grid' => [LoShuGridService::class, 'calculate'],
        'love' => [LoveCompatibilityService::class, 'calculateLove'],
        'flames' => [LoveCompatibilityService::class, 'calculateFlames'],
        'friendship' => [LoveCompatibilityService::class, 'calculateFriendship'],
        'name-compatibility' => [LoveCompatibilityService::class, 'calculateNameCompatibility'],
        'age' => [UtilityCalculatorService::class, 'calculateAge'],
        'sun-sign' => [UtilityCalculatorService::class, 'calculateSunSign'],
        'rashi' => [VedicAstrologyCalculatorService::class, 'calculateRashi'],
        'ascendant' => [VedicAstrologyCalculatorService::class, 'calculateAscendant'],
        'rising-sign' => [VedicAstrologyCalculatorService::class, 'calculateAscendant'],
        'nakshatra' => [VedicAstrologyCalculatorService::class, 'calculateNakshatra'],
        'dasha' => [VedicAstrologyCalculatorService::class, 'calculateDasha'],
        'moon-phase' => [VedicAstrologyCalculatorService::class, 'calculateMoonPhase'],
        'mangal-dosh' => [VedicAstrologyCalculatorService::class, 'calculateMangalDosh'],
        'sade-sati' => [VedicAstrologyCalculatorService::class, 'calculateSadeSati'],
        'kaal-sarp' => [VedicAstrologyCalculatorService::class, 'calculateKaalSarp'],
        'atmakaraka' => [VedicAstrologyCalculatorService::class, 'calculateAtmakaraka'],
        'ishta-devata' => [VedicAstrologyCalculatorService::class, 'calculateIshtaDevata'],
        'birth-chart' => [VedicAstrologyCalculatorService::class, 'calculateBirthChart'],
        'transit-chart' => [VedicAstrologyCalculatorService::class, 'calculateTransitChart'],
    ];

    /** @var array<class-string, object> */
    private array $instances = [];

    public function has(string $handler): bool
    {
        return array_key_exists(strtolower(trim($handler)), self::HANDLERS);
    }

    /**
     * @return list<string>
     */
    public function keys(): array
    {
        return array_keys(self::HANDLERS);
    }

    /**
     * @return array{class: class-string, method: string}
     */
    public function resolve(string $handler): array
    {
        $key = strtolower(trim($handler));

        if (! isset(self::HANDLERS[$key])) {
            throw new InvalidArgumentException("Unknown calculator service_handler [{$handler}].");
        }

        [$class, $method] = self::HANDLERS[$key];

        return [
            'class' => $class,
            'method' => $method,
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function dispatch(string $handler, array $input): array
    {
        $target = $this->resolve($handler);
        $instance = $this->instantiate($target['class']);
        $method = $target['method'];

        /** @var array<string, mixed> $result */
        $result = $instance->{$method}($input);

        return $result;
    }

    /**
     * @param class-string $class
     */
    private function instantiate(string $class): object
    {
        if (! isset($this->instances[$class])) {
            $this->instances[$class] = new $class();
        }

        return $this->instances[$class];
    }
}
