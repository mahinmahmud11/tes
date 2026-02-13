<?php

return [
    'enabled' => env('WHATSAPP_ENABLED', false),

    /*
    | Driver: fonnte (Fonnte.com), twilio (Twilio WhatsApp), atau null untuk non-aktif
    */
    'driver' => env('WHATSAPP_DRIVER', 'fonnte'),

    'fonnte' => [
        'url' => env('WHATSAPP_FONNTE_URL', 'https://api.fonnte.com/send'),
        'token' => env('WHATSAPP_FONNTE_TOKEN'),
    ],

    'twilio' => [
        'sid' => env('WHATSAPP_TWILIO_SID'),
        'token' => env('WHATSAPP_TWILIO_TOKEN'),
        'from' => env('WHATSAPP_TWILIO_FROM'), // Nomor WhatsApp Business format: whatsapp:+14155238886
    ],
];
