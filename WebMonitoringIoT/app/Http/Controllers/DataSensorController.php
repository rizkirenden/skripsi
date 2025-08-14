<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Sensor;

class DataSensorController extends Controller
{
    public function index()
    {
        $sensors = Sensor::with('pengguna')
            ->whereNotNull('id_pengguna')
            ->paginate(20);

        return view('admin.datasensor', compact('sensors'));
    }

    public function getAllSensorData()
    {
        $sensorsData = Sensor::with('pengguna')
            ->get()
            ->map(function ($sensor) {
                return [
                    'id_sensor' => $sensor->id,
                    'nama_depan' => optional($sensor->pengguna)->nama_depan,
                    'nama_belakang' => optional($sensor->pengguna)->nama_belakang,
                    'alamat' => optional($sensor->pengguna)->alamat,
                    'latitude' => optional($sensor->pengguna)->latitude,
                    'longitude' => optional($sensor->pengguna)->longitude,
                    'tanggal_lahir' => optional($sensor->pengguna)->tanggal_lahir,
                    'temperature' => $sensor->temperature,
                    'gas' => $sensor->gas,
                    'flame' => $sensor->flame,
                    'wifi_status' => $sensor->wifi_status,
                ];
            });

        return response()->json(['data' => $sensorsData], 200);
    }


    public function cetakPDFsensors()
    {

        $sensors = Sensor::whereNotNull('id_pengguna')
            ->with('pengguna') // Pastikan memuat relasi pengguna
            ->get()
            ->map(function ($sensor) {
                return [
                    'id_sensor' => $sensor->id,
                    'nama_depan' => $sensor->pengguna->nama_depan ?? '',
                    'nama_belakang' => $sensor->pengguna->nama_belakang ?? '',
                    'alamat' => $sensor->pengguna->alamat ?? '',
                    'latitude' => $sensor->pengguna->latitude ?? '',
                    'longitude' => $sensor->pengguna->longitude ?? '',
                    'tanggal_lahir' => $sensor->pengguna->tanggal_lahir ?? '',
                    'flame' => $sensor->flame,
                    'gas' => $sensor->gas,
                    'temperature' => $sensor->temperature,
                    'wifi_status' => $sensor->wifi_status,
                ];
            });

        $pdf = Pdf::loadView('admin.datasensor_pdf', compact('sensors'));

        return $pdf->download('data_sensor.pdf');
    }
}
