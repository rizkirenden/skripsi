<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengguna;
use App\Models\Sensor;

class ProfileUserController extends Controller
{
    public function show(Request $request)
    {
        // Mendapatkan pengguna yang sedang login
        $user = Auth::user();

        // Mencari data pengguna berdasarkan `username` dari user yang sedang login
        $profile = Pengguna::join('sensors', 'penggunas.id_sensor', '=', 'sensors.id') // Join dengan tabel sensors
            ->where('penggunas.username', $user->username) // Cocokkan username pengguna dengan user yang sedang login
            ->select(
                'penggunas.*',
                'sensors.temperature',
                'sensors.gas',
                'sensors.flame',
                'sensors.wifi_status'
            )
            ->first();

        // Memastikan data pengguna ditemukan
        if (!$profile) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Profile tidak ditemukan.'], 404);
            } else {
                return redirect()->back()->with('error', 'Profile tidak ditemukan.');
            }
        }

        // Mengirimkan data profile dalam bentuk JSON atau ke view
        if ($request->wantsJson()) {
            return response()->json([
                'profile' => $profile
            ], 200);
        } else {
            return view('user.profile', compact('profile'));
        }
    }
}
