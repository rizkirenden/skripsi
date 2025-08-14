<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckSensorOffline extends Command
{
    protected $signature = 'sensors:check-offline';
    protected $description = 'Check sensors and set wifi_status to offline if no updates for 5 minutes';

    public function handle()
    {
        $sensors = DB::table('sensors')
            ->where('wifi_status', 'online')
            ->get();

        foreach ($sensors as $sensor) {
            $lastUpdated = strtotime($sensor->updated_at);
            $currentTime = time();

            if (($currentTime - $lastUpdated) >= 300) {
                DB::table('sensors')
                    ->where('id', $sensor->id)
                    ->update(['wifi_status' => 'offline']);
            }
        }

        $this->info('Checked and updated sensors offline status.');
    }
}
