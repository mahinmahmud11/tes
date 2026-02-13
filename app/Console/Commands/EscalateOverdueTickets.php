<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Models\TicketTimeline;
use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class EscalateOverdueTickets extends Command
{
    protected $signature = 'tickets:escalate';
    protected $description = 'Escalate overdue tickets to higher priority';

    public function handle(): void
    {
        $this->info('Escalating overdue tickets...');

        $overdueTickets = Ticket::where('is_overdue', true)
            ->whereIn('status', ['open', 'in_progress'])
            ->get();

        $escalatedCount = 0;

        foreach ($overdueTickets as $ticket) {
            // Escalate priority
            $oldPriority = $ticket->priority;
            $newPriority = match($ticket->priority) {
                'low' => 'medium',
                'medium' => 'high',
                'high' => 'urgent',
                'urgent' => 'urgent', // Already at highest
                default => 'high',
            };

            if ($oldPriority !== $newPriority) {
                $ticket->update(['priority' => $newPriority]);

                // Create timeline
                TicketTimeline::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => null, // System action
                    'action' => 'escalated',
                    'description' => "Ticket escalated from {$oldPriority} to {$newPriority} due to SLA overdue",
                    'old_data' => ['priority' => $oldPriority],
                    'new_data' => ['priority' => $newPriority],
                ]);

                // Activity log
                ActivityLog::create([
                    'user_id' => null,
                    'action' => 'escalate_ticket',
                    'model_type' => Ticket::class,
                    'model_id' => $ticket->id,
                    'description' => "Ticket {$ticket->ticket_number} escalated to {$newPriority}",
                ]);

                $escalatedCount++;
                $this->info("Escalated ticket {$ticket->ticket_number} from {$oldPriority} to {$newPriority}");
            }
        }

        $this->info("Escalated {$escalatedCount} tickets.");
    }
}
