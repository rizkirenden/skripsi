<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginUserController extends Controller
{
    /**
     * Menampilkan form login (opsional untuk aplikasi berbasis web)
     */
    public function index()
    {
        return view('auth.login'); // Ganti dengan nama view form login jika diperlukan
    }

    /**
     * Menangani proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        // Cari pengguna berdasarkan email
        $pengguna = Pengguna::where('email', $request->email)->first();

        if ($pengguna && Hash::check($request->password, $pengguna->password)) {
            // Login pengguna menggunakan guard default 'web'
            Auth::guard('web')->login($pengguna);

            // Buat token API menggunakan Laravel Sanctum
            $token = $pengguna->createToken('auth_token')->plainTextToken;

            // Return response JSON dengan token dan informasi pengguna
            return response()->json([
                'message' => 'Login berhasil',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $pengguna->id_pengguna,
                    'id_sensor' => $pengguna->id_sensor,
                    'name' => $pengguna->nama_depan . ' ' . $pengguna->nama_belakang,
                    'email' => $pengguna->email,
                ],
            ], 200);
        }

        // Jika login gagal
        return response()->json(['message' => 'Email atau password salah'], 401);
    }

    /**
     * Menangani logout
     */
    public function logout(Request $request)
    {
        // Hapus token aktif (untuk API menggunakan Sanctum)
        if ($request->user() && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        // Logout session (untuk aplikasi berbasis web)
        Auth::guard('web')->logout();

        // Hapus session dan token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Periksa apakah permintaan datang dari aplikasi berbasis web atau API
        if ($request->wantsJson()) {
            // Return response JSON (untuk API)
            return response()->json([
                'message' => 'Logout berhasil',
            ], 200);
        }

        // Redirect ke halaman login (untuk aplikasi berbasis web)
        return redirect()->route('user.login')->with('success', 'Anda telah logout.');
    }
}
