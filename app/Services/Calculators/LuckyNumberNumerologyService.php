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

        return $this->analyzeDigits($raw, 'mobile-number');
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateVehicleNumber(array $input): array
    {
        $raw = (string) ($input['vehicle_number'] ?? $input['value'] ?? '');

        return $this->analyzeDigits($raw, 'vehicle-number');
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

    /**
     * @return array<string, mixed>
     */
    private function analyzeDigits(string $raw, string $calculator): array
    {
        $digitsOnly = preg_replace('/\D+/', '', $raw) ?? '';
        $digits = $digitsOnly !== '' ? array_map('intval', str_split($digitsOnly)) : [];
        $compound = array_sum($digits);
        $single = $this->nameService->reduceNumber($compound, false);

        return [
            'success' => true,
            'calculator' => $calculator,
            'input' => [
                'raw' => $raw,
                'digits_extracted' => $digitsOnly,
            ],
            'compound_sum' => $compound,
            'lucky_number' => $single,
            'vibration' => self::VIBRATIONS[$single] ?? self::VIBRATIONS[1],
            'disclaimer' => 'Numerology results are for cultural, reflective, and entertainment purposes only.',
        ];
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
