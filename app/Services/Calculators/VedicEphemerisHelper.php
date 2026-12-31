<?php

declare(strict_types=1);

namespace App\Services\Calculators;

use Carbon\CarbonImmutable;

/**
 * Pure-PHP geocentric planetary longitude & sidereal (Lahiri/Chitrapaksha)
 * ephemeris helper based on Jean Meeus ("Astronomical Algorithms", 2nd ed.).
 *
 * Computes accurate geocentric ecliptic longitudes for Sun, Moon, Mercury,
 * Venus, Mars, Jupiter, Saturn, Rahu/Ketu, and true Local Sidereal Time (LST)
 * Ascendant (Lagna) using birth date, time, latitude, longitude, and timezone.
 */
final class VedicEphemerisHelper
{
    public const DEFAULT_LAT = 28.6139;
    public const DEFAULT_LNG = 77.2090;
    public const DEFAULT_TZ = 'Asia/Kolkata';

    public static function norm(float $deg): float
    {
        $r = fmod($deg, 360.0);

        return $r < 0.0 ? $r + 360.0 : $r;
    }

    /**
     * Build UTC CarbonImmutable from date/time/timezone input.
     */
    public static function toUtc(CarbonImmutable $dob, ?string $time, string $tz = self::DEFAULT_TZ): CarbonImmutable
    {
        $safeTz = $tz !== '' ? $tz : self::DEFAULT_TZ;
        try {
            $hour = 12;
            $minute = 0;
            if ($time !== null && trim($time) !== '' && str_contains($time, ':')) {
                [$h, $m] = array_pad(explode(':', trim($time)), 2, '0');
                $hour = max(0, min(23, (int) $h));
                $minute = max(0, min(59, (int) $m));
            }
            $local = CarbonImmutable::create($dob->year, $dob->month, $dob->day, $hour, $minute, 0, $safeTz);

            return $local->utc();
        } catch (\Throwable) {
            return $dob->setTime(12, 0, 0)->utc();
        }
    }

    /**
     * Julian Day (UT) from UTC CarbonImmutable.
     */
    public static function julianDay(CarbonImmutable $utc): float
    {
        return ($utc->getTimestamp() / 86400.0) + 2440587.5;
    }

    /**
     * Lahiri (Chitrapaksha) Ayanamsha in degrees.
     * Reference: 23°51'25.532" at J2000.0 (23.85709°), precession 50.28796"/year.
     */
    public static function lahiriAyanamsha(float $jd): float
    {
        $T = ($jd - 2451545.0) / 36525.0;

        return 23.85709 + (1.3969713 * $T) + (0.0003086 * $T * $T);
    }

    /**
     * Solve Kepler's equation E - e*sin(E) = M (radians).
     */
    private static function solveKepler(float $meanAnomalyRad, float $e): float
    {
        $E = $meanAnomalyRad;
        for ($i = 0; $i < 8; $i++) {
            $delta = ($E - $e * sin($E) - $meanAnomalyRad) / (1.0 - $e * cos($E));
            $E -= $delta;
            if (abs($delta) < 1e-9) {
                break;
            }
        }

        return $E;
    }

    /**
     * Heliocentric ecliptic rectangular coords (x, y, z in AU) from orbital elements.
     *
     * @return array{0: float, 1: float, 2: float}
     */
    private static function heliocentricXYZ(
        float $a,
        float $e,
        float $iDeg,
        float $omegaCapDeg,
        float $wBarDeg,
        float $LDeg
    ): array {
        $M = deg2rad(self::norm($LDeg - $wBarDeg));
        $E = self::solveKepler($M, $e);
        $xv = $a * (cos($E) - $e);
        $yv = $a * sqrt(1.0 - $e * $e) * sin($E);

        $r = sqrt($xv * $xv + $yv * $yv);
        $v = atan2($yv, $xv);

        $w = deg2rad(self::norm($wBarDeg - $omegaCapDeg));
        $O = deg2rad(self::norm($omegaCapDeg));
        $inc = deg2rad($iDeg);

        $u = $v + $w;
        $cosO = cos($O);
        $sinO = sin($O);
        $cosU = cos($u);
        $sinU = sin($u);
        $cosI = cos($inc);
        $sinI = sin($inc);

        $x = $r * ($cosO * $cosU - $sinO * $sinU * $cosI);
        $y = $r * ($sinO * $cosU + $cosO * $sinU * $cosI);
        $z = $r * ($sinU * $sinI);

        return [$x, $y, $z];
    }

    /**
     * Compute tropical geocentric ecliptic longitudes (0–360°) for all 9 Vedic grahas.
     *
     * @return array<string, float>
     */
    public static function tropicalLongitudes(float $jd): array
    {
        $d = $jd - 2451545.0; // days since J2000.0
        $T = $d / 36525.0;

        // Earth heliocentric position (opposite of Sun geocentric)
        $L_earth = self::norm(100.466457 + 36000.7698278 * $T);
        $e_earth = 0.016708634 - 0.000042037 * $T;
        $w_earth = self::norm(102.937348 + 1.7195366 * $T);
        [$xe, $ye, $ze] = self::heliocentricXYZ(1.000001018, $e_earth, 0.0, 0.0, $w_earth, $L_earth);

        // Sun geocentric longitude
        $sunLon = self::norm(rad2deg(atan2(-$ye, -$xe)));

        // Geocentric planet helper
        $geoLon = static function (array $pXYZ) use ($xe, $ye): float {
            return self::norm(rad2deg(atan2($pXYZ[1] - $ye, $pXYZ[0] - $xe)));
        };

        // Mercury (J2000 mean elements + century rates)
        $merc = self::heliocentricXYZ(
            0.38709893,
            0.20563069 + 0.00002527 * $T,
            7.00487 - 0.00594749 * $T,
            48.33167 - 0.12534081 * $T,
            77.45645 + 0.16047689 * $T,
            252.25084 + 149472.67411175 * $T
        );

        // Venus
        $venus = self::heliocentricXYZ(
            0.72333199,
            0.00677323 - 0.00004938 * $T,
            3.39471 - 0.00078890 * $T,
            76.68069 - 0.27769418 * $T,
            131.53298 - 0.10880786 * $T,
            181.97973 + 58517.81538729 * $T
        );

        // Mars
        $mars = self::heliocentricXYZ(
            1.52366231,
            0.09341233 + 0.00011902 * $T,
            1.85061 - 0.00813131 * $T,
            49.57854 - 0.29257343 * $T,
            336.04084 + 0.44441088 * $T,
            355.45332 + 19140.29934243 * $T
        );

        // Jupiter (with main Great Inequality correction)
        $jupM = self::norm(20.0202 + 0.08308529 * $d);
        $satM = self::norm(317.0207 + 0.03344414 * $d);
        $jup = self::heliocentricXYZ(
            5.20336301,
            0.04839266 - 0.00012880 * $T,
            1.30530 - 0.00183714 * $T,
            100.55615 + 0.12171249 * $T,
            14.75385 + 0.21252668 * $T,
            34.40438 + 3034.74612775 * $T
        );
        $jupLon = self::norm($geoLon($jup) - 0.332 * sin(deg2rad(2 * $jupM - 5 * $satM - 67.6)) - 0.056 * sin(deg2rad(2 * $jupM - 2 * $satM + 21)));

        // Saturn (with main Great Inequality correction)
        $sat = self::heliocentricXYZ(
            9.53707032,
            0.05415060 - 0.00036762 * $T,
            2.48446 + 0.00193609 * $T,
            113.71504 - 0.15915054 * $T,
            92.43194 - 0.41897216 * $T,
            49.94432 + 1222.49362201 * $T
        );
        $satLon = self::norm($geoLon($sat) + 0.812 * sin(deg2rad(2 * $jupM - 5 * $satM - 67.6)) - 0.229 * cos(deg2rad(2 * $jupM - 4 * $satM - 2)));

        // Moon (Meeus Ch. 47 main periodic terms — accurate to ~0.05°)
        $Lp = deg2rad(self::norm(218.3164477 + 481267.88123421 * $T));
        $D  = deg2rad(self::norm(297.8501921 + 445267.1114034 * $T));
        $M  = deg2rad(self::norm(357.5291092 + 35999.0502909 * $T));
        $Mp = deg2rad(self::norm(134.9633964 + 477198.8675055 * $T));
        $F  = deg2rad(self::norm(93.2720950 + 483202.0175233 * $T));

        $moonCorr = 6.288774 * sin($Mp)
            + 1.274027 * sin(2 * $D - $Mp)
            + 0.658314 * sin(2 * $D)
            + 0.213618 * sin(2 * $Mp)
            - 0.185116 * sin($M)
            - 0.114332 * sin(2 * $F)
            + 0.058793 * sin(2 * $D - 2 * $Mp)
            + 0.057066 * sin(2 * $D - $M - $Mp)
            + 0.053322 * sin(2 * $D + $Mp)
            + 0.045758 * sin(2 * $D - $M)
            - 0.040923 * sin($M - $Mp)
            - 0.034720 * sin($D)
            - 0.030383 * sin($M + $Mp)
            + 0.015327 * sin(2 * $D - 2 * $F)
            - 0.012528 * sin($Mp + 2 * $F)
            + 0.010980 * sin($Mp - 2 * $F)
            + 0.010675 * sin(4 * $D - $Mp)
            + 0.010034 * sin(3 * $Mp);

        $moonLon = self::norm(rad2deg($Lp) + $moonCorr);

        // Mean Lunar Node (Rahu) & Ketu
        $rahuLon = self::norm(125.04452 - 1934.136261 * $T + 0.0020708 * $T * $T);
        $ketuLon = self::norm($rahuLon + 180.0);

        return [
            'Sun' => $sunLon,
            'Moon' => $moonLon,
            'Mercury' => $geoLon($merc),
            'Venus' => $geoLon($venus),
            'Mars' => $geoLon($mars),
            'Jupiter' => $jupLon,
            'Saturn' => $satLon,
            'Rahu' => $rahuLon,
            'Ketu' => $ketuLon,
        ];
    }

    /**
     * Compute sidereal (Lahiri) longitudes (0–360°) for all 9 grahas.
     *
     * @return array<string, float>
     */
    public static function siderealLongitudes(float $jd): array
    {
        $ayan = self::lahiriAyanamsha($jd);
        $trop = self::tropicalLongitudes($jd);
        $sid = [];
        foreach ($trop as $planet => $lon) {
            $sid[$planet] = self::norm($lon - $ayan);
        }

        return $sid;
    }

    /**
     * Compute true sidereal Ascendant (Lagna) longitude (0–360°) using
     * Local Sidereal Time (RAMC) and geographic latitude/longitude.
     */
    public static function siderealAscendant(float $jd, float $latDeg, float $lngDeg): float
    {
        $T = ($jd - 2451545.0) / 36525.0;
        // Greenwich Mean Sidereal Time in degrees (Meeus Eq. 12.4)
        $gmst = self::norm(
            280.46061837
            + 360.98564736629 * ($jd - 2451545.0)
            + 0.000387933 * $T * $T
            - ($T * $T * $T) / 38710000.0
        );
        $lst = self::norm($gmst + $lngDeg);
        $ramc = deg2rad($lst);
        $eps = deg2rad(23.4392911 - 0.0130042 * $T);
        $lat = deg2rad($latDeg);

        // Tropical ecliptic longitude rising on eastern horizon
        $y = cos($ramc);
        $x = -(sin($eps) * tan($lat) + cos($eps) * sin($ramc));
        $ascTrop = self::norm(rad2deg(atan2($y, $x)));

        return self::norm($ascTrop - self::lahiriAyanamsha($jd));
    }

    /**
     * Compute Navamsa (D9) sign index (0=Aries .. 11=Pisces) from sidereal longitude.
     */
    public static function navamsaSignIndex(float $siderealLon): int
    {
        $signIdx = ((int) floor($siderealLon / 30.0)) % 12;
        $degInSign = fmod($siderealLon, 30.0);
        $navPart = (int) floor($degInSign / (30.0 / 9.0)); // 0..8

        // Fire (0,4,8) start Aries(0); Earth (1,5,9) start Capricorn(9);
        // Air (2,6,10) start Libra(6); Water (3,7,11) start Cancer(3).
        $start = match ($signIdx % 4) {
            0 => 0,
            1 => 9,
            2 => 6,
            default => 3,
        };

        return ($start + $navPart) % 12;
    }

    /**
     * Extract lat/lng/timezone safely from calculator input array.
     *
     * @param array<string, mixed> $input
     * @return array{lat: float, lng: float, tz: string}
     */
    public static function extractLocation(array $input): array
    {
        $lat = isset($input['lat']) && is_numeric($input['lat']) ? (float) $input['lat'] : self::DEFAULT_LAT;
        $lng = isset($input['lng']) && is_numeric($input['lng']) ? (float) $input['lng'] : self::DEFAULT_LNG;
        $tz = isset($input['timezone']) && is_string($input['timezone']) && trim($input['timezone']) !== ''
            ? trim($input['timezone'])
            : self::DEFAULT_TZ;

        return ['lat' => $lat, 'lng' => $lng, 'tz' => $tz];
    }
}
