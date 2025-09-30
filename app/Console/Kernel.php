<?php
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */

    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('orders:check-proximity')->everyMinute();
        $schedule->job(new \App\Jobs\CheckEtaJob)->everyMinute();
        $schedule->command('orders:check-eta')->everyMinute();
        $schedule->command('shops:notify-expiring')->dailyAt('08:00');
    }
    // ...

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
