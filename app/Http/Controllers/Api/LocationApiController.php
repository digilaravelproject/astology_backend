<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Location\LocationSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Public, Redis-cached Google Maps City+State Location API for web & mobile app.
 * Keeps Google Maps API keys strictly server-side.
 */
final class LocationApiController extends Controller
{
    public function __construct(private readonly LocationSearchService $locationService) {}

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => 'nullable|string|max:120',
            'query' => 'nullable|string|max:120',
        ]);

        $query = trim((string) ($validated['q'] ?? $validated['query'] ?? ''));
        if (mb_strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'data' => [],
            ]);
        }

        $results = $this->locationService->search($query, 6);

        return response()->json([
            'success' => true,
            'data' => $results,
        ]);
    }

    public function reverse(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'lon' => 'nullable|numeric|between:-180,180',
        ]);

        $lng = $validated['lng'] ?? ($validated['lon'] ?? null);
        if ($lng === null) {
            return response()->json([
                'success' => false,
                'message' => 'Longitude (lng) is required.',
            ], 422);
        }

        $result = $this->locationService->reverse((float) $validated['lat'], (float) $lng);

        if ($result === null) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to resolve location for these coordinates.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
