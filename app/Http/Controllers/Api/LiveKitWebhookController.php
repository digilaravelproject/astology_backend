<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\CheckLiveKitCallEmptyJob;
use App\Models\CallSession;
use App\Services\LiveKitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class LiveKitWebhookController extends Controller
{
    public function handle(Request $request, LiveKitService $liveKitService)
    {
        $rawBody = $request->getContent();
        $authHeader = (string) $request->header('Authorization', '');

        $event = $liveKitService->verifyWebhook($rawBody, $authHeader);
        if (!$event) {
            return response()->json(['error' => 'Invalid webhook signature'], 401);
        }

        $eventId = (string) ($event['id'] ?? '');
        if ($eventId !== '') {
            $dedupKey = "lk_webhook_evt:{$eventId}";
            if (!\Illuminate\Support\Facades\Cache::add($dedupKey, 1, 300)) {
                return response()->json(['ok' => true, 'duplicate' => true]);
            }
        }

        $eventName = (string) ($event['event'] ?? '');
        $room = $event['room'] ?? [];
        $roomName = (string) ($room['name'] ?? '');
        $numParticipants = (int) ($room['num_participants'] ?? $room['numParticipants'] ?? 0);

        if ($roomName === '' || !str_starts_with($roomName, 'call_')) {
            return response()->json(['ok' => true, 'ignored' => true]);
        }

        if (!in_array($eventName, ['room_finished', 'participant_left'], true)) {
            return response()->json(['ok' => true]);
        }

        if ($eventName === 'participant_left' && $numParticipants > 0) {
            return response()->json(['ok' => true]);
        }

        if (!Schema::hasColumn('call_sessions', 'livekit_room')) {
            return response()->json(['ok' => true, 'ignored' => 'missing_column']);
        }

        $session = CallSession::where('livekit_room', $roomName)
            ->where('status', 'ongoing')
            ->first();

        if (!$session) {
            return response()->json(['ok' => true]);
        }

        Log::info('LiveKit webhook scheduling empty call grace check', [
            'event' => $eventName,
            'room' => $roomName,
            'session_id' => $session->id,
        ]);

        CheckLiveKitCallEmptyJob::dispatch((int) $session->id, $roomName)
            ->delay(now()->addSeconds(20))
            ->onQueue('calls');

        return response()->json(['ok' => true]);
    }
}
