<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use Carbon\CarbonImmutable;

/**
 * Pure-PHP Vedic Panchang calculator built on VedicEphemerisHelper (Jean Meeus).
 * Computes Sunrise, Sunset, Moonrise, Moonset, Tithi, Nakshatra, Yoga, Karana,
 * Vaar, Paksha, Abhijit Muhurat, Rahu Kaal, Gulika Kaal, Yamaganda Kaal,
 * Day/Night Choghadiya, Day/Night Hora, and Gowri Panchangam.
 */
final class LocalPanchangCalculator
{
    private const TITHIS = [
        'Pratipada', 'Dwitiya', 'Tritiya', 'Chaturthi', 'Panchami',
        'Shashthi', 'Saptami', 'Ashtami', 'Navami', 'Dashami',
        'Ekadashi', 'Dwadashi', 'Trayodashi', 'Chaturdashi', 'Purnima',
        'Pratipada', 'Dwitiya', 'Tritiya', 'Chaturthi', 'Panchami',
        'Shashthi', 'Saptami', 'Ashtami', 'Navami', 'Dashami',
        'Ekadashi', 'Dwadashi', 'Trayodashi', 'Chaturdashi', 'Amavasya',
    ];

    private const NAKSHATRAS = [
        'Ashwini', 'Bharani', 'Krittika', 'Rohini', 'Mrigashira', 'Ardra',
        'Punarvasu', 'Pushya', 'Ashlesha', 'Magha', 'Purva Phalguni', 'Uttara Phalguni',
        'Hasta', 'Chitra', 'Swati', 'Vishakha', 'Anuradha', 'Jyeshtha',
        'Mula', 'Purva Ashadha', 'Uttara Ashadha', 'Shravana', 'Dhanishta',
        'Shatabhisha', 'Purva Bhadrapada', 'Uttara Bhadrapada', 'Revati',
    ];

    private const NAKSHATRA_LORDS = [
        'Ketu', 'Venus', 'Sun', 'Moon', 'Mars', 'Rahu', 'Jupiter', 'Saturn', 'Mercury',
    ];

    private const YOGAS = [
        'Vishkambha', 'Priti', 'Ayushman', 'Saubhagya', 'Shobhana', 'Atiganda',
        'Sukarma', 'Dhriti', 'Shula', 'Ganda', 'Vriddhi', 'Dhruva',
        'Vyaghata', 'Harshana', 'Vajra', 'Siddhi', 'Vyatipata', 'Variyan',
        'Parigha', 'Shiva', 'Siddha', 'Sadhya', 'Shubha', 'Shukla',
        'Brahma', 'Indra', 'Vaidhriti',
    ];

    private const MOVABLE_KARANAS = [
        'Bava', 'Balava', 'Kaulava', 'Taitila', 'Gara', 'Vanija', 'Vishti',
    ];

    private const WEEKDAY_LORDS = [
        0 => 'Sun',     // Sunday
        1 => 'Moon',    // Monday
        2 => 'Mars',    // Tuesday
        3 => 'Mercury', // Wednesday
        4 => 'Jupiter', // Thursday
        5 => 'Venus',   // Friday
        6 => 'Saturn',  // Saturday
    ];

    private const WEEKDAY_DEITIES = [
        0 => 'Surya Dev',
        1 => 'Lord Shiva / Chandra',
        2 => 'Lord Hanuman / Kartikeya',
        3 => 'Lord Ganesha / Vishnu',
        4 => 'Lord Brihaspati / Vishnu',
        5 => 'Goddess Lakshmi / Durga',
        6 => 'Lord Shani / Hanuman',
    ];

    // 1-indexed 8-part slot index (0-based here: 0..7) for each weekday (0=Sun..6=Sat)
    private const RAHU_SLOT = [7, 1, 6, 4, 5, 3, 2];
    private const GULIKA_SLOT = [6, 5, 4, 3, 2, 1, 0];
    private const YAMAGANDA_SLOT = [4, 3, 2, 1, 0, 6, 5];
    private const KAALVELA_SLOT = [3, 2, 1, 0, 6, 5, 4];
    private const KANTAKA_SLOT = [2, 1, 0, 6, 5, 4, 3];

    private const RASHIS = [
        'Aries', 'Taurus', 'Gemini', 'Cancer', 'Leo', 'Virgo',
        'Libra', 'Scorpio', 'Sagittarius', 'Capricorn', 'Aquarius', 'Pisces',
    ];

    private const PLANET_SHORTS = [
        'Sun' => 'Su',
        'Moon' => 'Mo',
        'Mercury' => 'Me',
        'Venus' => 'Ve',
        'Mars' => 'Ma',
        'Jupiter' => 'Ju',
        'Saturn' => 'Sa',
        'Rahu' => 'Ra',
        'Ketu' => 'Ke',
    ];

    private const MAASAS = [
        'Chaitra', 'Vaishakha', 'Jyeshtha', 'Ashadha', 'Shravana', 'Bhadrapada',
        'Ashwina', 'Kartika', 'Margashirsha', 'Pausha', 'Magha', 'Phalguna',
    ];

    private const SAMVATSARAS = [
        'Prabhava', 'Vibhava', 'Shukla', 'Pramoda', 'Prajothpatti', 'Angirasa',
        'Shrimukha', 'Bhava', 'Yuva', 'Dhatri', 'Ishwara', 'Bahudhanya',
        'Pramathi', 'Vikrama', 'Vrisha', 'Chitrabhanu', 'Svabhanu', 'Tarana',
        'Parthiva', 'Vyaya', 'Sarvajit', 'Sarvadhari', 'Virodhi', 'Vikriti',
        'Khara', 'Nandana', 'Vijaya', 'Jaya', 'Manmatha', 'Durmukhi',
        'Hevilambi', 'Vilambi', 'Vikari', 'Sharvari', 'Plava', 'Shubhakrit',
        'Shobhakrit', 'Krodhi', 'Vishwavasu', 'Parabhava', 'Plavanga', 'Kilaka',
        'Saumya', 'Sadharana', 'Virodhikrit', 'Paridhavi', 'Pramadicha', 'Ananda',
        'Rakshasa', 'Nala', 'Pingala', 'Kalayukti', 'Siddharthi', 'Raudra',
        'Durmati', 'Dundubhi', 'Rudhirodgari', 'Raktaksha', 'Krodhana', 'Akshaya',
    ];

    private const DISHA_SHOOL = [
        0 => 'West',
        1 => 'East',
        2 => 'North',
        3 => 'North',
        4 => 'South',
        5 => 'West',
        6 => 'East',
    ];

    private const DO_GHATI_DAY = [
        ['name' => 'Rudra', 'favourable' => false],
        ['name' => 'Ahi', 'favourable' => false],
        ['name' => 'Mitra', 'favourable' => true],
        ['name' => 'Pitri', 'favourable' => false],
        ['name' => 'Vasu', 'favourable' => true],
        ['name' => 'Varaha', 'favourable' => true],
        ['name' => 'Vishvedeva', 'favourable' => true],
        ['name' => 'Abhijit', 'favourable' => true],
        ['name' => 'Vidhi', 'favourable' => true],
        ['name' => 'Sutamukhi', 'favourable' => true],
        ['name' => 'Puruhuta', 'favourable' => false],
        ['name' => 'Vahini', 'favourable' => false],
        ['name' => 'Naktanachara', 'favourable' => false],
        ['name' => 'Varuna', 'favourable' => true],
        ['name' => 'Aryama', 'favourable' => true],
    ];

    private const DO_GHATI_NIGHT = [
        ['name' => 'Girisha', 'favourable' => false],
        ['name' => 'Ajapada', 'favourable' => false],
        ['name' => 'Ahirbudhnya', 'favourable' => true],
        ['name' => 'Pushan', 'favourable' => true],
        ['name' => 'Ashwini', 'favourable' => true],
        ['name' => 'Yama', 'favourable' => false],
        ['name' => 'Agni', 'favourable' => false],
        ['name' => 'Vidhatri', 'favourable' => true],
        ['name' => 'Chanda', 'favourable' => true],
        ['name' => 'Aditi', 'favourable' => true],
        ['name' => 'Jiva', 'favourable' => true],
        ['name' => 'Vishnu', 'favourable' => true],
        ['name' => 'Dyumadgadyuti', 'favourable' => false],
        ['name' => 'Brahma', 'favourable' => true],
        ['name' => 'Samudra', 'favourable' => true],
    ];

    private const DAY_PERIODS = ['Pratah', 'Sangava', 'Madhyahna', 'Aparahna', 'Sayahna'];
    private const NIGHT_PERIODS = ['Sayam', 'Pradosha', 'Nishita', 'Ratri', 'Usha'];

    // Chaldean order for Hora
    private const CHALDEAN_ORDER = ['Sun', 'Venus', 'Mercury', 'Moon', 'Saturn', 'Jupiter', 'Mars'];

    private const HORA_GUIDANCE = [
        'Sun' => 'Government work, leadership, authority, vitality',
        'Venus' => 'Arts, romance, luxury purchases, celebrations',
        'Mercury' => 'Business, communication, education, trade',
        'Moon' => 'Travel, emotional matters, nurturing, food',
        'Saturn' => 'Discipline, real estate, long-term planning, service',
        'Jupiter' => 'Marriage, finance, wisdom, auspicious beginnings',
        'Mars' => 'Property, courage, competition, mechanical work',
    ];

    // Day Choghadiya starting index in sequence: Udveg, Char, Labh, Amrit, Kaal, Shubh, Rog
    private const CHOGHADIYA_SEQ = ['Udveg', 'Char', 'Labh', 'Amrit', 'Kaal', 'Shubh', 'Rog'];
    private const DAY_CHOGHADIYA_START = [0, 3, 6, 2, 5, 1, 4]; // Sun..Sat
    private const NIGHT_CHOGHADIYA_START = [5, 1, 4, 0, 3, 6, 2]; // Sun..Sat

    private const CHOGHADIYA_META = [
        'Amrit' => ['nature' => 'Best', 'quality' => 'auspicious', 'ruler' => 'Moon'],
        'Shubh' => ['nature' => 'Good', 'quality' => 'auspicious', 'ruler' => 'Jupiter'],
        'Labh' => ['nature' => 'Gain', 'quality' => 'auspicious', 'ruler' => 'Mercury'],
        'Char' => ['nature' => 'Neutral', 'quality' => 'neutral', 'ruler' => 'Venus'],
        'Rog' => ['nature' => 'Bad', 'quality' => 'inauspicious', 'ruler' => 'Mars'],
        'Kaal' => ['nature' => 'Loss', 'quality' => 'inauspicious', 'ruler' => 'Saturn'],
        'Udveg' => ['nature' => 'Inauspicious', 'quality' => 'inauspicious', 'ruler' => 'Sun'],
    ];

    private const GOWRI_DAY_ORDER = [
        0 => ['Uthi', 'Amirtham', 'Rogam', 'Labam', 'Dhanam', 'Sugam', 'Soram', 'Visham'],
        1 => ['Amirtham', 'Dhanam', 'Uthi', 'Sugam', 'Visham', 'Labam', 'Rogam', 'Soram'],
        2 => ['Rogam', 'Uthi', 'Dhanam', 'Soram', 'Labam', 'Visham', 'Amirtham', 'Sugam'],
        3 => ['Sugam', 'Labam', 'Uthi', 'Visham', 'Amirtham', 'Rogam', 'Dhanam', 'Soram'],
        4 => ['Dhanam', 'Visham', 'Sugam', 'Amirtham', 'Soram', 'Uthi', 'Rogam', 'Labam'],
        5 => ['Labam', 'Rogam', 'Amirtham', 'Dhanam', 'Uthi', 'Soram', 'Sugam', 'Visham'],
        6 => ['Soram', 'Sugam', 'Visham', 'Rogam', 'Dhanam', 'Labam', 'Uthi', 'Amirtham'],
    ];

    private const GOWRI_NATURE = [
        'Amirtham' => 'auspicious',
        'Labam' => 'auspicious',
        'Dhanam' => 'auspicious',
        'Sugam' => 'auspicious',
        'Uthi' => 'neutral',
        'Rogam' => 'inauspicious',
        'Soram' => 'inauspicious',
        'Visham' => 'inauspicious',
    ];

    /**
     * Calculate full Panchang data for coordinates, timezone, and date.
     *
     * @return array<string, mixed>
     */
    public function calculate(
        float $lat,
        float $lng,
        string $timezone,
        string $date,
        string $locale = 'en',
        bool $isFallback = false
    ): array {
        $safeTz = $this->safeTimezone($timezone);
        $localDate = $this->parseDate($date, $safeTz);
        $nextLocalDate = $localDate->addDay();

        // Sunrise & Sunset for requested day and next day's sunrise for night slots
        $sunTimes = $this->computeSunriseSunset($localDate, $lat, $lng, $safeTz);
        $nextSunTimes = $this->computeSunriseSunset($nextLocalDate, $lat, $lng, $safeTz);

        $sunrise = $sunTimes['sunrise'];
        $sunset = $sunTimes['sunset'];
        $nextSunrise = $nextSunTimes['sunrise'];

        // Evaluate planetary positions at Sunrise (traditional Vedic Panchang reference)
        $sunriseUtc = $sunrise->utc();
        $jdSunrise = VedicEphemerisHelper::julianDay($sunriseUtc);
        $sid = VedicEphemerisHelper::siderealLongitudes($jdSunrise);

        $sunLon = $sid['Sun'];
        $moonLon = $sid['Moon'];
        $diff = VedicEphemerisHelper::norm($moonLon - $sunLon);
        $sum = VedicEphemerisHelper::norm($sunLon + $moonLon);

        // Tithi (12° each, 0..29)
        $tithiIdx = (int) floor($diff / 12.0) % 30;
        $tithiName = self::TITHIS[$tithiIdx];
        $paksha = $tithiIdx < 15 ? 'Shukla Paksha' : 'Krishna Paksha';
        $tithiEnd = $this->findEndTime(
            $sunriseUtc,
            ($tithiIdx + 1) * 12.0,
            static fn (float $jd): float => self::moonMinusSun($jd),
            $safeTz,
            30.0
        );

        // Nakshatra (360/27 = 13.3333° each)
        $nakSpan = 360.0 / 27.0;
        $nakIdx = (int) floor($moonLon / $nakSpan) % 27;
        $nakName = self::NAKSHATRAS[$nakIdx];
        $nakLord = self::NAKSHATRA_LORDS[$nakIdx % 9];
        $nakPada = ((int) floor(fmod($moonLon, $nakSpan) / ($nakSpan / 4.0))) + 1;
        $nakEnd = $this->findEndTime(
            $sunriseUtc,
            ($nakIdx + 1) * $nakSpan,
            static fn (float $jd): float => VedicEphemerisHelper::siderealLongitudes($jd)['Moon'],
            $safeTz,
            30.0
        );

        // Yoga (360/27 each from Sun + Moon sidereal)
        $yogaIdx = (int) floor($sum / $nakSpan) % 27;
        $yogaName = self::YOGAS[$yogaIdx];
        $yogaEnd = $this->findEndTime(
            $sunriseUtc,
            ($yogaIdx + 1) * $nakSpan,
            static fn (float $jd): float => VedicEphemerisHelper::norm(
                VedicEphemerisHelper::siderealLongitudes($jd)['Sun']
                + VedicEphemerisHelper::siderealLongitudes($jd)['Moon']
            ),
            $safeTz,
            30.0
        );

        // Karana (6° each, 0..59)
        $karanaIdx = (int) floor($diff / 6.0) % 60;
        $karanaName = $this->karanaName($karanaIdx);
        $nextKaranaName = $this->karanaName(($karanaIdx + 1) % 60);
        $karanaEnd = $this->findEndTime(
            $sunriseUtc,
            ($karanaIdx + 1) * 6.0,
            static fn (float $jd): float => self::moonMinusSun($jd),
            $safeTz,
            18.0
        );

        // Accurate astronomical Moonrise & Moonset (Meeus Ch. 15 & Ch. 47 with lunar latitude & parallax)
        $moonTimes = $this->computeMoonriseMoonset($localDate, $lat, $lng, $safeTz);
        $moonrise = $moonTimes['moonrise'];
        $moonset = $moonTimes['moonset'];

        // Muhurat timings from daylight duration
        $daySeconds = max(3600, $sunset->getTimestamp() - $sunrise->getTimestamp());
        $nightSeconds = max(3600, $nextSunrise->getTimestamp() - $sunset->getTimestamp());
        $partSeconds = $daySeconds / 8.0;
        $weekdayIdx = $localDate->dayOfWeek; // 0=Sun..6=Sat

        $rahuKaal = $this->slotRange($sunrise, $partSeconds, self::RAHU_SLOT[$weekdayIdx]);
        $gulikaKaal = $this->slotRange($sunrise, $partSeconds, self::GULIKA_SLOT[$weekdayIdx]);
        $yamagandaKaal = $this->slotRange($sunrise, $partSeconds, self::YAMAGANDA_SLOT[$weekdayIdx]);
        $kulikaKaal = $gulikaKaal;
        $yamaghanta = $yamagandaKaal;
        $kaalvelaArdhayaam = $this->slotRange($sunrise, $partSeconds, self::KAALVELA_SLOT[$weekdayIdx]);
        $kantakaMrityu = $this->slotRange($sunrise, $partSeconds, self::KANTAKA_SLOT[$weekdayIdx]);

        // Brahma Muhurat (2 night muhurtas before sunrise, ~48-52 min each)
        $nightMuhurtaSec = $nightSeconds / 15.0;
        $brahmaStart = $sunrise->subSeconds((int) round(2 * $nightMuhurtaSec));
        $brahmaEnd = $sunrise->subSeconds((int) round(1 * $nightMuhurtaSec));

        // Abhijit Muhurat (8th of 15 muhurtas centered at solar noon)
        $muhurtaSec = $daySeconds / 15.0;
        $abhijitStart = $sunrise->addSeconds((int) round(7 * $muhurtaSec));
        $abhijitEnd = $sunrise->addSeconds((int) round(8 * $muhurtaSec));

        // Calendar metadata: Samvat, Samvatsara, Ritu, Amanta & Purnimanta Maasa
        $calendarMeta = $this->computeVedicCalendarMeta($localDate, $jdSunrise, $sunLon, $diff, $tithiIdx);

        // Planetary positions (Ascendant + 9 Grahas) & North Indian Lagna Chart houses
        $ascLon = VedicEphemerisHelper::siderealAscendant($jdSunrise, $lat, $lng);
        $planetaryData = $this->buildPlanetaryPositionsAndChart($ascLon, $sid);

        // Moon sign & Sun sign
        $moonSignIdx = (int) floor($moonLon / 30.0) % 12;
        $sunSignIdx = (int) floor($sunLon / 30.0) % 12;
        $moonSignEnd = $this->findEndTime(
            $sunriseUtc,
            ($moonSignIdx + 1) * 30.0,
            static fn (float $jd): float => VedicEphemerisHelper::siderealLongitudes($jd)['Moon'],
            $safeTz,
            30.0
        );
        $moonSignEndDisplay = str_starts_with($moonSignEnd, $localDate->toDateString()) ? $moonSignEnd : null;

        // Tarabalam (favoured nakshatras) & Chandrabalam (favoured signs)
        $tarabalam = $this->buildTarabalam($nakIdx);
        $chandrabalam = $this->buildChandrabalam($moonSignIdx);

        // Do Ghati Muhurta (15 Day + 15 Night)
        $doGhati = $this->buildDoGhatiMuhurta($sunrise, $sunset, $nextSunrise, $weekdayIdx);

        $choghadiya = $this->buildChoghadiya($sunrise, $sunset, $nextSunrise, $weekdayIdx);
        $hora = $this->buildHora($sunrise, $sunset, $nextSunrise, $weekdayIdx);
        $gowri = $this->buildGowri($sunrise, $sunset, $nextSunrise, $weekdayIdx);

        return [
            'success' => true,
            'is_mock' => false,
            'is_fallback' => $isFallback,
            'source' => 'local_ephemeris',
            'locale' => $locale,
            'date' => $localDate->toDateString(),
            'timezone' => $safeTz,
            'coordinates' => [
                'latitude' => $lat,
                'longitude' => $lng,
            ],
            'data' => [
                'weekday' => $localDate->format('l'),
                'vaar' => $localDate->format('l'),
                'vaar_lord' => self::WEEKDAY_LORDS[$weekdayIdx],
                'vaar_deity' => self::WEEKDAY_DEITIES[$weekdayIdx],
                'sunrise' => $sunrise->format('H:i'),
                'sunset' => $sunset->format('H:i'),
                'next_sunrise' => $nextSunrise->format('H:i'),
                'moonrise' => $moonrise ?? 'No Moonrise',
                'moonset' => $moonset ?? 'No Moonset',
                'paksha' => $paksha,
                'shaka_samvat' => $calendarMeta['shaka_samvat'],
                'vikram_samvat' => $calendarMeta['vikram_samvat'],
                'samvatsara' => $calendarMeta['samvatsara'],
                'ritu' => $calendarMeta['ritu'],
                'maasa_amanta' => $calendarMeta['maasa_amanta'],
                'maasa_purnimanta' => $calendarMeta['maasa_purnimanta'],
                'disha_shool' => self::DISHA_SHOOL[$weekdayIdx] ?? 'East',
                'moon_sign' => [
                    'name' => self::RASHIS[$moonSignIdx],
                    'rashi_index' => $moonSignIdx,
                    'ends_at' => $moonSignEndDisplay,
                ],
                'sun_sign' => [
                    'name' => self::RASHIS[$sunSignIdx],
                    'rashi_index' => $sunSignIdx,
                ],
                'tithi' => [
                    'name' => $tithiName,
                    'number' => ($tithiIdx % 15) + 1,
                    'paksha' => $paksha,
                    'ends_at' => $tithiEnd,
                ],
                'nakshatra' => [
                    'name' => $nakName,
                    'lord' => $nakLord,
                    'pada' => $nakPada,
                    'ends_at' => $nakEnd,
                ],
                'yoga' => [
                    'name' => $yogaName,
                    'ends_at' => $yogaEnd,
                ],
                'karana' => [
                    'name' => $karanaName,
                    'next' => $nextKaranaName,
                    'ends_at' => $karanaEnd,
                ],
                'abhijit_muhurat' => [
                    'start' => $abhijitStart->format('H:i'),
                    'end' => $abhijitEnd->format('H:i'),
                ],
                'brahma_muhurat' => [
                    'start' => $brahmaStart->format('H:i'),
                    'end' => $brahmaEnd->format('H:i'),
                ],
                'rahu_kaal' => $rahuKaal,
                'gulika_kaal' => $gulikaKaal,
                'yamaganda_kaal' => $yamagandaKaal,
                'kulika_kaal' => $kulikaKaal,
                'yamaghanta' => $yamaghanta,
                'kaalvela_ardhayaam' => $kaalvelaArdhayaam,
                'kantaka_mrityu' => $kantakaMrityu,
                'planetary_positions' => $planetaryData['positions'],
                'lagna_chart_houses' => $planetaryData['houses'],
                'tarabalam' => $tarabalam,
                'chandrabalam' => $chandrabalam,
                'do_ghati_muhurta' => $doGhati,
                'choghadiya' => $choghadiya,
                'hora' => $hora,
                'gowri_panchangam' => $gowri,
            ],
            'disclaimer' => $isFallback
                ? 'Calculated using Surya Path Astronomical Ephemeris (live API temporarily unavailable).'
                : 'Calculated using Surya Path Astronomical Ephemeris (Lahiri Ayanamsha).',
        ];
    }

    /**
     * Compute Shaka/Vikram Samvat, Samvatsara, Ritu, Amanta & Purnimanta Maasa.
     *
     * @return array{shaka_samvat: int, vikram_samvat: int, samvatsara: string, ritu: string, maasa_amanta: string, maasa_purnimanta: string}
     */
    private function computeVedicCalendarMeta(
        CarbonImmutable $localDate,
        float $jdSunrise,
        float $sunLon,
        float $moonMinusSunDiff,
        int $tithiIdx
    ): array {
        $year = $localDate->year;
        $sunSign = (int) floor($sunLon / 30.0) % 12;

        // Approximate Julian day of preceding Amavasya (New Moon)
        $daysSinceAmavasya = $moonMinusSunDiff / 12.190749;
        $jdPrevAmavasya = $jdSunrise - $daysSinceAmavasya;
        $sunAtPrevAmavasya = VedicEphemerisHelper::siderealLongitudes($jdPrevAmavasya)['Sun'];
        $amavasyaSign = (int) floor($sunAtPrevAmavasya / 30.0) % 12;

        // Amanta lunar month index: Pisces(11) -> Chaitra(0), Aries(0) -> Vaishakha(1), ..., Scorpio(7) -> Margashirsha(8)
        $amantaIdx = ($amavasyaSign + 1) % 12;
        // Purnimanta month is 1 month ahead during Krishna Paksha (tithiIdx >= 15)
        $purnimantaIdx = $tithiIdx >= 15 ? ($amantaIdx + 1) % 12 : $amantaIdx;

        // Ritu (6 Vedic seasons, 2 solar signs each)
        $ritu = match ($sunSign) {
            11, 0 => 'Vasanta',
            1, 2 => 'Grishma',
            3, 4 => 'Varsha',
            5, 6 => 'Sharad',
            7, 8 => 'Hemant',
            default => 'Shishira',
        };

        // Shaka & Vikram Samvat transition at Chaitra Shukla Pratipada (approx late March / April)
        $beforeNewYear = $localDate->month <= 3 && $amantaIdx >= 8;
        $shaka = $year - ($beforeNewYear ? 79 : 78);
        $vikram = $year + ($beforeNewYear ? 56 : 57);

        // 60-year Jovian cycle (1-indexed: Shaka 1948 -> 39 Vishwavasu)
        $samvatsaraIdx = (($shaka + 11) % 60);
        if ($samvatsaraIdx < 0) {
            $samvatsaraIdx += 60;
        }
        $samvatsara = self::SAMVATSARAS[$samvatsaraIdx > 0 ? $samvatsaraIdx - 1 : 59];

        return [
            'shaka_samvat' => $shaka,
            'vikram_samvat' => $vikram,
            'samvatsara' => $samvatsara,
            'ritu' => $ritu,
            'maasa_amanta' => self::MAASAS[$amantaIdx],
            'maasa_purnimanta' => self::MAASAS[$purnimantaIdx],
        ];
    }

    /**
     * Format a sidereal longitude (0..360) into sign-relative DMS string like 17°10'26".
     */
    private function formatDms(float $lon): string
    {
        $inSign = fmod(VedicEphemerisHelper::norm($lon), 30.0);
        $deg = (int) floor($inSign);
        $minFloat = ($inSign - $deg) * 60.0;
        $min = (int) floor($minFloat);
        $sec = (int) round(($minFloat - $min) * 60.0);
        if ($sec >= 60) {
            $sec -= 60;
            $min++;
        }
        if ($min >= 60) {
            $min -= 60;
            $deg++;
        }

        return sprintf("%02d°%02d'%02d\"", $deg, $min, $sec);
    }

    /**
     * Build Planetary Positions table (Ascendant + 9 Grahas) and 12 whole-sign houses for Lagna SVG.
     *
     * @param  array<string, float>  $sidLongitudes
     * @return array{positions: array<int, array<string, mixed>>, houses: array<int, array<string, mixed>>}
     */
    private function buildPlanetaryPositionsAndChart(float $ascLon, array $sidLongitudes): array
    {
        $nakSpan = 360.0 / 27.0;
        $ascSignIdx = (int) floor(VedicEphemerisHelper::norm($ascLon) / 30.0) % 12;

        $houses = [];
        for ($h = 1; $h <= 12; $h++) {
            $rIdx = ($ascSignIdx + ($h - 1)) % 12;
            $houses[] = [
                'house' => $h,
                'rashi_index' => $rIdx,
                'rashi_num' => $rIdx + 1,
                'rashi' => self::RASHIS[$rIdx],
                'planets' => [],
            ];
        }

        $buildRow = function (string $name, string $short, float $lon) use ($nakSpan, $ascSignIdx): array {
            $normLon = VedicEphemerisHelper::norm($lon);
            $rIdx = (int) floor($normLon / 30.0) % 12;
            $nIdx = (int) floor($normLon / $nakSpan) % 27;
            $pada = ((int) floor(fmod($normLon, $nakSpan) / ($nakSpan / 4.0))) + 1;
            $house = (($rIdx - $ascSignIdx + 12) % 12) + 1;

            return [
                'name' => $name,
                'short' => $short,
                'rashi' => self::RASHIS[$rIdx],
                'rashi_index' => $rIdx,
                'longitude_deg' => round($normLon, 4),
                'longitude_dms' => $this->formatDms($normLon),
                'nakshatra' => self::NAKSHATRAS[$nIdx],
                'pada' => $pada,
                'house' => $house,
            ];
        };

        $positions = [];
        $positions[] = $buildRow('Ascendant', 'Asc', $ascLon);

        foreach (['Sun', 'Moon', 'Mercury', 'Venus', 'Mars', 'Jupiter', 'Saturn', 'Rahu', 'Ketu'] as $planet) {
            if (! isset($sidLongitudes[$planet])) {
                continue;
            }
            $short = self::PLANET_SHORTS[$planet];
            $row = $buildRow($planet, $short, $sidLongitudes[$planet]);
            $positions[] = $row;
            $houses[$row['house'] - 1]['planets'][] = $short;
        }

        return [
            'positions' => $positions,
            'houses' => $houses,
        ];
    }

    /**
     * Favoured birth nakshatras for today's Moon nakshatra (Tarabalam).
     *
     * @return array<int, string>
     */
    private function buildTarabalam(int $todayNakIdx): array
    {
        $favourable = [];
        // Auspicious Tara offsets from birth nakshatra: 2(Sampat), 4(Kshema), 6(Sadhaka), 8(Mitra), 9(Parama Mitra)
        $goodOffsets = [1, 3, 5, 7, 8];
        for ($birth = 0; $birth < 27; $birth++) {
            $tara = (($todayNakIdx - $birth + 27) % 27) % 9;
            if (in_array($tara, $goodOffsets, true)) {
                $favourable[] = self::NAKSHATRAS[$birth];
            }
        }

        return $favourable;
    }

    /**
     * Favoured Moon signs for today's Moon transit (Chandrabalam: 1, 3, 6, 7, 10, 11).
     *
     * @return array<int, string>
     */
    private function buildChandrabalam(int $todayMoonSignIdx): array
    {
        $favourable = [];
        $goodHouses = [0, 2, 5, 6, 9, 10]; // 1, 3, 6, 7, 10, 11 (0-based)
        for ($birth = 0; $birth < 12; $birth++) {
            $dist = ($todayMoonSignIdx - $birth + 12) % 12;
            if (in_array($dist, $goodHouses, true)) {
                $favourable[] = self::RASHIS[$birth];
            }
        }

        return $favourable;
    }

    /**
     * Build 15 Day & 15 Night Do Ghati Muhurtas.
     *
     * @return array{day: array<int, array<string, mixed>>, night: array<int, array<string, mixed>>}
     */
    private function buildDoGhatiMuhurta(
        CarbonImmutable $sunrise,
        CarbonImmutable $sunset,
        CarbonImmutable $nextSunrise,
        int $weekdayIdx
    ): array {
        $dayPart = max(300.0, ($sunset->getTimestamp() - $sunrise->getTimestamp()) / 15.0);
        $nightPart = max(300.0, ($nextSunrise->getTimestamp() - $sunset->getTimestamp()) / 15.0);

        $day = [];
        foreach (self::DO_GHATI_DAY as $i => $meta) {
            $range = $this->slotRange($sunrise, $dayPart, $i);
            $fav = $meta['favourable'];
            // Abhijit Muhurta is traditionally avoided on Wednesdays
            if ($meta['name'] === 'Abhijit' && $weekdayIdx === 3) {
                $fav = false;
            }
            $day[] = [
                'index' => sprintf('%02d', $i + 1),
                'name' => $meta['name'],
                'period' => self::DAY_PERIODS[min(4, intdiv($i, 3))],
                'favourable' => $fav,
                'start' => $range['start'],
                'end' => $range['end'],
            ];
        }

        $night = [];
        foreach (self::DO_GHATI_NIGHT as $i => $meta) {
            $range = $this->slotRange($sunset, $nightPart, $i);
            $night[] = [
                'index' => sprintf('%02d', $i + 1),
                'name' => $meta['name'],
                'period' => self::NIGHT_PERIODS[min(4, intdiv($i, 3))],
                'favourable' => $meta['favourable'],
                'start' => $range['start'],
                'end' => $range['end'],
            ];
        }

        return ['day' => $day, 'night' => $night];
    }

    /**
     * Build Day & Night Choghadiya arrays for enrichment or standalone use.
     *
     * @return array{day: array<int, array<string, string>>, night: array<int, array<string, string>>}
     */
    public function buildChoghadiyaFromTimes(string $date, string $timezone, string $sunriseStr, string $sunsetStr): array
    {
        $safeTz = $this->safeTimezone($timezone);
        $localDate = $this->parseDate($date, $safeTz);
        $sunrise = $this->parseTimeOnDate($localDate, $sunriseStr, $safeTz, '06:00');
        $sunset = $this->parseTimeOnDate($localDate, $sunsetStr, $safeTz, '18:00');
        $nextSunrise = $sunrise->addDay();

        return $this->buildChoghadiya($sunrise, $sunset, $nextSunrise, $localDate->dayOfWeek);
    }

    /**
     * Build Day & Night Hora arrays for enrichment or standalone use.
     *
     * @return array{day: array<int, array<string, string>>, night: array<int, array<string, string>>}
     */
    public function buildHoraFromTimes(string $date, string $timezone, string $sunriseStr, string $sunsetStr): array
    {
        $safeTz = $this->safeTimezone($timezone);
        $localDate = $this->parseDate($date, $safeTz);
        $sunrise = $this->parseTimeOnDate($localDate, $sunriseStr, $safeTz, '06:00');
        $sunset = $this->parseTimeOnDate($localDate, $sunsetStr, $safeTz, '18:00');
        $nextSunrise = $sunrise->addDay();

        return $this->buildHora($sunrise, $sunset, $nextSunrise, $localDate->dayOfWeek);
    }

    /**
     * Build Day & Night Gowri Panchangam arrays.
     *
     * @return array{day: array<int, array<string, string>>, night: array<int, array<string, string>>}
     */
    public function buildGowriFromTimes(string $date, string $timezone, string $sunriseStr, string $sunsetStr): array
    {
        $safeTz = $this->safeTimezone($timezone);
        $localDate = $this->parseDate($date, $safeTz);
        $sunrise = $this->parseTimeOnDate($localDate, $sunriseStr, $safeTz, '06:00');
        $sunset = $this->parseTimeOnDate($localDate, $sunsetStr, $safeTz, '18:00');
        $nextSunrise = $sunrise->addDay();

        return $this->buildGowri($sunrise, $sunset, $nextSunrise, $localDate->dayOfWeek);
    }

    /**
     * @return array{day: array<int, array<string, string>>, night: array<int, array<string, string>>}
     */
    private function buildChoghadiya(
        CarbonImmutable $sunrise,
        CarbonImmutable $sunset,
        CarbonImmutable $nextSunrise,
        int $weekdayIdx
    ): array {
        $dayPart = max(300.0, ($sunset->getTimestamp() - $sunrise->getTimestamp()) / 8.0);
        $nightPart = max(300.0, ($nextSunrise->getTimestamp() - $sunset->getTimestamp()) / 8.0);

        $day = [];
        $startDay = self::DAY_CHOGHADIYA_START[$weekdayIdx] ?? 0;
        for ($i = 0; $i < 8; $i++) {
            $name = self::CHOGHADIYA_SEQ[($startDay + $i) % 7];
            $meta = self::CHOGHADIYA_META[$name];
            $range = $this->slotRange($sunrise, $dayPart, $i);
            $day[] = [
                'name' => $name,
                'nature' => $meta['nature'],
                'quality' => $meta['quality'],
                'ruler' => $meta['ruler'],
                'start' => $range['start'],
                'end' => $range['end'],
            ];
        }

        $night = [];
        $startNight = self::NIGHT_CHOGHADIYA_START[$weekdayIdx] ?? 0;
        for ($i = 0; $i < 8; $i++) {
            $name = self::CHOGHADIYA_SEQ[($startNight + $i) % 7];
            $meta = self::CHOGHADIYA_META[$name];
            $range = $this->slotRange($sunset, $nightPart, $i);
            $night[] = [
                'name' => $name,
                'nature' => $meta['nature'],
                'quality' => $meta['quality'],
                'ruler' => $meta['ruler'],
                'start' => $range['start'],
                'end' => $range['end'],
            ];
        }

        return ['day' => $day, 'night' => $night];
    }

    /**
     * @return array{day: array<int, array<string, string>>, night: array<int, array<string, string>>}
     */
    private function buildHora(
        CarbonImmutable $sunrise,
        CarbonImmutable $sunset,
        CarbonImmutable $nextSunrise,
        int $weekdayIdx
    ): array {
        $dayPart = max(300.0, ($sunset->getTimestamp() - $sunrise->getTimestamp()) / 12.0);
        $nightPart = max(300.0, ($nextSunrise->getTimestamp() - $sunset->getTimestamp()) / 12.0);

        $dayLord = self::WEEKDAY_LORDS[$weekdayIdx] ?? 'Sun';
        $lordIdx = array_search($dayLord, self::CHALDEAN_ORDER, true);
        if ($lordIdx === false) {
            $lordIdx = 0;
        }

        $day = [];
        for ($i = 0; $i < 12; $i++) {
            $planet = self::CHALDEAN_ORDER[($lordIdx + $i) % 7];
            $range = $this->slotRange($sunrise, $dayPart, $i);
            $day[] = [
                'planet' => $planet,
                'guidance' => self::HORA_GUIDANCE[$planet],
                'start' => $range['start'],
                'end' => $range['end'],
            ];
        }

        $night = [];
        for ($i = 0; $i < 12; $i++) {
            $planet = self::CHALDEAN_ORDER[($lordIdx + 12 + $i) % 7];
            $range = $this->slotRange($sunset, $nightPart, $i);
            $night[] = [
                'planet' => $planet,
                'guidance' => self::HORA_GUIDANCE[$planet],
                'start' => $range['start'],
                'end' => $range['end'],
            ];
        }

        return ['day' => $day, 'night' => $night];
    }

    /**
     * @return array{day: array<int, array<string, string>>, night: array<int, array<string, string>>}
     */
    private function buildGowri(
        CarbonImmutable $sunrise,
        CarbonImmutable $sunset,
        CarbonImmutable $nextSunrise,
        int $weekdayIdx
    ): array {
        $dayPart = max(300.0, ($sunset->getTimestamp() - $sunrise->getTimestamp()) / 8.0);
        $nightPart = max(300.0, ($nextSunrise->getTimestamp() - $sunset->getTimestamp()) / 8.0);

        $dayOrder = self::GOWRI_DAY_ORDER[$weekdayIdx] ?? self::GOWRI_DAY_ORDER[0];
        $nightOrder = array_merge(array_slice($dayOrder, 4), array_slice($dayOrder, 0, 4));

        $day = [];
        foreach ($dayOrder as $i => $name) {
            $range = $this->slotRange($sunrise, $dayPart, $i);
            $day[] = [
                'name' => $name,
                'quality' => self::GOWRI_NATURE[$name] ?? 'neutral',
                'start' => $range['start'],
                'end' => $range['end'],
            ];
        }

        $night = [];
        foreach ($nightOrder as $i => $name) {
            $range = $this->slotRange($sunset, $nightPart, $i);
            $night[] = [
                'name' => $name,
                'quality' => self::GOWRI_NATURE[$name] ?? 'neutral',
                'start' => $range['start'],
                'end' => $range['end'],
            ];
        }

        return ['day' => $day, 'night' => $night];
    }

    /**
     * Astronomical Moonrise & Moonset using Meeus Ch. 47 lunar longitude/latitude/parallax
     * and topocentric altitude crossing with bisection refinement (~1-3 minute accuracy).
     *
     * @return array{moonrise: string|null, moonset: string|null}
     */
    private function computeMoonriseMoonset(
        CarbonImmutable $localDate,
        float $latDeg,
        float $lngDeg,
        string $tz
    ): array {
        $dayStartLocal = CarbonImmutable::create($localDate->year, $localDate->month, $localDate->day, 0, 0, 0, $tz);
        $dayStartUtc = $dayStartLocal->utc();
        $jd0 = VedicEphemerisHelper::julianDay($dayStartUtc);

        $moonrise = null;
        $moonset = null;

        $stepMinutes = 10;
        $steps = 144; // 24 hours in 10-min intervals
        $prevAlt = $this->moonAltitudeMinusHorizon($jd0, $latDeg, $lngDeg);

        for ($i = 1; $i <= $steps; $i++) {
            $jdCurr = $jd0 + (($i * $stepMinutes) / 1440.0);
            $currAlt = $this->moonAltitudeMinusHorizon($jdCurr, $latDeg, $lngDeg);

            // Crossing upward => Moonrise
            if ($moonrise === null && $prevAlt < 0.0 && $currAlt >= 0.0) {
                $jdLo = $jd0 + ((($i - 1) * $stepMinutes) / 1440.0);
                $jdHi = $jdCurr;
                for ($b = 0; $b < 10; $b++) {
                    $jdMid = ($jdLo + $jdHi) / 2.0;
                    if ($this->moonAltitudeMinusHorizon($jdMid, $latDeg, $lngDeg) < 0.0) {
                        $jdLo = $jdMid;
                    } else {
                        $jdHi = $jdMid;
                    }
                }
                $minutes = (int) round(((($jdLo + $jdHi) / 2.0) - $jd0) * 1440.0);
                $moonrise = $dayStartLocal->addMinutes($minutes)->format('H:i');
            }

            // Crossing downward => Moonset
            if ($moonset === null && $prevAlt >= 0.0 && $currAlt < 0.0) {
                $jdLo = $jd0 + ((($i - 1) * $stepMinutes) / 1440.0);
                $jdHi = $jdCurr;
                for ($b = 0; $b < 10; $b++) {
                    $jdMid = ($jdLo + $jdHi) / 2.0;
                    if ($this->moonAltitudeMinusHorizon($jdMid, $latDeg, $lngDeg) >= 0.0) {
                        $jdLo = $jdMid;
                    } else {
                        $jdHi = $jdMid;
                    }
                }
                $minutes = (int) round(((($jdLo + $jdHi) / 2.0) - $jd0) * 1440.0);
                $moonset = $dayStartLocal->addMinutes($minutes)->format('H:i');
            }

            if ($moonrise !== null && $moonset !== null) {
                break;
            }

            $prevAlt = $currAlt;
        }

        return [
            'moonrise' => $moonrise,
            'moonset' => $moonset,
        ];
    }

    /**
     * Moon geocentric altitude minus horizon target h0 (degrees).
     * h0 = 0.7275 * horizontal_parallax - 0.5667° (Meeus Ch. 15, accounts for
     * lunar parallax, semidiameter, and atmospheric refraction).
     */
    private function moonAltitudeMinusHorizon(float $jd, float $latDeg, float $lngDeg): float
    {
        $T = ($jd - 2451545.0) / 36525.0;

        // Geocentric ecliptic longitude from VedicEphemerisHelper (Meeus Ch. 47)
        $lamDeg = VedicEphemerisHelper::tropicalLongitudes($jd)['Moon'];

        // Mean arguments for lunar ecliptic latitude & parallax (Meeus Ch. 47)
        $D = deg2rad(VedicEphemerisHelper::norm(297.8501921 + 445267.1114034 * $T));
        $M = deg2rad(VedicEphemerisHelper::norm(357.5291092 + 35999.0502909 * $T));
        $Mp = deg2rad(VedicEphemerisHelper::norm(134.9633964 + 477198.8675055 * $T));
        $F = deg2rad(VedicEphemerisHelper::norm(93.2720950 + 483202.0175233 * $T));

        // Ecliptic latitude β (degrees) - main periodic terms (Meeus Table 47.B)
        $betaDeg = 5.128122 * sin($F)
            + 0.280602 * sin($Mp + $F)
            + 0.277693 * sin($Mp - $F)
            + 0.173237 * sin(2.0 * $D - $F)
            + 0.055413 * sin(2.0 * $D - $Mp + $F)
            + 0.046271 * sin(2.0 * $D - $Mp - $F)
            + 0.032573 * sin(2.0 * $D + $F)
            + 0.017198 * sin(2.0 * $Mp + $F)
            + 0.009266 * sin(2.0 * $D + $Mp - $F)
            + 0.008822 * sin(2.0 * $Mp - $F)
            + 0.008216 * sin(2.0 * $D - $M - $F);

        // Equatorial horizontal parallax π (degrees) via Moon distance (km)
        $distKm = 385000.56
            - 20905.355 * cos($Mp)
            - 3699.111 * cos(2.0 * $D - $Mp)
            - 2955.968 * cos(2.0 * $D)
            - 569.925 * cos(2.0 * $Mp);
        $parallaxDeg = rad2deg(asin(min(1.0, 6378.14 / $distKm)));

        // Ecliptic (λ, β) -> Equatorial (RA, Dec)
        $eps = deg2rad(23.4392911 - 0.0130042 * $T);
        $lam = deg2rad($lamDeg);
        $beta = deg2rad($betaDeg);

        $sinDec = sin($beta) * cos($eps) + cos($beta) * sin($eps) * sin($lam);
        $dec = asin(max(-1.0, min(1.0, $sinDec)));

        $ra = rad2deg(atan2(
            sin($lam) * cos($eps) - tan($beta) * sin($eps),
            cos($lam)
        ));
        $ra = VedicEphemerisHelper::norm($ra);

        // Greenwich Mean Sidereal Time -> Local Hour Angle H
        $gmst = VedicEphemerisHelper::norm(
            280.46061837
            + 360.98564736629 * ($jd - 2451545.0)
            + 0.000387933 * $T * $T
            - ($T * $T * $T) / 38710000.0
        );
        $lst = VedicEphemerisHelper::norm($gmst + $lngDeg);
        $H = deg2rad(VedicEphemerisHelper::norm($lst - $ra));

        $lat = deg2rad($latDeg);
        $sinAlt = sin($lat) * sin($dec) + cos($lat) * cos($dec) * cos($H);
        $altDeg = rad2deg(asin(max(-1.0, min(1.0, $sinAlt))));

        // Standard Meeus lunar rise/set horizon correction
        $h0Deg = (0.7275 * $parallaxDeg) - 0.5667;

        return $altDeg - $h0Deg;
    }

    /**
     * NOAA solar sunrise/sunset algorithm (zenith 90.833°).
     *
     * @return array{sunrise: CarbonImmutable, sunset: CarbonImmutable}
     */
    private function computeSunriseSunset(
        CarbonImmutable $localDate,
        float $lat,
        float $lng,
        string $tz
    ): array {
        $n = (int) $localDate->format('z') + 1;
        $offsetHours = $localDate->utcOffset() / 60.0;

        $calc = function (bool $isSunrise) use ($n, $lat, $lng, $offsetHours, $localDate, $tz): CarbonImmutable {
            $lngHour = $lng / 15.0;
            $t = $isSunrise
                ? $n + ((6.0 - $lngHour) / 24.0)
                : $n + ((18.0 - $lngHour) / 24.0);

            $M = (0.9856 * $t) - 3.289;
            $L = VedicEphemerisHelper::norm(
                $M + (1.916 * sin(deg2rad($M))) + (0.020 * sin(deg2rad(2.0 * $M))) + 282.634
            );

            $RA = VedicEphemerisHelper::norm(rad2deg(atan(0.91764 * tan(deg2rad($L)))));
            $lQuad = floor($L / 90.0) * 90.0;
            $raQuad = floor($RA / 90.0) * 90.0;
            $RA = ($RA + ($lQuad - $raQuad)) / 15.0;

            $sinDec = 0.39782 * sin(deg2rad($L));
            $cosDec = cos(asin($sinDec));
            $cosH = (cos(deg2rad(90.833)) - ($sinDec * sin(deg2rad($lat)))) / ($cosDec * cos(deg2rad($lat)));

            // Fallback for polar edge cases
            if ($cosH > 1.0) {
                return CarbonImmutable::create($localDate->year, $localDate->month, $localDate->day, 6, 0, 0, $tz);
            }
            if ($cosH < -1.0) {
                return CarbonImmutable::create($localDate->year, $localDate->month, $localDate->day, 18, 0, 0, $tz);
            }

            $H = $isSunrise
                ? (360.0 - rad2deg(acos($cosH))) / 15.0
                : rad2deg(acos($cosH)) / 15.0;

            $T = $H + $RA - (0.06571 * $t) - 6.622;
            $UT = fmod($T - $lngHour, 24.0);
            if ($UT < 0.0) {
                $UT += 24.0;
            }

            $localHours = fmod($UT + $offsetHours, 24.0);
            if ($localHours < 0.0) {
                $localHours += 24.0;
            }

            $totalSeconds = (int) round($localHours * 3600.0);

            return CarbonImmutable::create($localDate->year, $localDate->month, $localDate->day, 0, 0, 0, $tz)
                ->addSeconds($totalSeconds);
        };

        return [
            'sunrise' => $calc(true),
            'sunset' => $calc(false),
        ];
    }

    /**
     * Find exact ending timestamp when a monotonically increasing angular value crosses $targetDeg.
     *
     * @param callable(float): float $angleFn
     */
    private function findEndTime(
        CarbonImmutable $startUtc,
        float $targetDeg,
        callable $angleFn,
        string $tz,
        float $maxHours = 30.0
    ): string {
        $target = VedicEphemerisHelper::norm($targetDeg);
        $startJd = VedicEphemerisHelper::julianDay($startUtc);
        $startVal = $angleFn($startJd);
        $startDiff = VedicEphemerisHelper::norm($target - $startVal);

        // Coarse hourly scan to bracket crossing
        $prevH = 0.0;
        $prevDist = $startDiff;
        $foundH = null;

        for ($h = 1.0; $h <= $maxHours; $h += 1.0) {
            $val = $angleFn($startJd + ($h / 24.0));
            $dist = VedicEphemerisHelper::norm($target - $val);
            if ($dist > $prevDist && $prevDist < 25.0) {
                $foundH = $h;
                break;
            }
            $prevH = $h;
            $prevDist = $dist;
        }

        if ($foundH === null) {
            return $startUtc->addHours(24)->setTimezone($tz)->format('Y-m-d H:i');
        }

        // Bisection refinement (~1 minute accuracy)
        $lo = $prevH;
        $hi = $foundH;
        for ($i = 0; $i < 10; $i++) {
            $mid = ($lo + $hi) / 2.0;
            $val = $angleFn($startJd + ($mid / 24.0));
            $dist = VedicEphemerisHelper::norm($target - $val);
            if ($dist < 180.0) {
                $lo = $mid;
            } else {
                $hi = $mid;
            }
        }

        $minutes = (int) round((($lo + $hi) / 2.0) * 60.0);

        return $startUtc->addMinutes($minutes)->setTimezone($tz)->format('Y-m-d H:i');
    }

    private static function moonMinusSun(float $jd): float
    {
        $sid = VedicEphemerisHelper::siderealLongitudes($jd);

        return VedicEphemerisHelper::norm($sid['Moon'] - $sid['Sun']);
    }

    private function karanaName(int $idx): string
    {
        return match ($idx) {
            0 => 'Kimstughna',
            57 => 'Shakuni',
            58 => 'Chatushpada',
            59 => 'Naga',
            default => self::MOVABLE_KARANAS[($idx - 1) % 7],
        };
    }

    /**
     * @return array{start: string, end: string}
     */
    private function slotRange(CarbonImmutable $start, float $partSeconds, int $slotIndex): array
    {
        $s = $start->addSeconds((int) round($slotIndex * $partSeconds));
        $e = $start->addSeconds((int) round(($slotIndex + 1) * $partSeconds));

        return [
            'start' => $s->format('H:i'),
            'end' => $e->format('H:i'),
        ];
    }

    private function safeTimezone(string $timezone): string
    {
        $tz = trim($timezone);
        if ($tz === '') {
            return 'Asia/Kolkata';
        }
        try {
            new \DateTimeZone($tz);

            return $tz;
        } catch (\Throwable) {
            return 'Asia/Kolkata';
        }
    }

    private function parseDate(string $date, string $tz): CarbonImmutable
    {
        try {
            return CarbonImmutable::parse($date, $tz)->startOfDay();
        } catch (\Throwable) {
            return CarbonImmutable::now($tz)->startOfDay();
        }
    }

    private function parseTimeOnDate(
        CarbonImmutable $date,
        string $timeStr,
        string $tz,
        string $fallback
    ): CarbonImmutable {
        $raw = trim($timeStr);
        if (preg_match('/(\d{1,2}):(\d{2})(?:\s*(AM|PM))?/i', $raw, $m)) {
            $h = (int) $m[1];
            $min = (int) $m[2];
            if (! empty($m[3])) {
                $ap = strtoupper($m[3]);
                if ($ap === 'PM' && $h < 12) {
                    $h += 12;
                } elseif ($ap === 'AM' && $h === 12) {
                    $h = 0;
                }
            }

            return CarbonImmutable::create($date->year, $date->month, $date->day, max(0, min(23, $h)), max(0, min(59, $min)), 0, $tz);
        }

        [$fh, $fm] = explode(':', $fallback);

        return CarbonImmutable::create($date->year, $date->month, $date->day, (int) $fh, (int) $fm, 0, $tz);
    }
}
