<?php

namespace App\Console\Commands;

use App\Models\IceCandidate;
use Illuminate\Console\Command;

class PruneIceCandidatesCommand extends Command
{
    protected $signature = 'calls:prune-ice-candidates {--hours=24 : Delete ICE candidates older than this many hours}';

    protected $description = 'Delete old WebRTC ICE candidate rows in safe chunks to keep signaling queries fast.';

    public function handle(): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $cutoff = now()->subHours($hours);
        $totalDeleted = 0;

        do {
            $deleted = IceCandidate::where('created_at', '<', $cutoff)
                ->limit(1000)
                ->delete();
            $totalDeleted += $deleted;
        } while ($deleted === 1000);

        $this->info("Pruned {$totalDeleted} ICE candidates older than {$hours}h.");
        return self::SUCCESS;
    }
}
