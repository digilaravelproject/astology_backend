<?php

declare(strict_types=1);

namespace App\Services\AstrologyEngine\Drivers;

use App\Services\AstrologyEngine\Contracts\AstrologyEngineInterface;
use DateTimeImmutable;
use DateTimeZone;
use Throwable;

final class NullMockEngine implements AstrologyEngineInterface
{
    public function getDriverName(): string
    {
        return 'mock';
    }

    public function getPanchang(
        float $lat,
        float $lng,
        string $timezone,
        string $date,
        string $locale = 'en'
    ): array {
        $tz = $this->resolveTimezone($timezone);
        $now = $this->resolveDate($date, $tz);
        $seed = $this->seed("{$date}|{$lat}|{$lng}|panchang");

        $tithis = ['Pratipada', 'Dwitiya', 'Tritiya', 'Chaturthi', 'Panchami', 'Shashthi', 'Saptami', 'Ashtami', 'Navami', 'Dashami', 'Ekadashi', 'Dwadashi', 'Trayodashi', 'Chaturdashi', 'Purnima'];
        $nakshatras = ['Ashwini', 'Bharani', 'Krittika', 'Rohini', 'Mrigashira', 'Ardra', 'Punarvasu', 'Pushya', 'Ashlesha', 'Magha', 'Purva Phalguni', 'Uttara Phalguni', 'Hasta', 'Chitra', 'Swati'];
        $yogas = ['Vishkambha', 'Priti', 'Ayushman', 'Saubhagya', 'Shobhana', 'Atiganda', 'Sukarma', 'Dhriti', 'Shula', 'Ganda', 'Vriddhi', 'Dhruva'];
        $karanas = ['Bava', 'Balava', 'Kaulava', 'Taitila', 'Gara', 'Vanija', 'Vishti'];
        $pakshas = ['Shukla Paksha', 'Krishna Paksha'];

        return [
            'success' => true,
            'is_mock' => true,
            'source' => 'mock',
            'locale' => $locale,
            'date' => $now->format('Y-m-d'),
            'timezone' => $tz->getName(),
            'coordinates' => [
                'latitude' => $lat,
                'longitude' => $lng,
            ],
            'data' => [
                'weekday' => $now->format('l'),
                'sunrise' => $now->setTime(6, 10 + ($seed % 25))->format('H:i'),
                'sunset' => $now->setTime(18, 10 + ($seed % 30))->format('H:i'),
                'moonrise' => $now->setTime(19, ($seed % 50))->format('H:i'),
                'moonset' => $now->setTime(7, ($seed % 45))->format('H:i'),
                'paksha' => $pakshas[$seed % count($pakshas)],
                'tithi' => [
                    'name' => $tithis[$seed % count($tithis)],
                    'ends_at' => $now->setTime(15 + ($seed % 7), ($seed % 60))->format('Y-m-d H:i'),
                ],
                'nakshatra' => [
                    'name' => $nakshatras[($seed >> 2) % count($nakshatras)],
                    'ends_at' => $now->setTime(14 + ($seed % 8), (($seed + 15) % 60))->format('Y-m-d H:i'),
                ],
                'yoga' => [
                    'name' => $yogas[($seed >> 3) % count($yogas)],
                ],
                'karana' => [
                    'name' => $karanas[($seed >> 4) % count($karanas)],
                ],
                'abhijit_muhurat' => [
                    'start' => '11:52',
                    'end' => '12:41',
                ],
                'rahu_kaal' => [
                    'start' => '09:00',
                    'end' => '10:30',
                ],
                'gulika_kaal' => [
                    'start' => '06:00',
                    'end' => '07:30',
                ],
                'yamaganda_kaal' => [
                    'start' => '13:30',
                    'end' => '15:00',
                ],
            ],
            'disclaimer' => 'Sample mock Panchang data shown until a live astrology provider is configured.',
        ];
    }

    public function getKundli(array $birthData, string $locale = 'en'): array
    {
        $timezone = (string) ($birthData['timezone'] ?? 'Asia/Kolkata');
        $date = (string) ($birthData['date'] ?? ($birthData['birth_date'] ?? date('Y-m-d')));
        $tz = $this->resolveTimezone($timezone);
        $now = $this->resolveDate($date, $tz);
        $seed = $this->seed("{$date}|" . ($birthData['name'] ?? '') . '|' . ($birthData['time'] ?? '') . '|kundli');

        $signs = ['Aries', 'Taurus', 'Gemini', 'Cancer', 'Leo', 'Virgo', 'Libra', 'Scorpio', 'Sagittarius', 'Capricorn', 'Aquarius', 'Pisces'];
        $nakshatras = ['Ashwini', 'Bharani', 'Krittika', 'Rohini', 'Mrigashira', 'Ardra', 'Punarvasu', 'Pushya', 'Magha', 'Hasta', 'Swati', 'Anuradha'];
        $planets = ['Sun', 'Moon', 'Mars', 'Mercury', 'Jupiter', 'Venus', 'Saturn', 'Rahu', 'Ketu'];

        $positions = [];
        foreach ($planets as $index => $planet) {
            $signIndex = ($seed + $index * 2) % 12;
            $positions[] = [
                'planet' => $planet,
                'sign' => $signs[$signIndex],
                'house' => (($signIndex + $index) % 12) + 1,
                'degree' => round((($seed + $index * 17) % 29) + (($seed % 100) / 100), 2),
                'retrograde' => in_array($planet, ['Rahu', 'Ketu'], true) || (($seed + $index) % 5 === 0),
            ];
        }

        return [
            'success' => true,
            'is_mock' => true,
            'source' => 'mock',
            'locale' => $locale,
            'date' => $now->format('Y-m-d'),
            'timezone' => $tz->getName(),
            'data' => [
                'name' => (string) ($birthData['name'] ?? 'Guest'),
                'ascendant' => $signs[$seed % 12],
                'moon_sign' => $signs[($seed + 3) % 12],
                'sun_sign' => $signs[($seed + 6) % 12],
                'nakshatra' => $nakshatras[$seed % count($nakshatras)],
                'mangal_dosha' => ($seed % 3 === 0),
                'planets' => $positions,
            ],
            'disclaimer' => 'Sample mock Kundli data shown until a live astrology provider is configured.',
        ];
    }

    public function getKundliMatching(
        array $maleData,
        array $femaleData,
        string $locale = 'en'
    ): array {
        $timezone = (string) ($maleData['timezone'] ?? $femaleData['timezone'] ?? 'Asia/Kolkata');
        $maleDate = (string) ($maleData['date'] ?? ($maleData['birth_date'] ?? ''));
        $femaleDate = (string) ($femaleData['date'] ?? ($femaleData['birth_date'] ?? ''));
        $date = $maleDate !== '' ? $maleDate : date('Y-m-d');
        $tz = $this->resolveTimezone($timezone);
        $now = $this->resolveDate($date, $tz);
        $seed = $this->seed(
            "{$maleDate}|{$femaleDate}|" . ($maleData['name'] ?? '') . '|' . ($femaleData['name'] ?? '') . '|matching'
        );

        $score = 18 + ($seed % 16);

        return [
            'success' => true,
            'is_mock' => true,
            'source' => 'mock',
            'locale' => $locale,
            'date' => $now->format('Y-m-d'),
            'timezone' => $tz->getName(),
            'data' => [
                'total_points' => $score,
                'max_points' => 36,
                'verdict' => $score >= 25 ? 'Highly Compatible' : ($score >= 18 ? 'Moderately Compatible' : 'Needs Careful Consideration'),
                'kootas' => [
                    ['name' => 'Varna', 'obtained' => 1, 'max' => 1],
                    ['name' => 'Vashya', 'obtained' => 1 + ($seed % 2), 'max' => 2],
                    ['name' => 'Tara', 'obtained' => 1 + ($seed % 3), 'max' => 3],
                    ['name' => 'Yoni', 'obtained' => 2 + ($seed % 3), 'max' => 4],
                    ['name' => 'Graha Maitri', 'obtained' => 3 + ($seed % 3), 'max' => 5],
                    ['name' => 'Gana', 'obtained' => 4 + ($seed % 3), 'max' => 6],
                    ['name' => 'Bhakoot', 'obtained' => ($seed % 2 === 0) ? 7 : 0, 'max' => 7],
                    ['name' => 'Nadi', 'obtained' => ($seed % 3 === 0) ? 0 : 8, 'max' => 8],
                ],
            ],
            'disclaimer' => 'Sample mock Kundli Matching data shown until a live astrology provider is configured.',
        ];
    }

    public function getDailyHoroscope(
        string $sign,
        string $date,
        string $locale = 'en'
    ): array {
        $normalizedSign = ucfirst(strtolower(trim($sign)));
        $tz = $this->resolveTimezone('Asia/Kolkata');
        $now = $this->resolveDate($date, $tz);
        $seed = $this->seed("{$normalizedSign}|{$date}|horoscope");
        $colors = ['Gold', 'Royal Blue', 'Emerald Green', 'Crimson', 'Silver', 'Saffron', 'Teal', 'Lavender'];

        return [
            'success' => true,
            'is_mock' => true,
            'source' => 'mock',
            'locale' => $locale,
            'date' => $now->format('Y-m-d'),
            'timezone' => $tz->getName(),
            'data' => [
                'sign' => $normalizedSign,
                'overview' => "A steady, reflective day favors focused planning and calm communication for {$normalizedSign}.",
                'love' => 'Patience and honest listening deepen understanding with someone close.',
                'career' => 'Prioritize one meaningful deliverable before starting new commitments.',
                'health' => 'Hydration, light stretching, and timely rest keep energy balanced.',
                'finance' => 'Avoid impulsive purchases; review recurring expenses calmly.',
                'lucky_number' => ($seed % 9) + 1,
                'lucky_color' => $colors[$seed % count($colors)],
                'mood' => ['Focused', 'Optimistic', 'Balanced', 'Creative'][$seed % 4],
            ],
            'disclaimer' => 'Sample mock horoscope data shown until a live astrology provider is configured.',
        ];
    }

    public function getPlanetaryTransits(string $date, string $locale = 'en'): array
    {
        $tz = $this->resolveTimezone('Asia/Kolkata');
        $now = $this->resolveDate($date, $tz);
        $seed = $this->seed("{$date}|transits");
        $signs = ['Aries', 'Taurus', 'Gemini', 'Cancer', 'Leo', 'Virgo', 'Libra', 'Scorpio', 'Sagittarius', 'Capricorn', 'Aquarius', 'Pisces'];
        $planets = ['Sun', 'Moon', 'Mars', 'Mercury', 'Jupiter', 'Venus', 'Saturn', 'Rahu', 'Ketu'];

        $transits = [];
        foreach ($planets as $index => $planet) {
            $transits[] = [
                'planet' => $planet,
                'sign' => $signs[($seed + $index) % 12],
                'degree' => round((($seed + $index * 11) % 29) + 0.45, 2),
                'status' => in_array($planet, ['Rahu', 'Ketu'], true) ? 'retrograde' : 'direct',
            ];
        }

        return [
            'success' => true,
            'is_mock' => true,
            'source' => 'mock',
            'locale' => $locale,
            'date' => $now->format('Y-m-d'),
            'timezone' => $tz->getName(),
            'data' => [
                'transits' => $transits,
            ],
            'disclaimer' => 'Sample mock planetary transit data shown until a live astrology provider is configured.',
        ];
    }

    private function resolveTimezone(string $timezone): DateTimeZone
    {
        try {
            return new DateTimeZone($timezone !== '' ? $timezone : 'Asia/Kolkata');
        } catch (Throwable) {
            return new DateTimeZone('UTC');
        }
    }

    private function resolveDate(string $date, DateTimeZone $timezone): DateTimeImmutable
    {
        try {
            return $date !== '' ? new DateTimeImmutable($date, $timezone) : new DateTimeImmutable('now', $timezone);
        } catch (Throwable) {
            return new DateTimeImmutable('now', $timezone);
        }
    }

    private function seed(string $value): int
    {
        return abs((int) sprintf('%u', crc32($value)));
    }
}
