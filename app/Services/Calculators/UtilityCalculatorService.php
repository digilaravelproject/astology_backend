<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use App\Services\Calculators\Contracts\CalculatorInterface;
use DateTimeImmutable;
use InvalidArgumentException;
use Throwable;

final class UtilityCalculatorService implements CalculatorInterface
{
    /** @var array<int, array{sign: string, element: string, start: array{0: int, 1: int}, end: array{0: int, 1: int}, symbol: string, ruler: string}> */
    private const ZODIAC_SIGNS = [
        ['sign' => 'Capricorn', 'element' => 'Earth', 'start' => [12, 22], 'end' => [1, 19], 'symbol' => 'Sea-Goat', 'ruler' => 'Saturn'],
        ['sign' => 'Aquarius', 'element' => 'Air', 'start' => [1, 20], 'end' => [2, 18], 'symbol' => 'Water Bearer', 'ruler' => 'Uranus / Saturn'],
        ['sign' => 'Pisces', 'element' => 'Water', 'start' => [2, 19], 'end' => [3, 20], 'symbol' => 'Fish', 'ruler' => 'Neptune / Jupiter'],
        ['sign' => 'Aries', 'element' => 'Fire', 'start' => [3, 21], 'end' => [4, 19], 'symbol' => 'Ram', 'ruler' => 'Mars'],
        ['sign' => 'Taurus', 'element' => 'Earth', 'start' => [4, 20], 'end' => [5, 20], 'symbol' => 'Bull', 'ruler' => 'Venus'],
        ['sign' => 'Gemini', 'element' => 'Air', 'start' => [5, 21], 'end' => [6, 20], 'symbol' => 'Twins', 'ruler' => 'Mercury'],
        ['sign' => 'Cancer', 'element' => 'Water', 'start' => [6, 21], 'end' => [7, 22], 'symbol' => 'Crab', 'ruler' => 'Moon'],
        ['sign' => 'Leo', 'element' => 'Fire', 'start' => [7, 23], 'end' => [8, 22], 'symbol' => 'Lion', 'ruler' => 'Sun'],
        ['sign' => 'Virgo', 'element' => 'Earth', 'start' => [8, 23], 'end' => [9, 22], 'symbol' => 'Virgin', 'ruler' => 'Mercury'],
        ['sign' => 'Libra', 'element' => 'Air', 'start' => [9, 23], 'end' => [10, 22], 'symbol' => 'Scales', 'ruler' => 'Venus'],
        ['sign' => 'Scorpio', 'element' => 'Water', 'start' => [10, 23], 'end' => [11, 21], 'symbol' => 'Scorpion', 'ruler' => 'Pluto / Mars'],
        ['sign' => 'Sagittarius', 'element' => 'Fire', 'start' => [11, 22], 'end' => [12, 21], 'symbol' => 'Archer', 'ruler' => 'Jupiter'],
    ];

    public function getKey(): string
    {
        return 'age';
    }

    public function getValidationRules(): array
    {
        return [
            'dob' => ['required', 'date'],
            'as_of' => ['nullable', 'date'],
            'day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2101'],
            'as_of_day' => ['nullable', 'integer', 'min:1', 'max:31'],
            'as_of_month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'as_of_year' => ['nullable', 'integer', 'min:1900', 'max:2101'],
        ];
    }

    public function calculate(array $input): array
    {
        return $this->calculateAge($input);
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateAge(array $input): array
    {
        $dobRaw = trim((string) ($input['dob'] ?? ''));
        if ($dobRaw === '' && !empty($input['day']) && !empty($input['month']) && !empty($input['year'])) {
            $dobRaw = sprintf('%04d-%02d-%02d', (int) $input['year'], (int) $input['month'], (int) $input['day']);
        }
        $dob = $this->parseDate($dobRaw, 'dob');

        $asOfRaw = trim((string) ($input['as_of'] ?? ''));
        if ($asOfRaw === '' && !empty($input['as_of_day']) && !empty($input['as_of_month']) && !empty($input['as_of_year'])) {
            $asOfRaw = sprintf('%04d-%02d-%02d', (int) $input['as_of_year'], (int) $input['as_of_month'], (int) $input['as_of_day']);
        }
        $asOf = $asOfRaw !== '' ? $this->parseDate($asOfRaw, 'as_of') : new DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));

        if ($dob > $asOf) {
            throw new InvalidArgumentException('Date of birth cannot be after the reference date.');
        }

        $diff = $dob->diff($asOf);
        $nextBirthday = $this->nextBirthdayDate($dob, $asOf);
        $daysUntilBirthday = (int) $asOf->diff($nextBirthday)->format('%a');

        return [
            'success' => true,
            'calculator' => 'age',
            'input' => [
                'dob' => $dob->format('Y-m-d'),
                'as_of' => $asOf->format('Y-m-d'),
            ],
            'age' => [
                'years' => $diff->y,
                'months' => $diff->m,
                'days' => $diff->d,
                'total_days' => (int) $diff->format('%a'),
            ],
            'age_report' => [
                'years' => $diff->y,
                'months' => $diff->m,
                'days' => $diff->d,
                'total_days' => (int) $diff->format('%a'),
                'dob_label' => $dob->format('d M Y'),
                'as_of_label' => $asOf->format('d M Y'),
                'next_birthday_date' => $nextBirthday->format('d M Y'),
                'next_birthday_weekday' => $nextBirthday->format('l'),
                'days_remaining' => $daysUntilBirthday,
            ],
            'next_birthday' => [
                'date' => $nextBirthday->format('Y-m-d'),
                'weekday' => $nextBirthday->format('l'),
                'days_remaining' => $daysUntilBirthday,
            ],
            'disclaimer' => 'Calculated using standard Gregorian calendar dates (IST).',
        ];
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function calculateSunSign(array $input): array
    {
        $dob = $this->parseDate((string) ($input['dob'] ?? ''), 'dob');
        $month = (int) $dob->format('n');
        $day = (int) $dob->format('j');

        $matched = $this->resolveSunSign($month, $day);
        $extra = match ($matched['sign']) {
            'Aries'       => ['range' => 'Mar 21 – Apr 19', 'color' => 'Red', 'day' => 'Tuesday', 'traits' => 'Bold, pioneering, energetic, and confident natural initiator.'],
            'Taurus'      => ['range' => 'Apr 20 – May 20', 'color' => 'Green / Pink', 'day' => 'Friday', 'traits' => 'Reliable, patient, grounded, and appreciative of beauty and comfort.'],
            'Gemini'      => ['range' => 'May 21 – Jun 20', 'color' => 'Yellow', 'day' => 'Wednesday', 'traits' => 'Curious, witty, adaptable, and expressive communicator.'],
            'Cancer'      => ['range' => 'Jun 21 – Jul 22', 'color' => 'White / Silver', 'day' => 'Monday', 'traits' => 'Intuitive, caring, protective, and deeply attuned to home and emotion.'],
            'Leo'         => ['range' => 'Jul 23 – Aug 22', 'color' => 'Gold / Orange', 'day' => 'Sunday', 'traits' => 'Warm-hearted, creative, courageous, and charismatic leader.'],
            'Virgo'       => ['range' => 'Aug 23 – Sep 22', 'color' => 'Olive / Cream', 'day' => 'Wednesday', 'traits' => 'Analytical, practical, thoughtful, and detail-oriented problem solver.'],
            'Libra'       => ['range' => 'Sep 23 – Oct 22', 'color' => 'Pastel Blue / Pink', 'day' => 'Friday', 'traits' => 'Diplomatic, fair-minded, artistic, and harmony-seeking partner.'],
            'Scorpio'     => ['range' => 'Oct 23 – Nov 21', 'color' => 'Maroon / Black', 'day' => 'Tuesday', 'traits' => 'Passionate, resilient, focused, and deeply perceptive strategist.'],
            'Sagittarius' => ['range' => 'Nov 22 – Dec 21', 'color' => 'Yellow / Purple', 'day' => 'Thursday', 'traits' => 'Optimistic, philosophical, adventurous, and truth-seeking explorer.'],
            'Capricorn'   => ['range' => 'Dec 22 – Jan 19', 'color' => 'Navy / Charcoal', 'day' => 'Saturday', 'traits' => 'Disciplined, ambitious, patient, and dependable long-term builder.'],
            'Aquarius'    => ['range' => 'Jan 20 – Feb 18', 'color' => 'Electric Blue', 'day' => 'Saturday', 'traits' => 'Innovative, independent, visionary, and humanitarian thinker.'],
            default       => ['range' => 'Feb 19 – Mar 20', 'color' => 'Sea Green / Violet', 'day' => 'Thursday', 'traits' => 'Compassionate, imaginative, intuitive, and spiritually sensitive soul.'],
        };

        // Also compute Vedic (Sidereal / Lahiri) Sun Sign via VedicEphemerisHelper
        $signs = ['Aries', 'Taurus', 'Gemini', 'Cancer', 'Leo', 'Virgo', 'Libra', 'Scorpio', 'Sagittarius', 'Capricorn', 'Aquarius', 'Pisces'];
        $utc = VedicEphemerisHelper::toUtc(\Carbon\CarbonImmutable::instance($dob), null, 'Asia/Kolkata');
        $jd = VedicEphemerisHelper::julianDay($utc);
        $sunSidLon = VedicEphemerisHelper::siderealLongitudes($jd)['Sun'];
        $vedicSign = $signs[((int) floor($sunSidLon / 30.0)) % 12];

        return [
            'success' => true,
            'calculator' => 'sun-sign',
            'sun_sign' => $matched['sign'],
            'vedic_sun_sign' => $vedicSign,
            'date_range' => $extra['range'],
            'element' => $matched['element'],
            'symbol' => $matched['symbol'],
            'ruling_planet' => $matched['ruler'],
            'lucky_color' => $extra['color'],
            'lucky_day' => $extra['day'],
            'traits' => $extra['traits'],
            'zodiac_system' => 'Western (Tropical) & Vedic (Sidereal)',
            'disclaimer' => 'Shows both Western tropical Sun Sign and Vedic sidereal (Lahiri) Surya Rashi.',
        ];
    }

    /**
     * @return array{sign: string, element: string, start: array{0: int, 1: int}, end: array{0: int, 1: int}, symbol: string, ruler: string}
     */
    private function resolveSunSign(int $month, int $day): array
    {
        foreach (self::ZODIAC_SIGNS as $entry) {
            [$startMonth, $startDay] = $entry['start'];
            [$endMonth, $endDay] = $entry['end'];

            if ($startMonth > $endMonth) {
                if (($month === $startMonth && $day >= $startDay) || ($month === $endMonth && $day <= $endDay)) {
                    return $entry;
                }
            } elseif (($month === $startMonth && $day >= $startDay) || ($month === $endMonth && $day <= $endDay)) {
                return $entry;
            }
        }

        return self::ZODIAC_SIGNS[0];
    }

    private function nextBirthdayDate(DateTimeImmutable $dob, DateTimeImmutable $asOf): DateTimeImmutable
    {
        $year = (int) $asOf->format('Y');
        $month = (int) $dob->format('n');
        $day = (int) $dob->format('j');

        $candidate = $this->safeDate($year, $month, $day);
        if ($candidate < $asOf) {
            $candidate = $this->safeDate($year + 1, $month, $day);
        }

        return $candidate;
    }

    private function safeDate(int $year, int $month, int $day): DateTimeImmutable
    {
        if ($month === 2 && $day === 29 && ! checkdate(2, 29, $year)) {
            $day = 28;
        }

        return new DateTimeImmutable(sprintf('%04d-%02d-%02d', $year, $month, $day));
    }

    private function parseDate(string $value, string $field): DateTimeImmutable
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            throw new InvalidArgumentException("A valid {$field} date is required.");
        }

        try {
            return (new DateTimeImmutable($trimmed, new \DateTimeZone('Asia/Kolkata')))->setTime(0, 0, 0);
        } catch (Throwable $e) {
            throw new InvalidArgumentException("Invalid {$field} date format.", 0, $e);
        }
    }
}
