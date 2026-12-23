<?php

namespace App\Jobs;

use App\Events\CallEnded;
use App\Models\CallSession;
use App\Services\CallService;
use App\Services\LiveKitService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Grace-period check (20s) after a LiveKit 1-to-1 call room empties or closes.
 * Never ends a billed call if either participant rejoined before the grace window elapsed.
 */
class CheckLiveKitCallEmptyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $sessionId;
    public string $roomName;

    public function __construct(int $sessionId, string $roomName)
    {
        $this->sessionId = $sessionId;
        $this->roomName = $roomName;
    }

    public function handle(LiveKitService $liveKitService, CallService $callService): void
    {
        $session = CallSession::find($this->sessionId);
        if (!$session || $session->status !== 'ongoing' || ($session->transport ?? 'p2p') !== 'livekit') {
            return;
        }
        if ($session->livekit_room !== $this->roomName) {
            return;
        }

        $participantCount = $liveKitService->getParticipantCount($this->roomName);
        if ($participantCount === null) {
            Log::info('CheckLiveKitCallEmptyJob skipped: LiveKit unreachable', [
                'session_id' => $this->sessionId,
                'room' => $this->roomName,
            ]);
            return;
        }

        if ($participantCount > 0) {
            Log::info('CheckLiveKitCallEmptyJob aborted: participants active after grace period', [
                'session_id' => $this->sessionId,
                'room' => $this->roomName,
                'count' => $participantCount,
            ]);
            return;
        }

        Log::info('Ending orphaned LiveKit 1-to-1 call after empty grace window', [
            'session_id' => $this->sessionId,
            'room' => $this->roomName,
        ]);

        $ended = $callService->endCall($this->sessionId);
        if ($ended && $ended->status === 'completed') {
            broadcast(new CallEnded($ended, null));
        }
    }
}
