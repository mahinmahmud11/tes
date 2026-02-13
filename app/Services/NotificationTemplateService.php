<?php

namespace App\Services;

use App\Models\NotificationTemplate;

class NotificationTemplateService
{
    /**
     * Render template by slug dengan mengganti placeholder.
     * Placeholder: {{app_name}}, {{user_name}}, {{ticket_number}}, {{ticket_subject}}, {{message}}, {{url}}
     */
    public static function render(string $slug, array $variables = []): ?array
    {
        $template = NotificationTemplate::active()->bySlug($slug)->first();
        if (!$template) {
            return null;
        }

        $defaults = [
            'app_name' => config('app.name', 'Helpzen'),
            'user_name' => '',
            'ticket_number' => '',
            'ticket_subject' => '',
            'message' => '',
            'url' => '',
        ];
        $vars = array_merge($defaults, $variables);

        $replace = static function (string $text) use ($vars): string {
            foreach ($vars as $key => $value) {
                $text = str_replace('{{' . $key . '}}', (string) $value, $text);
            }
            return $text;
        };

        $subject = $template->subject ? $replace($template->subject) : null;
        $body = $replace($template->body);

        return [
            'subject' => $subject,
            'body' => $body,
        ];
    }

    /**
     * Slug untuk template: {channel}_{type}
     */
    public static function slug(string $channel, string $type): string
    {
        return $channel . '_' . $type;
    }
}
