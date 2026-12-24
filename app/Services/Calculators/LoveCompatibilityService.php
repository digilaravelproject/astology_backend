<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use App\Services\Calculators\Contracts\CalculatorInterface;

final class LoveCompatibilityService implements CalculatorInterface
{
    /** @var array<string, array{label: string, description: string}> */
    private const FLAMES_MAP = [
        'F' => ['label' => 'Friends', 'description' => 'A warm bond built on companionship, trust, and shared laughs.'],
        'L' => ['label' => 'Lovers', 'description' => 'Strong romantic chemistry and mutual affection.'],
        'A' => ['label' => 'Affectionate', 'description' => 'Tender care, admiration, and gentle emotional warmth.'],
        'M' => ['label' => 'Marriage', 'description' => 'Deep long-term commitment and partnership potential.'],
        'E' => ['label' => 'Enemies', 'description' => 'Playful rivalry or differing perspectives that spark debate.'],
        'S' => ['label' => 'Siblings', 'description' => 'Protective, loyal, family-like closeness.'],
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

        return [
            'success' => true,
            'calculator' => 'love',
            'input' => ['first_name' => $first, 'second_name' => $second],
            'score' => $score,
            'label' => $score >= 85 ? 'Extraordinary Spark' : ($score >= 70 ? 'Strong Connection' : ($score >= 55 ? 'Growing Harmony' : 'Playful Potential')),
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

        return [
            'success' => true,
            'calculator' => 'friendship',
            'input' => ['first_name' => $first, 'second_name' => $second],
            'score' => $score,
            'label' => $score >= 85 ? 'Best Friends Energy' : ($score >= 70 ? 'Solid Friendship' : 'Easygoing Companions'),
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
