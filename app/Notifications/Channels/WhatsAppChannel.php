<?php

namespace App\Notifications\Channels;

use App\Services\WhatsAppService;
use Illuminate\Notifications\Notification;

class WhatsAppChannel
{
    public function __construct(
        protected WhatsAppService $whatsapp
    ) {}

    /**
     * Kirim notifikasi ke WhatsApp.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        $phone = $notifiable->routeNotificationFor('whatsapp');
        if (empty($phone)) {
            return;
        }

        $message = $notification->toWhatsApp($notifiable);
        if (empty(trim($message))) {
            return;
        }

        $this->whatsapp->send($phone, $message);
    }
}
