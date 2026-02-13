<?php

return [
    'auto_assign_tickets' => env('TICKET_AUTO_ASSIGN', false),

    // Reminder SLA: jam sebelum due untuk kirim reminder (cron + queue)
    'reminder_hours_before' => (int) env('SLA_REMINDER_HOURS_BEFORE', 2),

    // Export jadwal: laporan harian/mingguan ke email
    'scheduled_report' => [
        'enabled' => env('SCHEDULED_REPORT_ENABLED', false),
        'daily_enabled' => env('SCHEDULED_REPORT_DAILY', true),
        'weekly_enabled' => env('SCHEDULED_REPORT_WEEKLY', true),
        'weekly_day' => (int) env('SCHEDULED_REPORT_WEEKLY_DAY', 1), // 1 = Monday
        'format' => env('SCHEDULED_REPORT_FORMAT', 'excel'), // excel | pdf
        'recipients' => env('SCHEDULED_REPORT_RECIPIENTS', 'admins'), // 'admins' or comma-separated emails
    ],
];
