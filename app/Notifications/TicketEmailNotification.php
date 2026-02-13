<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Services\NotificationTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $type,
        public Ticket $ticket,
        public string $message,
        public ?int $relatedId = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('tickets.show', $this->ticket->id);
        $appName = config('app.name', 'Helpzen Helpdesk');

        $slug = NotificationTemplateService::slug('email', $this->type);
        $rendered = NotificationTemplateService::render($slug, [
            'app_name' => $appName,
            'user_name' => $notifiable->name,
            'ticket_number' => $this->ticket->ticket_number,
            'ticket_subject' => $this->ticket->subject,
            'message' => $this->message,
            'url' => $url,
        ]);

        if ($rendered) {
            $subject = $rendered['subject'] ?? "[{$appName}] Update tiket {$this->ticket->ticket_number}";
            $mail = (new MailMessage)->subject($subject);
            $lines = array_filter(explode("\n", $rendered['body']));
            foreach ($lines as $line) {
                $mail->line(trim($line));
            }
            $mail->action('Lihat Tiket', $url);
            return $mail;
        }

        $subject = match ($this->type) {
            'new_ticket' => "[{$appName}] Tiket baru: {$this->ticket->ticket_number}",
            'assigned' => "[{$appName}] Tiket {$this->ticket->ticket_number} di-assign",
            'status_changed' => "[{$appName}] Status tiket {$this->ticket->ticket_number} berubah",
            'reopened' => "[{$appName}] Tiket {$this->ticket->ticket_number} dibuka kembali",
            'closed' => "[{$appName}] Tiket {$this->ticket->ticket_number} ditutup",
            'chat_message' => "[{$appName}] Pesan baru di tiket {$this->ticket->ticket_number}",
            'sla_reminder_response' => "[{$appName}] Reminder: Response due tiket {$this->ticket->ticket_number}",
            'sla_reminder_resolution' => "[{$appName}] Reminder: Resolution due tiket {$this->ticket->ticket_number}",
            default => "[{$appName}] Update tiket {$this->ticket->ticket_number}",
        };

        return (new MailMessage)
            ->subject($subject)
            ->greeting("Halo, {$notifiable->name}!")
            ->line($this->message)
            ->line("Tiket: {$this->ticket->ticket_number} - {$this->ticket->subject}")
            ->action('Lihat Tiket', $url)
            ->line('Terima kasih telah menggunakan layanan helpdesk kami.');
    }
}
