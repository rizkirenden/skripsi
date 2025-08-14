<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Sensor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterUserController extends Controller
{
    // Menampilkan formulir pendaftaran pengguna
    public function index()
    {
        return view('admin.registeruser');
    }

    // Menyimpan pengguna baru atau menghubungkan ke pengguna yang sudah ada
    public function store(Request $request)
    {
        $request->validate([
            'id_sensor' => 'required|exists:sensors,id|unique:penggunas,id_sensor', // Pastikan sensor ada dan belum terhubung
            'nama_depan' => 'required|string|max:255',
            'nama_belakang' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'no_telp' => 'required|string|max:20',
            'username' => 'required|string|max:255|unique:penggunas',
            'password' => 'required|string|min:8|confirmed',
            'email' => 'required|email|max:255|unique:penggunas',
        ]);

        DB::transaction(function () use ($request) {
            // Buat pengguna baru
            $pengguna = Pengguna::create([
                'id_sensor' => $request->id_sensor,
                'nama_depan' => $request->nama_depan,
                'nama_belakang' => $request->nama_belakang,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'no_telp' => $request->no_telp,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->input('password')),
            ]);

            // Perbarui data sensor agar terhubung dengan pengguna baru
            Sensor::where('id', $request->id_sensor)->update([
                'id_pengguna' => $pengguna->id_pengguna, // Hubungkan sensor dengan pengguna
            ]);
        });

        return redirect()->route('admin.registeruser')->with('success', 'Pendaftaran berhasil.');
    }
}
