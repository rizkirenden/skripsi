<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use App\Models\Pengguna;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        // Ambil data pengguna yang sedang login berdasarkan username
        $pengguna = Pengguna::where('username', Auth::user()->username)->first();

        if (!$pengguna) {
            abort(404, 'Profile tidak ditemukan.');
        }

        return view('profile.edit', [
            'pengguna' => $pengguna,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $request->validate([
            'nama_depan' => 'required|string|max:255',
            'nama_belakang' => 'required|string|max:255',
            'email' => 'required|email|unique:penggunas,email,' . Auth::user()->id_pengguna . ',id_pengguna',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Ambil pengguna yang sedang login
        $pengguna = Pengguna::where('username', Auth::user()->username)->first();

        if (!$pengguna) {
            abort(404, 'Profile tidak ditemukan.');
        }

        // Update data pengguna
        $pengguna->nama_depan = $request->nama_depan;
        $pengguna->nama_belakang = $request->nama_belakang;
        $pengguna->email = $request->email;

        if ($request->filled('password')) {
            $pengguna->password = bcrypt($request->password);
        }

        $pengguna->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        // Ambil pengguna yang sedang login
        $pengguna = Pengguna::where('username', Auth::user()->username)->first();

        if (!$pengguna) {
            abort(404, 'Profile tidak ditemukan.');
        }

        Auth::logout();

        // Hapus data pengguna
        $pengguna->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
