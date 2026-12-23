<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TurnCredentialService;
use App\Helpers\ApiResponse;
use Illuminate\Http\JsonResponse;

use Illuminate\Http\Request;

class TurnCredentialsController extends Controller
{
    public function __construct(
        protected TurnCredentialService $turnService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()?->id;
        $iceServers = $this->turnService->getIceServers($userId ? (int) $userId : null);

        $ttl = (int) config('services.turn.ttl', 86400);

        return ApiResponse::success([
            'iceServers' => $iceServers,
            'ttl'        => $ttl,
        ], 'ICE server configuration retrieved');
    }
}
