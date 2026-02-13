<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    protected array $templates = [
        [
            'slug' => 'email_new_ticket',
            'name' => 'Email - Tiket Baru',
            'channel' => 'email',
            'subject' => '[{{app_name}}] Tiket baru: {{ticket_number}}',
            'body' => "Halo, {{user_name}}!\n\n{{message}}\n\nTiket: {{ticket_number}} - {{ticket_subject}}\n\nTerima kasih telah menggunakan layanan helpdesk kami.",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'email_assigned',
            'name' => 'Email - Tiket Di-assign',
            'channel' => 'email',
            'subject' => '[{{app_name}}] Tiket {{ticket_number}} di-assign',
            'body' => "Halo, {{user_name}}!\n\n{{message}}\n\nTiket: {{ticket_number}} - {{ticket_subject}}\n\nTerima kasih.",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'email_status_changed',
            'name' => 'Email - Status Tiket Berubah',
            'channel' => 'email',
            'subject' => '[{{app_name}}] Status tiket {{ticket_number}} berubah',
            'body' => "Halo, {{user_name}}!\n\n{{message}}\n\nTiket: {{ticket_number}} - {{ticket_subject}}\n\nTerima kasih.",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'email_reopened',
            'name' => 'Email - Tiket Dibuka Kembali',
            'channel' => 'email',
            'subject' => '[{{app_name}}] Tiket {{ticket_number}} dibuka kembali',
            'body' => "Halo, {{user_name}}!\n\n{{message}}\n\nTiket: {{ticket_number}} - {{ticket_subject}}\n\nTerima kasih.",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'email_closed',
            'name' => 'Email - Tiket Ditutup',
            'channel' => 'email',
            'subject' => '[{{app_name}}] Tiket {{ticket_number}} ditutup',
            'body' => "Halo, {{user_name}}!\n\n{{message}}\n\nTiket: {{ticket_number}} - {{ticket_subject}}\n\nTerima kasih.",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'email_chat_message',
            'name' => 'Email - Pesan Baru di Tiket',
            'channel' => 'email',
            'subject' => '[{{app_name}}] Pesan baru di tiket {{ticket_number}}',
            'body' => "Halo, {{user_name}}!\n\n{{message}}\n\nTiket: {{ticket_number}} - {{ticket_subject}}\n\nTerima kasih.",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'whatsapp_new_ticket',
            'name' => 'WhatsApp - Tiket Baru',
            'channel' => 'whatsapp',
            'subject' => null,
            'body' => "[{{app_name}}] {{message}}\nTiket: {{ticket_number}}\nLink: {{url}}",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'whatsapp_assigned',
            'name' => 'WhatsApp - Tiket Di-assign',
            'channel' => 'whatsapp',
            'subject' => null,
            'body' => "[{{app_name}}] {{message}}\nTiket: {{ticket_number}}\nLink: {{url}}",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'whatsapp_status_changed',
            'name' => 'WhatsApp - Status Tiket Berubah',
            'channel' => 'whatsapp',
            'subject' => null,
            'body' => "[{{app_name}}] {{message}}\nTiket: {{ticket_number}}\nLink: {{url}}",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'whatsapp_reopened',
            'name' => 'WhatsApp - Tiket Dibuka Kembali',
            'channel' => 'whatsapp',
            'subject' => null,
            'body' => "[{{app_name}}] {{message}}\nTiket: {{ticket_number}}\nLink: {{url}}",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'whatsapp_closed',
            'name' => 'WhatsApp - Tiket Ditutup',
            'channel' => 'whatsapp',
            'subject' => null,
            'body' => "[{{app_name}}] {{message}}\nTiket: {{ticket_number}}\nLink: {{url}}",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
        [
            'slug' => 'whatsapp_chat_message',
            'name' => 'WhatsApp - Pesan Baru di Tiket',
            'channel' => 'whatsapp',
            'subject' => null,
            'body' => "[{{app_name}}] {{message}}\nTiket: {{ticket_number}}\nLink: {{url}}",
            'variables_help' => 'app_name, user_name, ticket_number, ticket_subject, message, url',
        ],
    ];

    public function run(): void
    {
        foreach ($this->templates as $t) {
            NotificationTemplate::updateOrCreate(
                ['slug' => $t['slug']],
                array_merge($t, ['is_active' => true])
            );
        }
    }
}
