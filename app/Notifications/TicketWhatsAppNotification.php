<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Services\NotificationTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TicketWhatsAppNotification extends Notification implements ShouldQueue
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
        return ['whatsapp'];
    }

    /**
     * Isi pesan singkat untuk WhatsApp (tanpa HTML, batasi panjang).
     */
    public function toWhatsApp(object $notifiable): string
    {
        $url = route('tickets.show', $this->ticket->id);
        $appName = config('app.name', 'Helpzen');

        $slug = NotificationTemplateService::slug('whatsapp', $this->type);
        $rendered = NotificationTemplateService::render($slug, [
            'app_name' => $appName,
            'user_name' => $notifiable->name,
            'ticket_number' => $this->ticket->ticket_number,
            'ticket_subject' => $this->ticket->subject,
            'message' => $this->message,
            'url' => $url,
        ]);

        if ($rendered && !empty(trim($rendered['body']))) {
            return trim($rendered['body']);
        }

        return "[{$appName}] {$this->message}\nTiket: {$this->ticket->ticket_number}\nLink: {$url}";
    }
}
