<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use Illuminate\Console\Command;

class CheckSlaOverdue extends Command
{
    protected $signature = 'tickets:check-sla';
    protected $description = 'Check and update overdue tickets based on SLA';

    public function handle(): void
    {
        $this->info('Checking SLA overdue tickets...');

        $tickets = Ticket::whereIn('status', ['open', 'in_progress'])
            ->where('is_overdue', false)
            ->get();

        $overdueCount = 0;

        foreach ($tickets as $ticket) {
            $ticket->checkSlaOverdue();
            
            if ($ticket->is_overdue) {
                $overdueCount++;
                $this->info("Ticket {$ticket->ticket_number} is now overdue");
            }
        }

        $this->info("Checked {$tickets->count()} tickets. Found {$overdueCount} overdue tickets.");
    }
}
