<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SensorController extends Controller
{
    public function getSensorStatus($sensorId)
    {
        // Ambil data sensor berdasarkan ID
        $sensor = DB::table('sensors')->where('id', $sensorId)->first();

        // Pengecekan jika data sensor tidak ditemukan
        if (!$sensor) {
            return response()->json(['error' => 'Sensor tidak ditemukan'], 404);
        }

        // Mengembalikan status dalam bentuk JSON
        return response()->json([
            'temperature' => $sensor->temperature . '°C',
            'gas' => $sensor->gas > 50 ? 'Ada Gas' : 'Aman',
            'flame' => $sensor->flame > 100 ? 'Aman' : 'Ada Api',
            'wifi_status' => $sensor->wifi_status,
        ]);
    }

    public function getUserSensorStatus($penggunaId)
    {
        // Cari pengguna dan sensor yang terkait
        $pengguna = DB::table('penggunas')
            ->join('sensors', 'penggunas.id_sensor', '=', 'sensors.id')
            ->where('penggunas.id_pengguna', $penggunaId)
            ->select('sensors.temperature', 'sensors.gas', 'sensors.flame', 'sensors.wifi_status')
            ->first();

        // Pengecekan jika sensor tidak ditemukan
        if (!$pengguna) {
            return response()->json(['error' => 'Sensor tidak ditemukan untuk pengguna dengan ID ' . $penggunaId], 404);
        }

        // Mengembalikan data sensor dalam bentuk JSON
        return response()->json([
            'temperature' => $pengguna->temperature . '°C',
            'gas' => $pengguna->gas > 50 ? 'Ada Gas' : 'Aman',
            'flame' => $pengguna->flame > 100 ? 'Aman' : 'Ada Api',
            'wifi_status' => $pengguna->wifi_status,
        ]);
    }

    public function getSensorIdForLoggedUser()
    {
        // Ambil pengguna yang sedang login
        $pengguna = DB::table('penggunas')->where('username', Auth::user()->username)->first();

        // Pengecekan jika pengguna tidak memiliki sensor yang terkait
        if (!$pengguna || !$pengguna->id_sensor) {
            return response()->json(['error' => 'Sensor tidak ditemukan untuk pengguna ini'], 404);
        }

        return response()->json(['sensor_id' => $pengguna->id_sensor]);
    }
}
