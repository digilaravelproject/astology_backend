<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use App\Services\Calculators\Contracts\CalculatorInterface;

final class NameNumerologyService implements CalculatorInterface
{
    /** @var array<string, array<string, int>> */
    private const MAPPINGS = [
        'chaldean' => [
            'A' => 1, 'I' => 1, 'J' => 1, 'Q' => 1, 'Y' => 1,
            'B' => 2, 'K' => 2, 'R' => 2,
            'C' => 3, 'G' => 3, 'L' => 3, 'S' => 3,
            'D' => 4, 'M' => 4, 'T' => 4,
            'E' => 5, 'H' => 5, 'N' => 5, 'X' => 5,
            'U' => 6, 'V' => 6, 'W' => 6,
            'O' => 7, 'Z' => 7,
            'F' => 8, 'P' => 8,
        ],
        'pythagorean' => [
            'A' => 1, 'J' => 1, 'S' => 1,
            'B' => 2, 'K' => 2, 'T' => 2,
            'C' => 3, 'L' => 3, 'U' => 3,
            'D' => 4, 'M' => 4, 'V' => 4,
            'E' => 5, 'N' => 5, 'W' => 5,
            'F' => 6, 'O' => 6, 'X' => 6,
            'G' => 7, 'P' => 7, 'Y' => 7,
            'H' => 8, 'Q' => 8, 'Z' => 8,
            'I' => 9, 'R' => 9,
        ],
        'sepharial' => [
            'A' => 1, 'I' => 1, 'J' => 1, 'Q' => 1, 'Y' => 1,
            'B' => 2, 'K' => 2, 'R' => 2,
            'C' => 3, 'G' => 3, 'L' => 3, 'S' => 3,
            'D' => 4, 'M' => 4, 'T' => 4,
            'E' => 5, 'H' => 5, 'N' => 5,
            'U' => 6, 'V' => 6, 'W' => 6, 'X' => 6,
            'O' => 7, 'Z' => 7,
            'F' => 8, 'P' => 8,
        ],
        'modern' => [
            'A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5,
            'F' => 6, 'G' => 7, 'H' => 8, 'I' => 9, 'J' => 1,
            'K' => 2, 'L' => 3, 'M' => 4, 'N' => 5, 'O' => 6,
            'P' => 7, 'Q' => 8, 'R' => 9, 'S' => 1, 'T' => 2,
            'U' => 3, 'V' => 4, 'W' => 5, 'X' => 6, 'Y' => 7,
            'Z' => 8,
        ],
    ];

    /** @var array<int, array{planet: string, color: string, day: string, meaning: string}> */
    private const MEANINGS = [
        1 => ['planet' => 'Sun', 'color' => 'Gold / Orange', 'day' => 'Sunday', 'meaning' => 'Leadership, independence, initiative, and self-belief.'],
        2 => ['planet' => 'Moon', 'color' => 'White / Silver', 'day' => 'Monday', 'meaning' => 'Harmony, diplomacy, intuition, and cooperation.'],
        3 => ['planet' => 'Jupiter', 'color' => 'Yellow / Saffron', 'day' => 'Thursday', 'meaning' => 'Creativity, optimism, expression, and growth.'],
        4 => ['planet' => 'Rahu / Uranus', 'color' => 'Electric Blue / Grey', 'day' => 'Saturday', 'meaning' => 'Discipline, structure, practicality, and resilience.'],
        5 => ['planet' => 'Mercury', 'color' => 'Green', 'day' => 'Wednesday', 'meaning' => 'Adaptability, curiosity, communication, and movement.'],
        6 => ['planet' => 'Venus', 'color' => 'White / Light Pink', 'day' => 'Friday', 'meaning' => 'Care, beauty, responsibility, and domestic harmony.'],
        7 => ['planet' => 'Ketu / Neptune', 'color' => 'Violet / Sea Green', 'day' => 'Monday', 'meaning' => 'Wisdom, introspection, spirituality, and analysis.'],
        8 => ['planet' => 'Saturn', 'color' => 'Dark Blue / Black', 'day' => 'Saturday', 'meaning' => 'Ambition, authority, karma, and enduring success.'],
        9 => ['planet' => 'Mars', 'color' => 'Red / Coral', 'day' => 'Tuesday', 'meaning' => 'Courage, compassion, energy, and completion.'],
        11 => ['planet' => 'Moon (Master)', 'color' => 'Pearl White / Silver', 'day' => 'Monday', 'meaning' => 'Master intuition, inspiration, and spiritual insight.'],
        22 => ['planet' => 'Rahu / Master Builder', 'color' => 'Royal Blue / Gold', 'day' => 'Saturday', 'meaning' => 'Master builder energy turning vision into lasting reality.'],
        33 => ['planet' => 'Venus / Master Teacher', 'color' => 'Cream / Rose Gold', 'day' => 'Thursday', 'meaning' => 'Master teacher vibration focused on upliftment and service.'],
    ];

    public function getKey(): string
    {
        return 'name-numerology';
    }

    public function getValidationRules(): array
    {
        return [
            'name' => ['required', 'string', 'min:1', 'max:120'],
            'system' => ['nullable', 'string', 'in:chaldean,pythagorean,sepharial,modern'],
        ];
    }

    public function calculate(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $system = $this->normalizeSystem((string) ($input['system'] ?? 'chaldean'));

        return $this->analyze($name, $system);
    }

    /**
     * @return array<string, mixed>
     */
    public function calculateChaldean(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));

        return $this->analyze($name, 'chaldean');
    }

    /**
     * @return array<string, mixed>
     */
    public function analyze(string $name, string $system = 'chaldean'): array
    {
        $resolvedSystem = $this->normalizeSystem($system);
        $table = self::MAPPINGS[$resolvedSystem];
        $upper = strtoupper($name);

        $breakdown = [];
        $compoundSum = 0;

        foreach (str_split($upper) as $char) {
            if (! isset($table[$char])) {
                continue;
            }

            $value = $table[$char];
            $compoundSum += $value;
            $breakdown[] = [
                'letter' => $char,
                'value' => $value,
            ];
        }

        $coreNumber = $this->reduceNumber($compoundSum, true);
        $reducedSingle = $this->reduceNumber($compoundSum, false);
        $meta = self::MEANINGS[$coreNumber] ?? self::MEANINGS[$reducedSingle] ?? self::MEANINGS[1];

        return [
            'success' => true,
            'calculator' => $resolvedSystem === 'chaldean' ? 'chaldean-numerology' : 'name-numerology',
            'system' => $resolvedSystem,
            'input' => [
                'name' => $name,
            ],
            'letter_breakdown' => $breakdown,
            'compound_sum' => $compoundSum,
            'core_number' => $coreNumber,
            'is_master_number' => in_array($coreNumber, [11, 22, 33], true),
            'single_digit' => $reducedSingle,
            'meaning' => $meta['meaning'],
            'lucky_color' => $meta['color'],
            'lucky_day' => $meta['day'],
            'ruling_planet' => $meta['planet'],
            'disclaimer' => 'Numerology results are for cultural, reflective, and entertainment purposes only.',
        ];
    }

    public function reduceNumber(int $number, bool $preserveMaster = true): int
    {
        $current = abs($number);

        while ($current > 9) {
            if ($preserveMaster && in_array($current, [11, 22, 33], true)) {
                return $current;
            }

            $sum = 0;
            foreach (str_split((string) $current) as $digit) {
                $sum += (int) $digit;
            }
            $current = $sum;
        }

        return $current;
    }

    private function normalizeSystem(string $system): string
    {
        $normalized = strtolower(trim($system));

        return array_key_exists($normalized, self::MAPPINGS) ? $normalized : 'chaldean';
    }
}
