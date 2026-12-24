<?php

declare(strict_types=1);

namespace App\Services\Calculators\Contracts;

interface CalculatorInterface
{
    public function getKey(): string;

    /**
     * @return array<string, mixed>
     */
    public function getValidationRules(): array;

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculate(array $input): array;
}
