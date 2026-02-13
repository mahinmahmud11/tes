<?php

namespace App\Console\Commands;

use App\Jobs\SendScheduledReportJob;
use Illuminate\Console\Command;

class SendScheduledReportCommand extends Command
{
    protected $signature = 'report:send-scheduled
                            {--daily : Kirim laporan harian saja (kemarin)}
                            {--weekly : Kirim laporan mingguan saja (7 hari terakhir)}';

    protected $description = 'Kirim laporan terjadwal (harian/mingguan) ke email penerima yang dikonfigurasi.';

    public function handle(): int
    {
        $config = config('helpdesk.scheduled_report', []);
        if (empty($config['enabled'])) {
            $this->info('Export jadwal dinonaktifkan (SCHEDULED_REPORT_ENABLED=false).');
            return self::SUCCESS;
        }

        $runDaily = $this->option('daily') ?: ($config['daily_enabled'] ?? true);
        $runWeekly = $this->option('weekly') ?: ($config['weekly_enabled'] ?? true);

        $weeklyDay = (int) ($config['weekly_day'] ?? 1); // 1 = Monday
        $todayIsWeeklyDay = (int) now()->format('N') === $weeklyDay;

        $sent = 0;

        if ($runDaily) {
            $dateFrom = now()->subDay()->format('Y-m-d');
            $dateTo = $dateFrom;
            SendScheduledReportJob::dispatch('daily', $dateFrom, $dateTo);
            $this->info("Dispatched laporan harian: {$dateFrom}");
            $sent++;
        }

        if ($runWeekly && ($todayIsWeeklyDay || $this->option('weekly'))) {
            $dateTo = now()->subDay()->format('Y-m-d');
            $dateFrom = now()->subDays(7)->format('Y-m-d');
            SendScheduledReportJob::dispatch('weekly', $dateFrom, $dateTo);
            $this->info("Dispatched laporan mingguan: {$dateFrom} s/d {$dateTo}");
            $sent++;
        }

        if ($sent === 0 && !$this->option('daily') && !$this->option('weekly')) {
            $this->info('Tidak ada laporan yang dijadwalkan untuk hari ini (mingguan hanya dikirim pada hari yang dikonfigurasi).');
        }

        return self::SUCCESS;
    }
}
