<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CallMediaStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $sessionId;
    public string $role;
    public bool $isMuted;
    public string $updatedAt;

    public function __construct(int $sessionId, string $role, bool $isMuted, ?string $updatedAt = null)
    {
        $this->sessionId = $sessionId;
        $this->role = $role;
        $this->isMuted = $isMuted;
        $this->updatedAt = $updatedAt ?? now()->utc()->toIso8601String();
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('call.' . $this->sessionId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'CallMediaStatusUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'session_id' => $this->sessionId,
            'role' => $this->role,
            'is_muted' => $this->isMuted,
            'updated_at' => $this->updatedAt,
        ];
    }
}
