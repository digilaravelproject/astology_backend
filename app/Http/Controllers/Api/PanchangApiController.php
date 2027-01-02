<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SeoPanchangCity;
use App\Services\Seo\PanchangCacheService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Public, cached, rate-limited Panchang REST API for the mobile app.
 * Keeps all AstrologyAPI credentials strictly server-side.
 */
final class PanchangApiController extends Controller
{
    public function __construct(private readonly PanchangCacheService $panchangService) {}

    public function show(Request $request): JsonResponse
    {
        return $this->respondWithPanchang($request);
    }

    public function today(Request $request): JsonResponse
    {
        return $this->respondWithPanchang($request, 'today');
    }

    public function tomorrow(Request $request): JsonResponse
    {
        return $this->respondWithPanchang($request, 'tomorrow');
    }

    public function rahuKaal(Request $request): JsonResponse
    {
        $payload = $this->resolvePanchangPayload($request);
        if ($payload instanceof JsonResponse) {
            return $payload;
        }

        $d = $payload['result']['data'] ?? [];

        return response()->json([
            'success' => true,
            'source' => $payload['result']['source'] ?? 'local_ephemeris',
            'is_fallback' => (bool) ($payload['result']['is_fallback'] ?? false),
            'date' => $payload['result']['date'] ?? $payload['date'],
            'timezone' => $payload['result']['timezone'] ?? 'Asia/Kolkata',
            'city' => $payload['city'],
            'data' => [
                'weekday' => $d['weekday'] ?? null,
                'sunrise' => $d['sunrise'] ?? null,
                'sunset' => $d['sunset'] ?? null,
                'rahu_kaal' => $d['rahu_kaal'] ?? null,
                'gulika_kaal' => $d['gulika_kaal'] ?? null,
                'yamaganda_kaal' => $d['yamaganda_kaal'] ?? null,
                'abhijit_muhurat' => $d['abhijit_muhurat'] ?? null,
            ],
        ]);
    }

    public function choghadiya(Request $request): JsonResponse
    {
        $payload = $this->resolvePanchangPayload($request);
        if ($payload instanceof JsonResponse) {
            return $payload;
        }

        $d = $payload['result']['data'] ?? [];

        return response()->json([
            'success' => true,
            'source' => $payload['result']['source'] ?? 'local_ephemeris',
            'is_fallback' => (bool) ($payload['result']['is_fallback'] ?? false),
            'date' => $payload['result']['date'] ?? $payload['date'],
            'timezone' => $payload['result']['timezone'] ?? 'Asia/Kolkata',
            'city' => $payload['city'],
            'data' => [
                'sunrise' => $d['sunrise'] ?? null,
                'sunset' => $d['sunset'] ?? null,
                'choghadiya' => $d['choghadiya'] ?? ['day' => [], 'night' => []],
            ],
        ]);
    }

    public function hora(Request $request): JsonResponse
    {
        $payload = $this->resolvePanchangPayload($request);
        if ($payload instanceof JsonResponse) {
            return $payload;
        }

        $d = $payload['result']['data'] ?? [];

        return response()->json([
            'success' => true,
            'source' => $payload['result']['source'] ?? 'local_ephemeris',
            'is_fallback' => (bool) ($payload['result']['is_fallback'] ?? false),
            'date' => $payload['result']['date'] ?? $payload['date'],
            'timezone' => $payload['result']['timezone'] ?? 'Asia/Kolkata',
            'city' => $payload['city'],
            'data' => [
                'weekday' => $d['weekday'] ?? null,
                'vaar_lord' => $d['vaar_lord'] ?? null,
                'sunrise' => $d['sunrise'] ?? null,
                'sunset' => $d['sunset'] ?? null,
                'hora' => $d['hora'] ?? ['day' => [], 'night' => []],
            ],
        ]);
    }

    public function cities(): JsonResponse
    {
        $cities = SeoPanchangCity::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'state', 'country', 'latitude', 'longitude', 'timezone']);

        return response()->json([
            'success' => true,
            'data' => $cities,
        ]);
    }

    private function respondWithPanchang(Request $request, ?string $forcedDate = null): JsonResponse
    {
        $payload = $this->resolvePanchangPayload($request, $forcedDate);
        if ($payload instanceof JsonResponse) {
            return $payload;
        }

        $result = $payload['result'];

        return response()->json([
            'success' => (bool) ($result['success'] ?? false),
            'source' => $result['source'] ?? 'local_ephemeris',
            'is_fallback' => (bool) ($result['is_fallback'] ?? false),
            'date' => $result['date'] ?? $payload['date'],
            'timezone' => $result['timezone'] ?? 'Asia/Kolkata',
            'locale' => $result['locale'] ?? 'en',
            'city' => $payload['city'],
            'coordinates' => $result['coordinates'] ?? null,
            'data' => $result['data'] ?? [],
            'disclaimer' => $result['disclaimer'] ?? null,
        ]);
    }

    /**
     * @return array{result: array<string, mixed>, city: array<string, mixed>|null, date: string}|JsonResponse
     */
    private function resolvePanchangPayload(Request $request, ?string $forcedDate = null): array|JsonResponse
    {
        $validated = $request->validate([
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'lon' => 'nullable|numeric|between:-180,180',
            'timezone' => 'nullable|string|max:60',
            'date' => 'nullable|date_format:Y-m-d',
            'locale' => 'nullable|string|in:en,hi,mr,kn',
        ]);

        $locale = strtolower((string) ($validated['locale'] ?? 'en'));

        $resolveDate = static function (?string $forced, ?string $explicitDate, string $tz): string {
            try {
                new \DateTimeZone($tz);
            } catch (\Throwable) {
                $tz = 'Asia/Kolkata';
            }
            if ($forced === 'today') {
                return CarbonImmutable::now($tz)->toDateString();
            }
            if ($forced === 'tomorrow') {
                return CarbonImmutable::now($tz)->addDay()->toDateString();
            }
            if ($forced !== null && $forced !== '') {
                return $forced;
            }

            return $explicitDate ?: CarbonImmutable::now($tz)->toDateString();
        };

        // Explicit coordinates take priority when supplied by mobile GPS or Google Maps autocomplete
        $lat = $validated['lat'] ?? null;
        $lng = $validated['lng'] ?? ($validated['lon'] ?? null);
        if ($lat !== null && $lng !== null) {
            $timezone = (string) ($validated['timezone'] ?? 'Asia/Kolkata');
            $date = $resolveDate($forcedDate, $validated['date'] ?? null, $timezone);
            $result = $this->panchangService->getForCoordinates(
                (float) $lat,
                (float) $lng,
                $timezone,
                $date,
                $locale
            );
            $cityName = trim((string) ($validated['city'] ?? ''));
            $stateName = trim((string) ($validated['state'] ?? ''));

            return [
                'result' => $result,
                'city' => $cityName !== '' ? [
                    'name' => $cityName,
                    'state' => $stateName !== '' ? $stateName : null,
                    'label' => $stateName !== '' ? "{$cityName}, {$stateName}" : $cityName,
                    'lat' => (float) $lat,
                    'lng' => (float) $lng,
                    'timezone' => $timezone,
                ] : null,
                'date' => $date,
            ];
        }

        // Otherwise resolve by city slug (defaulting to Mumbai / first active city)
        $citySlug = strtolower(trim((string) ($validated['city'] ?? 'mumbai')));
        $city = SeoPanchangCity::where('slug', $citySlug)->where('is_active', true)->first()
            ?? SeoPanchangCity::where('is_active', true)->orderBy('sort_order')->first();

        if (! $city) {
            $timezone = (string) ($validated['timezone'] ?? 'Asia/Kolkata');
            $date = $resolveDate($forcedDate, $validated['date'] ?? null, $timezone);
            $result = $this->panchangService->getForCoordinates(19.0760, 72.8777, $timezone, $date, $locale);

            return [
                'result' => $result,
                'city' => [
                    'name' => 'Mumbai',
                    'slug' => 'mumbai',
                    'state' => 'Maharashtra',
                    'timezone' => 'Asia/Kolkata',
                ],
                'date' => $date,
            ];
        }

        $date = $resolveDate($forcedDate, $validated['date'] ?? null, $city->timezone ?: 'Asia/Kolkata');
        $result = $this->panchangService->getForCityAndDate($city, $date, $locale);

        return [
            'result' => $result,
            'city' => [
                'name' => $city->name,
                'slug' => $city->slug,
                'state' => $city->state,
                'timezone' => $city->timezone,
            ],
            'date' => $date,
        ];
    }
}
