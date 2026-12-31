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

    /** @var array<int, array{archetype: string, description: string}> */
    private const MULANK_PROFILES = [
        1 => [
            'archetype' => 'The Born Leader',
            'description' => 'People with Mulank 1 are independent, ambitious, and naturally confident. You prefer taking initiative, creating original paths, and inspiring others through bold action. Careers in leadership, entrepreneurship, and innovation suit you strongly.',
        ],
        2 => [
            'archetype' => 'The Peace Maker',
            'description' => 'People with Mulank 2 are intuitive, diplomatic, and emotionally perceptive. You value harmony, thoughtful partnerships, and gentle cooperation. Your calm presence helps resolve conflicts and brings comfort to the people around you.',
        ],
        3 => [
            'archetype' => 'The Creative Soul',
            'description' => 'People with Mulank 3 are expressive, optimistic, and brimming with imagination. You shine in communication, teaching, writing, and artistic pursuits. Your warmth and enthusiasm naturally uplift groups and spark fresh ideas.',
        ],
        4 => [
            'archetype' => 'The Builder',
            'description' => 'People with Mulank 4 are practical, dependable, and deeply disciplined. You thrive on structure, honest hard work, and steady long-term planning. Others rely on your grounded thinking when turning big goals into lasting reality.',
        ],
        5 => [
            'archetype' => 'The Explorer',
            'description' => 'People with Mulank 5 are curious, adaptable, and energized by freedom and change. You learn quickly, love travel and new ideas, and communicate effortlessly across circles. Flexibility and wit are your natural superpowers.',
        ],
        6 => [
            'archetype' => 'The Caregiver',
            'description' => 'People with Mulank 6 are loving, kind, and always ready to support others. You care deeply about family and friends and naturally bring harmony wherever you go. Teaching, healing, design, and service align beautifully with your calm energy.',
        ],
        7 => [
            'archetype' => 'The Thinker',
            'description' => 'People with Mulank 7 are reflective, analytical, and drawn toward deeper truth. You enjoy research, solitude, philosophy, and spiritual inquiry. Your quiet observation uncovers insights that others often overlook.',
        ],
        8 => [
            'archetype' => 'The Power Player',
            'description' => 'People with Mulank 8 are determined, strategic, and built for lasting responsibility. You possess strong business instincts, resilience, and focus on tangible results. Patience and fairness unlock your greatest achievements.',
        ],
        9 => [
            'archetype' => 'The Giver',
            'description' => 'People with Mulank 9 are compassionate, courageous, and guided by a generous heart. You think beyond self-interest and care deeply about making a meaningful difference. Creativity, mentorship, and service fulfill your spirit.',
        ],
    ];

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateMulank(array $input): array
    {
        $dob = (string) ($input['dob'] ?? '');
        if ($dob === '' && !empty($input['day']) && !empty($input['month']) && !empty($input['year'])) {
            $dob = sprintf('%04d-%02d-%02d', (int) $input['year'], (int) $input['month'], (int) $input['day']);
        }

        $result = $this->analyzeDob($dob, 'mulank');
        $num = (int) ($result['mulank'] ?? 1);
        $profile = self::MULANK_PROFILES[$num] ?? self::MULANK_PROFILES[1];
        $name = trim((string) ($input['name'] ?? ''));

        $result['mulank_report'] = [
            'has_name' => $name !== '',
            'name' => $name !== '' ? $name : 'Your',
            'number' => $num,
            'archetype' => $profile['archetype'],
            'description' => $profile['description'],
        ];

        return $result;
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateDestinyNumber(array $input): array
    {
        $dob = (string) ($input['dob'] ?? '');
        if ($dob === '' && !empty($input['day']) && !empty($input['month']) && !empty($input['year'])) {
            $dob = sprintf('%04d-%02d-%02d', (int) $input['year'], (int) $input['month'], (int) $input['day']);
        }
        $result = $this->analyzeDob($dob, 'destiny-number');
        $num = (int) ($result['bhagyank'] ?? 1);
        $baseNum = $num > 9 && !in_array($num, [11, 22, 33], true) ? $this->reduce($num, false) : $num;
        $profile = self::MULANK_PROFILES[$this->reduce($num, false)] ?? self::MULANK_PROFILES[1];
        $name = trim((string) ($input['name'] ?? ''));
        $result['destiny_number'] = $num;
        $result['archetype'] = $profile['archetype'];
        $result['meaning'] = self::INTERPRETATIONS[$baseNum] ?? $profile['description'];
        $result['destiny_report'] = [
            'has_name' => $name !== '',
            'name' => $name !== '' ? $name : 'Your',
            'number' => $this->reduce($num, false),
            'master_number' => in_array($num, [11, 22, 33], true) ? $num : null,
            'archetype' => $profile['archetype'],
            'description' => $result['meaning'],
        ];

        return $result;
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
