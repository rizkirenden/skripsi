<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            $expiredTime = now()->subMinutes(5);

            // Update sensor dengan status offline
            DB::table('sensors')
                ->where('updated_at', '<', $expiredTime)
                ->update(['wifi_status' => 'offline']);

            // Logging untuk debugging
            $affectedRows = DB::table('sensors')
                ->where('updated_at', '<', $expiredTime)
                ->count();
            Log::info("Updated $affectedRows sensors to offline status.");
        })->everyFiveMinutes();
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
