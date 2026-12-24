<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use App\Services\Calculators\Contracts\CalculatorInterface;
use DateTimeImmutable;
use InvalidArgumentException;
use Throwable;

final class LifePathNumerologyService implements CalculatorInterface
{
    /** @var array<int, string> */
    private const INTERPRETATIONS = [
        1 => 'Independent pioneer driven by ambition, originality, and self-direction.',
        2 => 'Diplomatic peacemaker gifted with empathy, patience, and collaboration.',
        3 => 'Expressive communicator who thrives through creativity, joy, and storytelling.',
        4 => 'Steady builder focused on discipline, reliability, and practical foundations.',
        5 => 'Freedom-loving explorer energized by change, curiosity, and versatility.',
        6 => 'Nurturing guardian guided by responsibility, harmony, and heartfelt service.',
        7 => 'Reflective seeker drawn to truth, research, philosophy, and inner wisdom.',
        8 => 'Strategic achiever oriented toward leadership, mastery, and tangible results.',
        9 => 'Compassionate humanitarian motivated by empathy, perspective, and completion.',
        11 => 'Master Number 11: Intuitive visionary with heightened sensitivity and inspiration.',
        22 => 'Master Number 22: Master builder capable of turning bold ideals into structure.',
        33 => 'Master Number 33: Master teacher symbolizing selfless guidance and upliftment.',
    ];

    public function getKey(): string
    {
        return 'life-path';
    }

    public function getValidationRules(): array
    {
        return [
            'dob' => ['required', 'date'],
        ];
    }

    public function calculate(array $input): array
    {
        return $this->analyzeDob((string) ($input['dob'] ?? ''), 'life-path');
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateMulank(array $input): array
    {
        return $this->analyzeDob((string) ($input['dob'] ?? ''), 'mulank');
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateDestinyNumber(array $input): array
    {
        return $this->analyzeDob((string) ($input['dob'] ?? ''), 'destiny-number');
    }

    /**
     * @return array<string, mixed>
     */
    private function analyzeDob(string $dob, string $focus): array
    {
        $date = $this->parseDate($dob);
        $day = (int) $date->format('j');
        $month = (int) $date->format('n');
        $year = (int) $date->format('Y');

        $lifePath = $this->reduce(
            $this->reduce($day, true) + $this->reduce($month, true) + $this->reduce($year, true),
            true
        );
        $mulank = $this->reduce($day, false);
        $bhagyank = $this->reduce($this->sumDigits($date->format('dmY')), true);

        $primary = match ($focus) {
            'mulank' => $mulank,
            'destiny-number' => $bhagyank,
            default => $lifePath,
        };

        return [
            'success' => true,
            'calculator' => $focus,
            'input' => [
                'dob' => $date->format('Y-m-d'),
            ],
            'life_path_number' => $lifePath,
            'mulank' => $mulank,
            'bhagyank' => $bhagyank,
            'primary_number' => $primary,
            'is_master_number' => in_array($primary, [11, 22, 33], true),
            'interpretation' => [
                'primary' => self::INTERPRETATIONS[$primary] ?? self::INTERPRETATIONS[$this->reduce($primary, false)],
                'life_path' => self::INTERPRETATIONS[$lifePath] ?? self::INTERPRETATIONS[$this->reduce($lifePath, false)],
                'mulank' => self::INTERPRETATIONS[$mulank] ?? self::INTERPRETATIONS[1],
                'bhagyank' => self::INTERPRETATIONS[$bhagyank] ?? self::INTERPRETATIONS[$this->reduce($bhagyank, false)],
            ],
            'disclaimer' => 'Numerology interpretations are for cultural, reflective, and entertainment purposes only.',
        ];
    }

    private function parseDate(string $dob): DateTimeImmutable
    {
        $trimmed = trim($dob);
        if ($trimmed === '') {
            throw new InvalidArgumentException('A valid date of birth is required.');
        }

        try {
            return new DateTimeImmutable($trimmed);
        } catch (Throwable $e) {
            throw new InvalidArgumentException('Invalid date of birth format.', 0, $e);
        }
    }

    private function sumDigits(string $digits): int
    {
        $sum = 0;
        foreach (str_split($digits) as $char) {
            if (ctype_digit($char)) {
                $sum += (int) $char;
            }
        }

        return $sum;
    }

    private function reduce(int $value, bool $preserveMaster): int
    {
        $current = abs($value);

        while ($current > 9) {
            if ($preserveMaster && in_array($current, [11, 22, 33], true)) {
                return $current;
            }

            $current = $this->sumDigits((string) $current);
        }

        return $current;
    }
}
