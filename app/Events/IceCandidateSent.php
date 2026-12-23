<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class IceCandidateSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $session;
    public $candidate;
    public $receiverId;
    public $senderId;
    public $seq;

    public function __construct($session, $candidate, $receiverId, $senderId = null, $seq = null)
    {
        $this->session = $session;
        $this->candidate = $candidate;
        $this->receiverId = $receiverId;
        $this->senderId = $senderId;
        $this->seq = $seq;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->receiverId),
            new PrivateChannel('call.' . $this->session->id),
        ];
    }

    public function broadcastAs()
    {
        return 'IceCandidateSent';
    }

    /**
     * Slim payload — never serialize full CallSession model or SDPs per ICE candidate.
     */
    public function broadcastWith(): array
    {
        return [
            'session'    => ['id' => (int) $this->session->id],
            'session_id' => (int) $this->session->id,
            'candidate'  => $this->candidate,
            'receiverId' => (int) $this->receiverId,
            'senderId'   => $this->senderId !== null ? (int) $this->senderId : null,
            'seq'        => $this->seq !== null ? (int) $this->seq : null,
        ];
    }
}
