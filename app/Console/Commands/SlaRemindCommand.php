<?php

namespace App\Console\Commands;

use App\Jobs\SendSlaReminderJob;
use App\Models\SlaReminderLog;
use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SlaRemindCommand extends Command
{
    protected $signature = 'sla:remind';
    protected $description = 'Kirim reminder SLA sebelum response/resolution due (cron + queue)';

    public function handle(): int
    {
        $hours = config('helpdesk.reminder_hours_before', 2);
        $from = now();
        $to = now()->addHours($hours);

        $responseDue = Ticket::whereIn('status', ['open', 'in_progress'])
            ->whereNotNull('response_due_at')
            ->whereBetween('response_due_at', [$from, $to])
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('sla_reminder_log')
                    ->whereColumn('sla_reminder_log.ticket_id', 'tickets.id')
                    ->where('sla_reminder_log.type', 'response');
            })
            ->get();

        $resolutionDue = Ticket::whereIn('status', ['open', 'in_progress'])
            ->whereNotNull('resolution_due_at')
            ->whereBetween('resolution_due_at', [$from, $to])
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('sla_reminder_log')
                    ->whereColumn('sla_reminder_log.ticket_id', 'tickets.id')
                    ->where('sla_reminder_log.type', 'resolution');
            })
            ->get();

        $dispatched = 0;

        foreach ($responseDue as $ticket) {
            SlaReminderLog::create([
                'ticket_id' => $ticket->id,
                'type' => 'response',
                'sent_at' => now(),
            ]);
            SendSlaReminderJob::dispatch($ticket, 'response');
            $dispatched++;
        }

        foreach ($resolutionDue as $ticket) {
            SlaReminderLog::create([
                'ticket_id' => $ticket->id,
                'type' => 'resolution',
                'sent_at' => now(),
            ]);
            SendSlaReminderJob::dispatch($ticket, 'resolution');
            $dispatched++;
        }

        $this->info("SLA reminder: {$responseDue->count()} response due, {$resolutionDue->count()} resolution due. Dispatched {$dispatched} jobs.");

        return self::SUCCESS;
    }
}
