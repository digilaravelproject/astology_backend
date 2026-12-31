<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use Illuminate\Support\Collection;

/**
 * Shared input normalization, date conversion, and public-display helpers
 * used across calculator controllers and services.
 */
final class CalculatorInputHelper
{
    /** @var list<string> */
    private const TEST_ASTROLOGER_KEYWORDS = [
        'test',
        'real me',
        'realme',
        'poco',
        'redmi',
        'samsung',
        'google pixel',
        'motorola',
        's-tab',
        'dummy',
        'qa ',
    ];

    /**
     * Normalize split day/month/year (and as_of_*) fields into ISO Y-m-d strings
     * when valid calendar dates are supplied.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public static function normalizeDateFields(array $params): array
    {
        if (empty($params['dob']) && !empty($params['day']) && !empty($params['month']) && !empty($params['year'])) {
            $d = (int) $params['day'];
            $m = (int) $params['month'];
            $y = (int) $params['year'];
            if (checkdate($m, $d, $y)) {
                $params['dob'] = sprintf('%04d-%02d-%02d', $y, $m, $d);
            }
        }

        if (empty($params['as_of']) && !empty($params['as_of_day']) && !empty($params['as_of_month']) && !empty($params['as_of_year'])) {
            $ad = (int) $params['as_of_day'];
            $am = (int) $params['as_of_month'];
            $ay = (int) $params['as_of_year'];
            if (checkdate($am, $ad, $ay)) {
                $params['as_of'] = sprintf('%04d-%02d-%02d', $ay, $am, $ad);
            }
        }

        return $params;
    }

    /**
     * Trim string values and strip empty entries from calculator form inputs.
     *
     * @param array<string, mixed> $raw
     * @return array<string, mixed>
     */
    public static function cleanParams(array $raw): array
    {
        return collect($raw)
            ->map(fn ($value) => is_string($value) ? trim($value) : $value)
            ->filter(fn ($value) => $value !== null && $value !== '' && $value !== [])
            ->all();
    }

    /**
     * Exclude obvious QA/test astrologer accounts from public sidebar/report listings,
     * falling back to the original list only if every record matches a test pattern.
     */
    public static function filterPublicAstrologers(Collection $candidates, int $limit = 5): Collection
    {
        $filtered = $candidates->filter(function ($a) {
            $name = strtolower((string) ($a->display_name ?? $a->user?->name ?? ''));
            foreach (self::TEST_ASTROLOGER_KEYWORDS as $kw) {
                if (str_contains($name, $kw)) {
                    return false;
                }
            }

            return true;
        })->values();

        return ($filtered->isNotEmpty() ? $filtered : $candidates)->take($limit);
    }
}
