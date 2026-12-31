<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use App\Services\Calculators\Contracts\CalculatorInterface;

final class LuckyNumberNumerologyService implements CalculatorInterface
{
    /** @var array<int, string> */
    private const VIBRATIONS = [
        1 => 'Leadership, confidence, fresh starts, and authority.',
        2 => 'Harmony, balance, partnerships, and calm energy.',
        3 => 'Growth, optimism, visibility, and creative expression.',
        4 => 'Stability, structure, grounded work, and protection.',
        5 => 'Movement, networking, adaptability, and smart communication.',
        6 => 'Prosperity, comfort, trust, and family harmony.',
        7 => 'Insight, research, focus, and spiritual protection.',
        8 => 'Ambition, financial discipline, and long-term mastery.',
        9 => 'Completion, generosity, energy, and broad impact.',
    ];

    public function __construct(
        private readonly NameNumerologyService $nameService = new NameNumerologyService()
    ) {
    }

    public function getKey(): string
    {
        return 'mobile-number';
    }

    public function getValidationRules(): array
    {
        return [
            'value' => ['required', 'string', 'max:120'],
            'dob' => ['nullable', 'date'],
            'system' => ['nullable', 'string', 'in:chaldean,pythagorean'],
        ];
    }

    public function calculate(array $input): array
    {
        return $this->calculateMobileNumber($input);
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateMobileNumber(array $input): array
    {
        $raw = (string) ($input['mobile'] ?? $input['value'] ?? '');

        return $this->analyzeDigits($raw, 'mobile-number', $input);
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateVehicleNumber(array $input): array
    {
        $raw = (string) ($input['vehicle_number'] ?? $input['value'] ?? '');

        return $this->analyzeDigits($raw, 'vehicle-number', $input);
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateBusinessName(array $input): array
    {
        $name = trim((string) ($input['business_name'] ?? $input['name'] ?? $input['value'] ?? ''));
        $system = $this->normalizeSystem((string) ($input['system'] ?? 'chaldean'));

        return $this->analyzeName($name, $system, 'business-name');
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateBabyName(array $input): array
    {
        $name = trim((string) ($input['baby_name'] ?? $input['name'] ?? $input['value'] ?? ''));
        $system = $this->normalizeSystem((string) ($input['system'] ?? 'chaldean'));

        return $this->analyzeName($name, $system, 'baby-name');
    }

    /** @var array<int, array{planet: string, color: string, day: string}> */
    private const NUMBER_META = [
        1 => ['planet' => 'Sun', 'color' => 'Gold / Orange', 'day' => 'Sunday'],
        2 => ['planet' => 'Moon', 'color' => 'White / Silver', 'day' => 'Monday'],
        3 => ['planet' => 'Jupiter', 'color' => 'Yellow / Saffron', 'day' => 'Thursday'],
        4 => ['planet' => 'Rahu', 'color' => 'Blue / Grey', 'day' => 'Saturday'],
        5 => ['planet' => 'Mercury', 'color' => 'Green', 'day' => 'Wednesday'],
        6 => ['planet' => 'Venus', 'color' => 'White / Pastel Pink', 'day' => 'Friday'],
        7 => ['planet' => 'Ketu', 'color' => 'Violet / Sea Green', 'day' => 'Monday'],
        8 => ['planet' => 'Saturn', 'color' => 'Dark Blue / Black', 'day' => 'Saturday'],
        9 => ['planet' => 'Mars', 'color' => 'Red / Coral', 'day' => 'Tuesday'],
    ];

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    private function analyzeDigits(string $raw, string $calculator, array $input = []): array
    {
        $digitsOnly = preg_replace('/\D+/', '', $raw) ?? '';
        if ($digitsOnly === '') {
            throw new \InvalidArgumentException('Please enter valid digits (0–9).');
        }
        if ($calculator === 'mobile-number' && strlen($digitsOnly) < 7) {
            throw new \InvalidArgumentException('Please enter a valid mobile number (at least 7 digits).');
        }

        $digits = array_map('intval', str_split($digitsOnly));
        $compound = array_sum($digits);
        $single = $this->nameService->reduceNumber($compound, false);
        if ($single === 0) {
            $single = 1;
        }
        $meta = self::NUMBER_META[$single] ?? self::NUMBER_META[1];

        $result = [
            'success' => true,
            'calculator' => $calculator,
            'input_number' => $raw,
            'compound_sum' => $compound,
            'lucky_number' => $single,
            'ruling_planet' => $meta['planet'],
            'lucky_color' => $meta['color'],
            'lucky_day' => $meta['day'],
            'vibration' => self::VIBRATIONS[$single] ?? self::VIBRATIONS[1],
            'disclaimer' => 'Numerology results are for cultural, reflective, and entertainment purposes only.',
        ];

        // Optional personal compatibility against Date of Birth (matches AstroTalk)
        $dobRaw = trim((string) ($input['dob'] ?? ''));
        if ($dobRaw !== '') {
            try {
                $date = new \DateTimeImmutable($dobRaw, new \DateTimeZone('Asia/Kolkata'));
                $destiny = $this->nameService->reduceNumber(array_sum(array_map('intval', str_split($date->format('dmY')))), false);
                $driver = $this->nameService->reduceNumber((int) $date->format('j'), false);
                $friends = [
                    1 => [1, 2, 3, 5, 9], 2 => [1, 2, 3, 5], 3 => [1, 2, 3, 6, 9],
                    4 => [4, 5, 6, 7, 8], 5 => [1, 2, 4, 5, 6], 6 => [3, 4, 5, 6, 8, 9],
                    7 => [2, 4, 6, 7], 8 => [4, 5, 6, 7, 8], 9 => [1, 3, 6, 9],
                ];
                $enemies = [
                    1 => [6, 8], 2 => [4, 8, 9], 3 => [5, 6], 4 => [1, 2, 9],
                    5 => [], 6 => [1, 2], 7 => [1, 9], 8 => [1, 2, 9], 9 => [2, 4, 5],
                ];
                $isFriendly = $single === $destiny || in_array($single, $friends[$destiny] ?? [], true) || $single === $driver;
                $isEnemy = in_array($single, $enemies[$destiny] ?? [], true);
                $result['destiny_number'] = $destiny;
                $result['compatibility_status'] = $isFriendly
                    ? 'Compatible'
                    : ($isEnemy ? 'Not Compatible' : 'Neutral');
            } catch (\Throwable) {
            }
        }

        return $result;
    }

    /**
     * @return array<string, mixed>
     */
    private function analyzeName(string $name, string $system, string $calculator): array
    {
        $result = $this->nameService->analyze($name, $system);
        $single = (int) ($result['single_digit'] ?? 1);

        $result['calculator'] = $calculator;
        $result['vibration'] = self::VIBRATIONS[$single] ?? self::VIBRATIONS[1];

        return $result;
    }

    private function normalizeSystem(string $system): string
    {
        $normalized = strtolower(trim($system));

        return in_array($normalized, ['chaldean', 'pythagorean'], true) ? $normalized : 'chaldean';
    }
}
