<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Reminder SLA: jalankan setiap 30 menit, dispatch job ke queue
Schedule::command('sla:remind')->everyThirtyMinutes();

// Export jadwal: laporan harian/mingguan ke email (jika SCHEDULED_REPORT_ENABLED=true)
Schedule::command('report:send-scheduled')->dailyAt('07:00');
