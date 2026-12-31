<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use App\Services\Calculators\Contracts\CalculatorInterface;

final class LoveCompatibilityService implements CalculatorInterface
{
    /** @var array<string, array{label: string, description: string, icon: string, gradient: string}> */
    private const FLAMES_MAP = [
        'F' => [
            'label' => 'Friends',
            'icon' => '🤝',
            'gradient' => 'linear-gradient(135deg, #d97706 0%, #f59e0b 100%)',
            'description' => 'A warm bond built on companionship, trust, and shared laughs that easily stands the test of time.',
        ],
        'L' => [
            'label' => 'Lovers',
            'icon' => '❤️',
            'gradient' => 'linear-gradient(135deg, #be123c 0%, #e11d48 100%)',
            'description' => 'Strong romantic chemistry and mutual affection! Your connection glows with warmth and emotional spark.',
        ],
        'A' => [
            'label' => 'Affection',
            'icon' => '💕',
            'gradient' => 'linear-gradient(135deg, #a21caf 0%, #ec4899 100%)',
            'description' => 'Tender care, genuine admiration, and gentle emotional warmth define your special bond.',
        ],
        'M' => [
            'label' => 'Marriage',
            'icon' => '💒',
            'gradient' => 'linear-gradient(135deg, #0f766e 0%, #14b8a6 100%)',
            'description' => "You're wonderful life-partner material! Your compatibility reflects a strong foundation for lasting love and happiness.",
        ],
        'E' => [
            'label' => 'Enemy',
            'icon' => '⚡',
            'gradient' => 'linear-gradient(135deg, #475569 0%, #1e293b 100%)',
            'description' => 'Playful rivalry and bold differing perspectives—patience and open listening can turn sparks into respect.',
        ],
        'S' => [
            'label' => 'Siblings',
            'icon' => '👫',
            'gradient' => 'linear-gradient(135deg, #4338ca 0%, #6366f1 100%)',
            'description' => 'A protective, loyal, family-like closeness rooted in unconditional support and honest camaraderie.',
        ],
    ];

    public function getKey(): string
    {
        return 'love';
    }

    public function getValidationRules(): array
    {
        return [
            'first_name' => ['required', 'string', 'min:1', 'max:100'],
            'second_name' => ['required', 'string', 'min:1', 'max:100'],
        ];
    }

    public function calculate(array $input): array
    {
        return $this->calculateLove($input);
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateLove(array $input): array
    {
        [$first, $second] = $this->extractNames($input);
        $score = $this->deterministicScore($first, $second, 'love', 45, 99);

        $tier = match (true) {
            $score >= 90 => [
                'label' => 'Soulmate Bond',
                'tone' => 'soulmate',
                'message' => 'Your names vibrate in deep harmony, reflecting effortless warmth, strong mutual trust, and shared long-term vision.',
            ],
            $score >= 70 => [
                'label' => 'A Promising Bond',
                'tone' => 'promising',
                'message' => 'Strong chemistry and genuine affection shine between you two. Open communication will keep this connection thriving.',
            ],
            $score >= 50 => [
                'label' => 'A Growing Bond',
                'tone' => 'growing',
                'message' => 'Balanced give-and-take builds real strength here. With patience, respect, and open dialogue, your bond deepens beautifully.',
            ],
            default => [
                'label' => 'A Tender Bond',
                'tone' => 'tender',
                'message' => 'Different rhythms can still create meaningful love. Empathy, curiosity, and clear boundaries help both hearts feel heard.',
            ],
        };

        $g1 = in_array(strtolower((string) ($input['g1'] ?? 'male')), ['male', 'female'], true)
            ? strtolower((string) ($input['g1'] ?? 'male'))
            : 'male';
        $g2 = in_array(strtolower((string) ($input['g2'] ?? 'female')), ['male', 'female'], true)
            ? strtolower((string) ($input['g2'] ?? 'female'))
            : 'female';

        $subScores = [
            ['label' => 'Chemistry',     'score' => $this->deterministicScore($first, $second, 'love:chemistry',     max(40, $score - 12), min(99, $score + 10)), 'icon' => 'fa-fire'],
            ['label' => 'Trust',         'score' => $this->deterministicScore($first, $second, 'love:trust',         max(40, $score - 10), min(99, $score + 10)), 'icon' => 'fa-shield-heart'],
            ['label' => 'Communication', 'score' => $this->deterministicScore($first, $second, 'love:communication', max(40, $score - 10), min(99, $score + 12)), 'icon' => 'fa-comments'],
            ['label' => 'Longevity',     'score' => $this->deterministicScore($first, $second, 'love:longevity',     max(40, $score - 14), min(99, $score + 8)),  'icon' => 'fa-infinity'],
        ];

        return [
            'success' => true,
            'calculator' => 'love',
            'input' => ['first_name' => $first, 'second_name' => $second],
            'score' => $score,
            'label' => $tier['label'],
            'love_report' => [
                'first_name' => $first,
                'second_name' => $second,
                'g1' => $g1,
                'g2' => $g2,
                'score' => $score,
                'tier' => $tier['label'],
                'tone' => $tier['tone'],
                'message' => $tier['message'],
                'sub_scores' => $subScores,
            ],
            'disclaimer' => 'For entertainment purposes only. Real relationships are built on trust, communication, and respect.',
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateFlames(array $input): array
    {
        [$first, $second] = $this->extractNames($input);

        $lettersA = str_split($this->normalizeLetters($first));
        $lettersB = str_split($this->normalizeLetters($second));

        foreach ($lettersA as $indexA => $char) {
            $indexB = array_search($char, $lettersB, true);
            if ($indexB !== false) {
                unset($lettersA[$indexA], $lettersB[$indexB]);
            }
        }

        $remainingCount = count($lettersA) + count($lettersB);
        $flames = ['F', 'L', 'A', 'M', 'E', 'S'];

        if ($remainingCount === 0) {
            $resultLetter = 'F';
        } else {
            $index = 0;
            while (count($flames) > 1) {
                $index = ($index + $remainingCount - 1) % count($flames);
                array_splice($flames, $index, 1);
            }
            $resultLetter = $flames[0];
        }

        $meta = self::FLAMES_MAP[$resultLetter];

        return [
            'success' => true,
            'calculator' => 'flames',
            'input' => ['first_name' => $first, 'second_name' => $second],
            'remaining_count' => $remainingCount,
            'letter' => $resultLetter,
            'result' => $meta['label'],
            'description' => $meta['description'],
            'flames_report' => [
                'first_name' => $first,
                'second_name' => $second,
                'letter' => $resultLetter,
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'gradient' => $meta['gradient'],
                'description' => $meta['description'],
            ],
            'disclaimer' => 'For entertainment purposes only.',
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateFriendship(array $input): array
    {
        [$first, $second] = $this->extractNames($input);
        $score = $this->deterministicScore($first, $second, 'friendship', 50, 99);

        $tier = match (true) {
            $score >= 88 => [
                'label' => 'Soulmate Friends',
                'analysis' => 'Effortless loyalty and deep understanding! You naturally lift each other up and create memories that last a lifetime.',
            ],
            $score >= 75 => [
                'label' => 'Strong Bond',
                'analysis' => 'Warm trust, great humor, and steady mutual support. Your friendship grows even stronger through shared goals.',
            ],
            $score >= 60 => [
                'label' => 'Mild Bond',
                'analysis' => 'Slightly above average. You can get along well, especially when you share common interests and stay open with each other.',
            ],
            default => [
                'label' => 'Growing Bond',
                'analysis' => 'Contrasting styles can spark fresh perspectives. A little patience and regular check-ins help this connection blossom.',
            ],
        };

        return [
            'success' => true,
            'calculator' => 'friendship',
            'input' => ['first_name' => $first, 'second_name' => $second],
            'score' => $score,
            'label' => $tier['label'],
            'friendship_report' => [
                'first_name' => $first,
                'second_name' => $second,
                'score' => $score,
                'tier' => $tier['label'],
                'analysis' => $tier['analysis'],
            ],
            'disclaimer' => 'For entertainment purposes only.',
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateNameCompatibility(array $input): array
    {
        [$first, $second] = $this->extractNames($input);
        $nameService = new NameNumerologyService();
        $firstData = $nameService->analyze($first, 'chaldean');
        $secondData = $nameService->analyze($second, 'chaldean');

        $diff = abs((int) $firstData['single_digit'] - (int) $secondData['single_digit']);
        $score = max(40, min(98, 96 - ($diff * 6)));

        return [
            'success' => true,
            'calculator' => 'name-compatibility',
            'input' => ['first_name' => $first, 'second_name' => $second],
            'first_number' => $firstData['core_number'],
            'second_number' => $secondData['core_number'],
            'score' => $score,
            'label' => $score >= 84 ? 'Highly Harmonious' : ($score >= 68 ? 'Balanced Match' : 'Complementary Differences'),
            'disclaimer' => 'For entertainment and cultural reflection purposes only.',
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: string, 1: string}
     */
    private function extractNames(array $input): array
    {
        $first = trim((string) ($input['first_name'] ?? $input['name1'] ?? ''));
        $second = trim((string) ($input['second_name'] ?? $input['name2'] ?? ''));

        return [$first, $second];
    }

    private function normalizeLetters(string $value): string
    {
        return preg_replace('/[^a-z]/', '', strtolower($value)) ?? '';
    }

    private function deterministicScore(string $first, string $second, string $salt, int $min, int $max): int
    {
        $names = [$this->normalizeLetters($first), $this->normalizeLetters($second)];
        sort($names);
        $hash = abs((int) sprintf('%u', crc32($salt . '|' . implode('|', $names))));
        $range = max(1, $max - $min + 1);

        return $min + ($hash % $range);
    }
}
