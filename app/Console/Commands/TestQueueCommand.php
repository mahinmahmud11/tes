<?php

namespace App\Console\Commands;

use App\Jobs\TestQueueJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class TestQueueCommand extends Command
{
    protected $signature = 'queue:test';
    protected $description = 'Test queue: dispatch a job and run worker once to verify queue works';

    public function handle(): int
    {
        $this->info('Checking queue connection...');
        $connection = config('queue.default');
        if ($connection === 'sync') {
            $this->warn('QUEUE_CONNECTION is "sync". Jobs run immediately, no worker needed.');
            $this->info('To use queue worker, set QUEUE_CONNECTION=database in .env');
            return self::SUCCESS;
        }

        $this->info('Dispatching test job...');
        TestQueueJob::dispatch();
        $pending = DB::table('jobs')->count();
        $this->info("Jobs in queue: {$pending}");

        $this->info('Running queue:work --once...');
        Artisan::call('queue:work', ['--once' => true]);
        $this->line(Artisan::output());

        $after = DB::table('jobs')->count();
        if ($after < $pending) {
            $this->info('Queue worker ran successfully. Check storage/logs/laravel.log for "Queue worker OK".');
            return self::SUCCESS;
        }

        $this->warn('Job may still be in queue. Run: php artisan queue:work --once');
        return self::SUCCESS;
    }
}
