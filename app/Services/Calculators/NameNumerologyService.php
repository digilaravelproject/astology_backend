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
            'system' => ['nullable', 'string', 'in:cheiro,chaldean,pythagorean,sepharial,modern'],
            'dob' => ['nullable', 'date'],
            'day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2101'],
        ];
    }

    public function calculate(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $system = $this->normalizeSystem((string) ($input['system'] ?? 'chaldean'));

        return $this->analyze($name, $system);
    }

    /**
     * Calculate Lucky Name Numerology compatibility between full name and birth date.
     *
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateLuckyName(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $rawSystem = strtolower(trim((string) ($input['system'] ?? 'cheiro')));
        $systemLabel = match ($rawSystem) {
            'chaldean' => 'Chaldean',
            'pythagorean' => 'Pythagorean',
            default => 'Cheiro',
        };
        $tableKey = $rawSystem === 'pythagorean' ? 'pythagorean' : 'chaldean';
        $table = self::MAPPINGS[$tableKey];

        // Resolve DOB strictly from dob or day/month/year
        $dobRaw = trim((string) ($input['dob'] ?? ''));
        if ($dobRaw === '' && !empty($input['day']) && !empty($input['month']) && !empty($input['year'])) {
            $d = (int) $input['day'];
            $m = (int) $input['month'];
            $y = (int) $input['year'];
            if (!checkdate($m, $d, $y)) {
                throw new \InvalidArgumentException('Please enter a valid date of birth.');
            }
            $dobRaw = sprintf('%04d-%02d-%02d', $y, $m, $d);
        }
        if ($dobRaw === '') {
            throw new \InvalidArgumentException('Date of birth is required for Lucky Name Numerology.');
        }
        try {
            $date = new \DateTimeImmutable($dobRaw, new \DateTimeZone('Asia/Kolkata'));
        } catch (\Throwable $e) {
            throw new \InvalidArgumentException('Please enter a valid date of birth.', 0, $e);
        }

        $reduceSingle = static function (int $n): int {
            $n = abs($n);
            while ($n > 9) {
                $n = array_sum(array_map('intval', str_split((string) $n)));
            }
            return $n > 0 ? $n : 1;
        };

        $day = (int) $date->format('j');
        $radical = $reduceSingle($day);
        $lifePath = $reduceSingle(array_sum(array_map('intval', str_split($date->format('dmY')))));

        $upper = strtoupper($name);
        $vowelsSum = 0;
        $consonantsSum = 0;
        $totalSum = 0;
        foreach (str_split($upper) as $ch) {
            if (!isset($table[$ch])) {
                continue;
            }
            $val = $table[$ch];
            $totalSum += $val;
            if (str_contains('AEIOU', $ch)) {
                $vowelsSum += $val;
            } else {
                $consonantsSum += $val;
            }
        }
        if ($totalSum === 0) {
            throw new \InvalidArgumentException('Please enter your name using English letters (A–Z).');
        }

        $destiny = $reduceSingle($totalSum);
        $heartDesire = $reduceSingle($vowelsSum);
        $personality = $reduceSingle($consonantsSum);

        // Planetary friendship harmony matrix (1–9)
        $friends = [
            1 => [1, 2, 3, 5, 9],
            2 => [1, 2, 3, 5],
            3 => [1, 2, 3, 6, 9],
            4 => [4, 5, 6, 7, 8],
            5 => [1, 2, 4, 5, 6],
            6 => [3, 4, 5, 6, 8, 9],
            7 => [2, 4, 6, 7],
            8 => [4, 5, 6, 7, 8],
            9 => [1, 3, 6, 9],
        ];
        $pairs = [
            [$destiny, $lifePath],
            [$destiny, $radical],
            [$heartDesire, $lifePath],
            [$personality, $radical],
            [$heartDesire, $personality],
        ];
        $scoreSum = 0;
        foreach ($pairs as [$a, $b]) {
            if ($a === $b) {
                $scoreSum += 100;
            } elseif (in_array($b, $friends[$a] ?? [], true)) {
                $scoreSum += 80;
            } else {
                $scoreSum += 35;
            }
        }
        $score = (int) round($scoreSum / count($pairs));

        [$statusLabel, $tone, $summary] = match (true) {
            $score >= 75 => [
                'Strong Compatibility',
                'strong',
                'Your name resonates smoothly with your birth date numbers. This alignment supports clarity, confidence, and steady momentum across key life areas.',
            ],
            $score >= 55 => [
                'Moderate Compatibility',
                'moderate',
                'Your core numbers show balanced potential with a few contrasting vibrations. Minor mindful adjustments can sharpen harmony and focus.',
            ],
            default => [
                'Weak Compatibility',
                'weak',
                'Your name shows some compatibility, but your core numbers are not well synchronized. It may lead to mixed results in key life areas.',
            ],
        };

        return [
            'success' => true,
            'calculator' => 'lucky-name',
            'name' => $name,
            'system' => $systemLabel,
            'score' => $score,
            'status' => $statusLabel,
            'lucky_name_report' => [
                'name' => $name,
                'dob_label' => $date->format('d M Y'),
                'system_label' => $systemLabel,
                'score' => $score,
                'status_label' => $statusLabel,
                'tone' => $tone,
                'summary' => $summary,
                'numbers' => [
                    ['label' => 'Life Path Number', 'value' => $lifePath],
                    ['label' => 'Radical Number', 'value' => $radical],
                    ['label' => 'Personality Number', 'value' => $personality],
                    ['label' => 'Destiny Number', 'value' => $destiny],
                    ['label' => 'Heart Desire Number', 'value' => $heartDesire],
                ],
            ],
            'disclaimer' => 'Numerology interpretations are for cultural, reflective, and informational purposes only.',
        ];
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

        if ($compoundSum === 0) {
            throw new \InvalidArgumentException('Please enter a name using English letters (A–Z).');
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
