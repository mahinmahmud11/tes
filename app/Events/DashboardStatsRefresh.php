<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event untuk refresh statistik dashboard admin secara realtime.
 * Di-broadcast ke channel dashboard.admin (hanya admin).
 */
class DashboardStatsRefresh implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('dashboard.admin');
    }

    public function broadcastAs(): string
    {
        return 'stats.refresh';
    }
}
