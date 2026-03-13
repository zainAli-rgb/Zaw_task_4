<?php

namespace App\Console;

use App\Jobs\deleteData;
use App\Jobs\SendEmailsjb;
use App\Models\User;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\dbName::class,
        Commands\databaseCreation::class
    ];
    /**
     * Define the application's command schedule.
     */
    protected function schedule(
        Schedule $schedule
    ): void {
        $schedule->call(function () {
            dispatch(new deleteData());
        })->everyMinute();

    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
