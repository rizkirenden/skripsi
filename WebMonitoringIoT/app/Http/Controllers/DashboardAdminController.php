<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    public function index()
    {
        // Menghitung total sensor yang memiliki relasi dengan pengguna
        $totalSensors = DB::table('sensors')
            ->join('penggunas', 'sensors.id_pengguna', '=', 'penggunas.id_pengguna') // Menyesuaikan nama kolom relasi
            ->count();

        // Menghitung sensor yang online dan memiliki relasi dengan pengguna
        $onlineSensors = DB::table('sensors')
            ->join('penggunas', 'sensors.id_pengguna', '=', 'penggunas.id_pengguna')
            ->where('sensors.wifi_status', 'online')
            ->count();

        // Menghitung sensor yang offline dan memiliki relasi dengan pengguna
        $offlineSensors = DB::table('sensors')
            ->join('penggunas', 'sensors.id_pengguna', '=', 'penggunas.id_pengguna')
            ->where('sensors.wifi_status', 'offline')
            ->count();

        // Grafik aktivitas sensor online berdasarkan bulan (menggunakan updated_at)
        $sensorActivityData = DB::table('sensors')
            ->join('penggunas', 'sensors.id_pengguna', '=', 'penggunas.id_pengguna')
            ->select(DB::raw('MONTH(sensors.updated_at) as month'), DB::raw('COUNT(*) as activity'))
            ->where('sensors.wifi_status', 'online')
            ->groupBy(DB::raw('MONTH(sensors.updated_at)'))
            ->orderBy('month')
            ->get();

        // Membuat array default untuk semua bulan
        $monthlyActivity = array_fill(0, 12, 0);
        // dd($sensorActivityData);
        // Mengisi data aktivitas berdasarkan bulan
        foreach ($sensorActivityData as $data) {
            $monthlyActivity[$data->month - 1] = (int) $data->activity; // Pastikan tipe data numerik
        }
        return view('admin.dashboard', [
            'totalSensors' => $totalSensors,
            'onlineSensors' => $onlineSensors,
            'offlineSensors' => $offlineSensors,
            'sensorActivity' => $monthlyActivity, // Kirim data ke view dalam format JSON
        ]);
    }
}
