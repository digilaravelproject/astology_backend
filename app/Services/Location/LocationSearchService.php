<?php

declare(strict_types=1);

namespace App\Services\Location;

use App\Models\SeoPanchangCity;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Redis-cached Google Maps City+State lookup service.
 * Strictly returns ONLY { city, state, country, label, lat, lng, timezone }.
 * Never exposes the raw Google Maps API key.
 */
final class LocationSearchService
{
    public const CACHE_TTL_SECONDS = 2592000; // 30 days

    /**
     * Normalize search query for deterministic cache keys.
     */
    public function normalizeQuery(string $query): string
    {
        $clean = strtolower(trim($query));
        $clean = (string) preg_replace('/\s+/', ' ', $clean);

        return $clean;
    }

    public function buildSearchCacheKey(string $query): string
    {
        return 'loc:search:v1:' . md5($this->normalizeQuery($query));
    }

    public function buildReverseCacheKey(float $lat, float $lng): string
    {
        $rLat = number_format(round($lat, 2), 2, '.', '');
        $rLng = number_format(round($lng, 2), 2, '.', '');

        return "loc:reverse:v1:{$rLat}:{$rLng}";
    }

    /**
     * Search cities via Google Places Autocomplete (cities only) + Place Details,
     * with Geocoding API and local DB fallbacks. Cached 30 days in Redis/seo_failover.
     *
     * @return array<int, array{city: string, state: string, country: string, label: string, lat: float, lng: float, timezone: string}>
     */
    public function search(string $query, int $limit = 6): array
    {
        $normalized = $this->normalizeQuery($query);
        if (mb_strlen($normalized) < 2) {
            return [];
        }

        $cacheKey = $this->buildSearchCacheKey($normalized);
        $store = Cache::store(config('seo.cache_store', 'seo_failover'));

        try {
            $cached = $store->get($cacheKey);
            if (is_array($cached) && ! empty($cached)) {
                return array_slice($cached, 0, $limit);
            }
        } catch (\Throwable) {
        }

        $results = [];
        $apiKey = $this->apiKey();

        if ($apiKey !== '') {
            $results = $this->fetchFromGooglePlacesAutocomplete($normalized, $apiKey, $limit);
            if (empty($results)) {
                $results = $this->fetchFromGoogleGeocoding($normalized, $apiKey, $limit);
            }
        }

        if (empty($results)) {
            $results = $this->matchFromLocalDb($normalized, $limit);
        }

        // Cache only non-empty results for 30 days so transient errors don't stick
        if (! empty($results)) {
            try {
                $store->put($cacheKey, $results, self::CACHE_TTL_SECONDS);
            } catch (\Throwable) {
            }
        }

        return array_slice($results, 0, $limit);
    }

    /**
     * Reverse-geocode rounded lat/lng (2 decimals ~1.1km grid) into City, State.
     * Cached 30 days in Redis/seo_failover.
     *
     * @return array{city: string, state: string, country: string, label: string, lat: float, lng: float, timezone: string}|null
     */
    public function reverse(float $lat, float $lng): ?array
    {
        $rLat = round($lat, 2);
        $rLng = round($lng, 2);
        $cacheKey = $this->buildReverseCacheKey($rLat, $rLng);
        $store = Cache::store(config('seo.cache_store', 'seo_failover'));

        try {
            $cached = $store->get($cacheKey);
            if (is_array($cached) && ! empty($cached['city'])) {
                return $cached;
            }
        } catch (\Throwable) {
        }

        $result = null;
        $apiKey = $this->apiKey();

        if ($apiKey !== '') {
            try {
                $response = Http::timeout(6)->get('https://maps.googleapis.com/maps/api/geocode/json', [
                    'latlng' => "{$rLat},{$rLng}",
                    'result_type' => 'locality|administrative_area_level_2|administrative_area_level_1',
                    'key' => $apiKey,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (($data['status'] ?? '') === 'OK' && ! empty($data['results'][0])) {
                        $item = $data['results'][0];
                        $result = $this->extractCityStatePayload(
                            $item['address_components'] ?? [],
                            (float) ($item['geometry']['location']['lat'] ?? $rLat),
                            (float) ($item['geometry']['location']['lng'] ?? $rLng),
                            $item['formatted_address'] ?? ''
                        );
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('LocationSearchService reverse geocode error: ' . $e->getMessage());
            }
        }

        if ($result === null) {
            $result = $this->nearestLocalCity($rLat, $rLng);
        }

        if ($result !== null) {
            try {
                $store->put($cacheKey, $result, self::CACHE_TTL_SECONDS);
            } catch (\Throwable) {
            }
        }

        return $result;
    }

    /**
     * @return array<int, array{city: string, state: string, country: string, label: string, lat: float, lng: float, timezone: string}>
     */
    private function fetchFromGooglePlacesAutocomplete(string $query, string $apiKey, int $limit): array
    {
        $items = [];
        $seen = [];

        try {
            $autoResp = Http::timeout(6)->get('https://maps.googleapis.com/maps/api/place/autocomplete/json', [
                'input' => $query,
                'types' => '(cities)',
                'key' => $apiKey,
            ]);

            if (! $autoResp->successful()) {
                return [];
            }

            $autoData = $autoResp->json();
            if (($autoData['status'] ?? '') !== 'OK' || empty($autoData['predictions'])) {
                return [];
            }

            $predictions = array_values(array_filter(
                array_slice($autoData['predictions'], 0, $limit),
                fn ($p) => is_array($p) && trim((string) ($p['place_id'] ?? '')) !== ''
            ));
            if (empty($predictions)) {
                return [];
            }

            // Fetch Place Details in parallel (single round-trip instead of N sequential calls)
            $detailResponses = Http::pool(function ($pool) use ($predictions, $apiKey): array {
                $reqs = [];
                foreach ($predictions as $idx => $pred) {
                    $reqs[(string) $idx] = $pool->as((string) $idx)
                        ->timeout(5)
                        ->get('https://maps.googleapis.com/maps/api/place/details/json', [
                            'place_id' => (string) $pred['place_id'],
                            'fields' => 'address_component,geometry,formatted_address,name',
                            'key' => $apiKey,
                        ]);
                }

                return $reqs;
            });

            foreach ($predictions as $idx => $pred) {
                $detailResp = $detailResponses[(string) $idx] ?? null;
                if (! $detailResp instanceof \Illuminate\Http\Client\Response || ! $detailResp->successful()) {
                    continue;
                }

                $detailData = $detailResp->json();
                $res = $detailData['result'] ?? null;
                if (! is_array($res) || ! isset($res['geometry']['location']['lat'], $res['geometry']['location']['lng'])) {
                    continue;
                }

                $parsed = $this->extractCityStatePayload(
                    $res['address_components'] ?? [],
                    (float) $res['geometry']['location']['lat'],
                    (float) $res['geometry']['location']['lng'],
                    (string) ($res['formatted_address'] ?? ($res['name'] ?? ''))
                );

                if ($parsed === null) {
                    continue;
                }

                $dedupeKey = strtolower($parsed['label']);
                if (isset($seen[$dedupeKey])) {
                    continue;
                }
                $seen[$dedupeKey] = true;
                $items[] = $parsed;
            }
        } catch (\Throwable $e) {
            Log::warning('LocationSearchService Places Autocomplete error: ' . $e->getMessage());
        }

        return $items;
    }

    /**
     * @return array<int, array{city: string, state: string, country: string, label: string, lat: float, lng: float, timezone: string}>
     */
    private function fetchFromGoogleGeocoding(string $query, string $apiKey, int $limit): array
    {
        $items = [];
        $seen = [];

        try {
            $resp = Http::timeout(6)->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'address' => $query,
                'result_type' => 'locality|administrative_area_level_2|administrative_area_level_1',
                'key' => $apiKey,
            ]);

            if (! $resp->successful()) {
                return [];
            }

            $data = $resp->json();
            if (($data['status'] ?? '') !== 'OK' || empty($data['results'])) {
                return [];
            }

            foreach (array_slice($data['results'], 0, $limit) as $row) {
                $lat = $row['geometry']['location']['lat'] ?? null;
                $lng = $row['geometry']['location']['lng'] ?? null;
                if ($lat === null || $lng === null) {
                    continue;
                }

                $parsed = $this->extractCityStatePayload(
                    $row['address_components'] ?? [],
                    (float) $lat,
                    (float) $lng,
                    (string) ($row['formatted_address'] ?? '')
                );
                if ($parsed === null) {
                    continue;
                }

                $dedupeKey = strtolower($parsed['label']);
                if (isset($seen[$dedupeKey])) {
                    continue;
                }
                $seen[$dedupeKey] = true;
                $items[] = $parsed;
            }
        } catch (\Throwable $e) {
            Log::warning('LocationSearchService Geocoding error: ' . $e->getMessage());
        }

        return $items;
    }

    /**
     * @return array<int, array{city: string, state: string, country: string, label: string, lat: float, lng: float, timezone: string}>
     */
    private function matchFromLocalDb(string $query, int $limit): array
    {
        try {
            $rows = SeoPanchangCity::where('is_active', true)
                ->where(function ($q) use ($query): void {
                    $q->whereRaw('LOWER(name) LIKE ?', ["%{$query}%"])
                        ->orWhereRaw('LOWER(state) LIKE ?', ["%{$query}%"])
                        ->orWhereRaw('LOWER(slug) LIKE ?', ["%{$query}%"]);
                })
                ->orderBy('sort_order')
                ->take($limit)
                ->get();

            $items = [];
            foreach ($rows as $row) {
                $city = trim((string) $row->name);
                $state = trim((string) ($row->state ?? ''));
                $country = trim((string) ($row->country ?? 'India'));
                if ($city === '' || strtolower($city) === 'odisha') {
                    continue;
                }
                $items[] = [
                    'city' => $city,
                    'state' => $state,
                    'country' => $country,
                    'label' => $state !== '' ? "{$city}, {$state}" : $city,
                    'lat' => (float) $row->latitude,
                    'lng' => (float) $row->longitude,
                    'timezone' => $row->timezone ?: 'Asia/Kolkata',
                ];
            }

            return $items;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array{city: string, state: string, country: string, label: string, lat: float, lng: float, timezone: string}|null
     */
    private function nearestLocalCity(float $lat, float $lng): ?array
    {
        try {
            $cities = SeoPanchangCity::where('is_active', true)->get();
            $best = null;
            $bestDist = PHP_FLOAT_MAX;

            foreach ($cities as $c) {
                if (strtolower(trim((string) $c->name)) === 'odisha') {
                    continue;
                }
                $dLat = ((float) $c->latitude) - $lat;
                $dLng = ((float) $c->longitude) - $lng;
                $dist = ($dLat * $dLat) + ($dLng * $dLng);
                if ($dist < $bestDist) {
                    $bestDist = $dist;
                    $best = $c;
                }
            }

            if (! $best) {
                return null;
            }

            $city = trim((string) $best->name);
            $state = trim((string) ($best->state ?? ''));

            return [
                'city' => $city,
                'state' => $state,
                'country' => trim((string) ($best->country ?? 'India')),
                'label' => $state !== '' ? "{$city}, {$state}" : $city,
                'lat' => (float) $best->latitude,
                'lng' => (float) $best->longitude,
                'timezone' => $best->timezone ?: 'Asia/Kolkata',
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Extract clean City + State + Country (NO street addresses/pin codes/shops).
     *
     * @param  array<int, array<string, mixed>>  $components
     * @return array{city: string, state: string, country: string, label: string, lat: float, lng: float, timezone: string}|null
     */
    private function extractCityStatePayload(array $components, float $lat, float $lng, string $fallback = ''): ?array
    {
        $city = '';
        $state = '';
        $country = '';

        foreach ($components as $comp) {
            $name = trim((string) ($comp['long_name'] ?? $comp['longText'] ?? ''));
            $types = $comp['types'] ?? [];
            if ($name === '' || ! is_array($types)) {
                continue;
            }

            if (in_array('locality', $types, true) || in_array('postal_town', $types, true)) {
                $city = $name;
            } elseif ($city === '' && (in_array('administrative_area_level_3', $types, true) || in_array('administrative_area_level_2', $types, true))) {
                $city = $name;
            }

            if (in_array('administrative_area_level_1', $types, true)) {
                $state = $name;
            }
            if (in_array('country', $types, true)) {
                $country = $name;
            }
        }

        if ($city === '' && $fallback !== '') {
            $parts = array_map('trim', explode(',', $fallback));
            $city = $parts[0] ?? '';
            if ($state === '' && isset($parts[1])) {
                $state = trim((string) preg_replace('/\b\d{4,10}\b/', '', $parts[1]));
            }
        }

        if ($city === '') {
            return null;
        }

        $label = $state !== '' && strcasecmp($city, $state) !== 0 ? "{$city}, {$state}" : $city;
        $tz = $this->inferTimezone($country, $lng);

        return [
            'city' => $city,
            'state' => $state,
            'country' => $country !== '' ? $country : 'India',
            'label' => $label,
            'lat' => round($lat, 4),
            'lng' => round($lng, 4),
            'timezone' => $tz,
        ];
    }

    private function inferTimezone(string $country, float $lng): string
    {
        $c = strtolower(trim($country));
        if ($c === '' || $c === 'india' || $c === 'in') {
            return 'Asia/Kolkata';
        }
        if ($c === 'nepal') {
            return 'Asia/Kathmandu';
        }
        if ($c === 'sri lanka') {
            return 'Asia/Colombo';
        }
        if ($c === 'united arab emirates' || $c === 'uae') {
            return 'Asia/Dubai';
        }
        if ($c === 'singapore') {
            return 'Asia/Singapore';
        }
        if ($c === 'united kingdom' || $c === 'uk') {
            return 'Europe/London';
        }

        // Approximate Etc/GMT offset from longitude when outside known regions
        $offset = (int) max(-12, min(14, round($lng / 15.0)));
        if ($offset === 0) {
            return 'UTC';
        }

        return $offset > 0 ? "Etc/GMT-{$offset}" : 'Etc/GMT+' . abs($offset);
    }

    private function apiKey(): string
    {
        return trim((string) config('services.google_maps.api_key', ''));
    }
}
