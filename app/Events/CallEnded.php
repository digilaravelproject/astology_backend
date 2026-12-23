<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CallEnded implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $session;
    public $endedById;
    public $billing;

    public function __construct($session, $endedById, $billing = null)
    {
        $this->session = $session;
        $this->endedById = $endedById;

        if (is_array($billing)) {
            $this->billing = $billing;
        } else {
            $durationSeconds = (int) ($session->duration_seconds ?? 0);
            $totalCost = (float) ($session->total_cost ?? 0.00);
            $sessionType = $session->session_type ?? ($totalCost <= 0 ? 'prepaid' : 'normal');

            // Astrologer net earning
            $astrologerEarning = (float) ($session->astrologer_earning ?? 0.00);
            if ($astrologerEarning <= 0 && $totalCost > 0) {
                $adminCommission = (float) (\App\Models\Setting::get('global_commission_percentage') ?? \App\Models\Setting::get('global_admin_commission_rate') ?? 20.00);
                $astroSharePct = max(0, min(100, 100 - $adminCommission));
                $astrologerEarning = round(($totalCost * $astroSharePct) / 100, 2);
            }

            $this->billing = [
                'session_type'     => $sessionType,
                'duration_seconds' => $durationSeconds,
                'user_details' => [
                    'duration_seconds' => $durationSeconds,
                    'amount_deducted'  => $totalCost,
                ],
                'astrologer_details' => [
                    'duration_seconds' => $durationSeconds,
                    'amount_added'     => $astrologerEarning,
                ],
            ];
        }
    }

    /**
     * Broadcast to BOTH participants AND the session channel so that
     * whoever ends the call — user or astrologer — the other side
     * is notified immediately without exception.
     */
    public function broadcastOn(): array
    {
        return [
            // Both participants always receive the termination signal
            new PrivateChannel('user.' . $this->session->consumer_id),
            new PrivateChannel('user.' . $this->session->provider_id),
            // Session-level channel for per-session listeners
            new PrivateChannel('call.' . $this->session->id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'CallEnded';
    }

    /**
     * Include ended_by_role so Flutter clients know who terminated the session
     * without needing to compare IDs client-side.
     */
    public function broadcastWith(): array
    {
        $endedByRole = ($this->endedById == $this->session->consumer_id)
            ? 'user'
            : 'astrologer';

        // Strip large SDP blobs from CallEnded broadcast payload
        $sessionData = method_exists($this->session, 'toArray')
            ? $this->session->toArray()
            : (array) $this->session;
        unset($sessionData['consumer_sdp'], $sessionData['provider_sdp']);

        return [
            'session'       => $sessionData,
            'ended_by_id'   => $this->endedById,
            'ended_by_role' => $endedByRole,  // 'user' | 'astrologer'
            'billing'       => $this->billing,
        ];
    }
}
