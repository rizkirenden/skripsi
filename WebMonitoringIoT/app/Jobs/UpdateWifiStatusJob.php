<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateWifiStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $sensorId;

    /**
     * Create a new job instance.
     *
     * @param int $sensorId
     */
    public function __construct($sensorId)
    {
        $this->sensorId = $sensorId;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $sensor = DB::table('sensors')->where('id', $this->sensorId)->first();

        if ($sensor) {
            $lastUpdated = strtotime($sensor->updated_at);
            $currentTime = time();

            // Periksa apakah lebih dari 5 menit sejak pembaruan terakhir
            if (($currentTime - $lastUpdated) >= 300) {
                DB::table('sensors')
                    ->where('id', $this->sensorId)
                    ->update(['wifi_status' => 'offline']);

                Log::info("Sensor ID {$this->sensorId} set to offline due to inactivity.");
            }
        }
    }
}
