<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketEmailNotification;
use App\Notifications\TicketNotification;
use App\Notifications\TicketWhatsAppNotification;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSlaReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public string $type
    ) {}

    public function handle(): void
    {
        if (!in_array($this->type, ['response', 'resolution'])) {
            return;
        }

        $hours = config('helpdesk.reminder_hours_before', 2);
        $typeLabel = $this->type === 'response' ? 'response' : 'resolution';
        $notifType = 'sla_reminder_' . $typeLabel;
        $msg = $this->type === 'response'
            ? "Tiket {$this->ticket->ticket_number} mendekati response due dalam {$hours} jam."
            : "Tiket {$this->ticket->ticket_number} mendekati resolution due dalam {$hours} jam.";

        $ticket = $this->ticket->fresh();
        $ticket->load('user', 'assignedTechnician');

        $recipients = collect();

        if ($ticket->assigned_to) {
            $recipients->push($ticket->assignedTechnician);
        }

        $admins = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))
            ->where('is_active', true)
            ->get();

        $recipients = $recipients->merge($admins)->unique('id');

        foreach ($recipients as $user) {
            if ($user->wantsNotification('in_app')) {
                $user->notify(new TicketNotification($notifType, $ticket, $msg, null));
            }
            if ($user->wantsNotification('email')) {
                $user->notify(new TicketEmailNotification($notifType, $ticket, $msg, null));
            }
            if ($user->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($user->phone)) {
                $user->notify(new TicketWhatsAppNotification($notifType, $ticket, $msg, null));
            }
        }
    }
}
