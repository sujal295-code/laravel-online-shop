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
        // Example: Run the "emails:send-daily" command every day at 8 AM
        // $schedule->command('emails:send-daily')->dailyAt('08:00');

        // Example: Run a closure every hour
        // $schedule->call(function () {
        //     // Task logic here
        // })->hourly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        // Automatically load custom commands from app/Console/Commands
        $this->load(__DIR__ . '/Commands');

        // Load console route commands from routes/console.php
        require base_path('routes/console.php');
    }
}
