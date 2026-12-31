<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TurnCredentialService;
use App\Helpers\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TurnCredentialsController extends Controller
{
    public function __construct(
        protected TurnCredentialService $turnService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $userId = $user?->id;
        $iceServers = $this->turnService->getIceServers($userId ? (int) $userId : null);

        $ttl = (int) config('services.turn.ttl', 86400);

        $urls = [];
        foreach ($iceServers as $server) {
            if (isset($server['urls'])) {
                foreach ((array) $server['urls'] as $u) {
                    $urls[] = (string) $u;
                }
            }
        }

        Log::info('TURN credentials requested', [
            'user_id'       => $userId ? (int) $userId : null,
            'role'          => $user?->role ?? null,
            'server_count'  => count($iceServers),
            'urls'          => $urls,
            'has_tcp'       => collect($urls)->contains(fn ($u) => str_contains($u, 'transport=tcp')),
            'has_turns_443' => collect($urls)->contains(fn ($u) => str_starts_with($u, 'turns:')),
            'ttl'           => $ttl,
        ]);

        return ApiResponse::success([
            'iceServers' => $iceServers,
            'ttl'        => $ttl,
        ], 'ICE server configuration retrieved');
    }
}
