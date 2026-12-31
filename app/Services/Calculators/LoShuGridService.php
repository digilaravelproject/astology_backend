<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use App\Services\Calculators\Contracts\CalculatorInterface;
use DateTimeImmutable;
use InvalidArgumentException;
use Throwable;

final class LoShuGridService implements CalculatorInterface
{
    /** @var array<int, array<int, int>> */
    private const GRID_LAYOUT = [
        [4, 9, 2],
        [3, 5, 7],
        [8, 1, 6],
    ];

    /** @var array<string, array<int, int>> */
    private const PLANES = [
        'mental' => [4, 9, 2],
        'emotional' => [3, 5, 7],
        'practical' => [8, 1, 6],
    ];

    public function getKey(): string
    {
        return 'lo-shu-grid';
    }

    public function getValidationRules(): array
    {
        return [
            'dob' => ['required', 'date'],
        ];
    }

    public function calculate(array $input): array
    {
        $dob = trim((string) ($input['dob'] ?? ''));
        if ($dob === '') {
            throw new InvalidArgumentException('A valid date of birth is required.');
        }

        try {
            $date = new DateTimeImmutable($dob, new \DateTimeZone('Asia/Kolkata'));
        } catch (Throwable $e) {
            throw new InvalidArgumentException('Invalid date of birth format.', 0, $e);
        }

        $digitsStr = $date->format('dmY');
        $counts = array_fill(1, 9, 0);

        foreach (str_split($digitsStr) as $char) {
            $digit = (int) $char;
            if ($digit >= 1 && $digit <= 9) {
                $counts[$digit]++;
            }
        }

        // Add Driver (Mulank / birth day reduced) & Conductor (Bhagyank / full DOB reduced) — standard Lo Shu method
        $reduceSingle = static function (int $n): int {
            $n = abs($n);
            while ($n > 9) {
                $n = array_sum(array_map('intval', str_split((string) $n)));
            }
            return $n;
        };
        $driver = $reduceSingle((int) $date->format('j'));
        $conductor = $reduceSingle(array_sum(array_map('intval', str_split($digitsStr))));
        if ($driver >= 1 && $driver <= 9) {
            $counts[$driver]++;
        }
        if ($conductor >= 1 && $conductor <= 9) {
            $counts[$conductor]++;
        }

        $matrix = [];
        foreach (self::GRID_LAYOUT as $row) {
            $matrixRow = [];
            foreach ($row as $num) {
                $matrixRow[] = [
                    'number' => $num,
                    'count' => $counts[$num],
                    'display' => $counts[$num] > 0 ? str_repeat((string) $num, $counts[$num]) : '',
                ];
            }
            $matrix[] = $matrixRow;
        }

        $missing = [];
        $repeated = [];
        foreach ($counts as $num => $count) {
            if ($count === 0) {
                $missing[] = $num;
            } elseif ($count > 1) {
                $repeated[$num] = $count;
            }
        }

        $planes = [];
        foreach (self::PLANES as $planeKey => $planeNumbers) {
            $present = 0;
            foreach ($planeNumbers as $num) {
                if ($counts[$num] > 0) {
                    $present++;
                }
            }

            $planes[$planeKey] = [
                'numbers' => $planeNumbers,
                'present_count' => $present,
                'total' => count($planeNumbers),
                'strength_percent' => (int) round(($present / count($planeNumbers)) * 100),
                'status' => match ($present) {
                    3 => 'Strong',
                    2 => 'Moderate',
                    1 => 'Developing',
                    default => 'Missing',
                },
            ];
        }

        return [
            'success' => true,
            'calculator' => 'lo-shu-grid',
            'input' => [
                'dob' => $date->format('Y-m-d'),
            ],
            'matrix' => $matrix,
            'grid' => $counts,
            'digit_counts' => $counts,
            'missing_numbers' => $missing,
            'repeated_numbers' => $repeated,
            'planes' => $planes,
            'disclaimer' => 'Lo Shu Grid interpretations are for cultural, reflective, and entertainment purposes only.',
        ];
    }
}
