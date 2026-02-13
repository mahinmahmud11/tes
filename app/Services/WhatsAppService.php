<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function __construct(
        protected string $driver,
        protected array $config
    ) {}

    /**
     * Kirim pesan WhatsApp. Nomor dinormalisasi ke format internasional (62xxx).
     */
    public function send(string $phone, string $message): bool
    {
        if (empty(trim($phone))) {
            return false;
        }

        $phone = $this->normalizePhone($phone);

        return match ($this->driver) {
            'fonnte' => $this->sendViaFonnte($phone, $message),
            'twilio' => $this->sendViaTwilio($phone, $message),
            default => false,
        };
    }

    protected function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }
        return $phone;
    }

    protected function sendViaFonnte(string $phone, string $message): bool
    {
        $url = $this->config['url'] ?? config('whatsapp.fonnte.url');
        $token = $this->config['token'] ?? config('whatsapp.fonnte.token');

        if (empty($token)) {
            Log::warning('WhatsApp Fonnte: token tidak di-set');
            return false;
        }

        try {
            $response = Http::asForm()
                ->withHeaders(['Authorization' => $token])
                ->post($url, [
                    'target' => $phone,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                return true;
            }
            Log::warning('WhatsApp Fonnte gagal', ['status' => $response->status(), 'body' => $response->body()]);
            return false;
        } catch (\Throwable $e) {
            Log::error('WhatsApp Fonnte exception', ['message' => $e->getMessage()]);
            return false;
        }
    }

    protected function sendViaTwilio(string $phone, string $message): bool
    {
        $sid = $this->config['sid'] ?? config('whatsapp.twilio.sid');
        $token = $this->config['token'] ?? config('whatsapp.twilio.token');
        $from = $this->config['from'] ?? config('whatsapp.twilio.from');

        if (empty($sid) || empty($token) || empty($from)) {
            Log::warning('WhatsApp Twilio: sid/token/from tidak lengkap');
            return false;
        }

        try {
            $response = Http::withBasicAuth($sid, $token)
                ->asForm()
                ->post(
                    "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json",
                    [
                        'To' => 'whatsapp:' . $phone,
                        'From' => $from,
                        'Body' => $message,
                    ]
                );

            if ($response->successful()) {
                return true;
            }
            Log::warning('WhatsApp Twilio gagal', ['status' => $response->status(), 'body' => $response->body()]);
            return false;
        } catch (\Throwable $e) {
            Log::error('WhatsApp Twilio exception', ['message' => $e->getMessage()]);
            return false;
        }
    }

    public static function isEnabled(): bool
    {
        return config('whatsapp.enabled', false)
            && !empty(config('whatsapp.driver'));
    }
}
