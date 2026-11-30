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
        // Auto-generate kegiatan rutin H-2 jam 00:00
        $schedule->job(\App\Jobs\GenerateJadwalRutinJob::class)
            ->dailyAt('00:00')
            ->name('generate-rutin-h2')
            ->withoutOverlapping();

        // Auto-update status kegiatan setiap 5 menit
        $schedule->job(\App\Jobs\UpdateKegiatanStatusJob::class)
            ->everyFiveMinutes()
            ->name('update-kegiatan-status')
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
