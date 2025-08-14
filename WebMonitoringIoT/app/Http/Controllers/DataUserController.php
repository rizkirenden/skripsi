<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Sensor;
use App\Models\Pengguna;
use Exception;
use Illuminate\Support\Facades\Validator;

class DataUserController extends Controller
{
    // Menampilkan daftar data pengguna
    public function index()
    {
        // Ambil data pengguna dengan join ke tabel sensors
        $users = Pengguna::join('sensors', 'penggunas.id_sensor', '=', 'sensors.id')
            ->select(
                'penggunas.*', // Semua kolom dari tabel penggunas
                'sensors.wifi_status', // Kolom wifi_status dari tabel sensors
                'sensors.temperature' // Tambahan jika diperlukan
            )
            ->paginate(20);

        return view('admin.datauser', compact('users'));
    }


    // API untuk mengambil data pengguna
    public function getUserData()
    {
        // Mengambil data pengguna dan informasi terkait dari tabel sensors
        $users = Pengguna::join('sensors', 'penggunas.id_sensor', '=', 'sensors.id')
            ->select(
                'penggunas.id_pengguna',
                'penggunas.nama_depan',
                'penggunas.nama_belakang',
                'penggunas.alamat',
                'penggunas.latitude',
                'penggunas.longitude',
                'penggunas.tanggal_lahir',
                'penggunas.no_telp',
                'sensors.temperature',
                'sensors.gas',
                'sensors.flame',
                'sensors.wifi_status'
            )
            ->get();

        return response()->json($users);
    }

    // Form untuk edit data pengguna
    public function editForm($id)
    {
        $user = Pengguna::join('sensors', 'penggunas.id_sensor', '=', 'sensors.id')
            ->where('penggunas.id_pengguna', $id)
            ->select(
                'penggunas.*',
                'sensors.wifi_status',
                'sensors.temperature',
                'sensors.gas',
                'sensors.flame'
            )
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan');
        }

        return view('admin.edituser', compact('user'));
    }


    // API untuk edit data pengguna
    public function editUser($id)
    {
        // Temukan pengguna berdasarkan ID
        $pengguna = Pengguna::with('sensor')->find($id);
        if (!$pengguna) {
            return response()->json(['message' => 'Pengguna tidak ditemukan'], 404);
        }

        // Return data dalam format JSON
        return response()->json([
            'id_pengguna' => $pengguna->id_pengguna,
            'nama_depan' => $pengguna->nama_depan,
            'nama_belakang' => $pengguna->nama_belakang,
            'alamat' => $pengguna->alamat,
            'latitude' => $pengguna->latitude,
            'longitude' => $pengguna->longitude,
            'no_telp' => $pengguna->no_telp,
            'tanggal_lahir' => $pengguna->tanggal_lahir
        ]);
    }




    public function updateUser(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_depan' => 'required|string|max:255',
            'nama_belakang' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'no_telp' => 'required|string|max:15',
            'tanggal_lahir' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $pengguna = Pengguna::find($id);
        if (!$pengguna) {
            return response()->json(['message' => 'Pengguna tidak ditemukan'], 404);
        }

        $pengguna->update($request->all());

        return response()->json(['message' => 'Data pengguna berhasil diperbarui'], 200);
    }




    // API untuk delete pengguna
    public function deleteUser($id)
    {
        $pengguna = Pengguna::find($id);
        if (!$pengguna) {
            return response()->json(['message' => 'Pengguna tidak ditemukan'], 404);
        }

        // Hapus sensor terkait jika ada
        if ($pengguna->id_sensor) {
            $sensor = Sensor::find($pengguna->id_sensor);
            if ($sensor) {
                $sensor->delete();
            }
        }

        // Hapus pengguna
        $pengguna->delete();

        return response()->json(['message' => 'Pengguna berhasil dihapus'], 200);
    }



    // Export data pengguna ke PDF
    public function cetakPDFusers()
    {
        $users = Pengguna::join('sensors', 'penggunas.id_sensor', '=', 'sensors.id')
            ->select(
                'penggunas.id_pengguna',
                'penggunas.nama_depan',
                'penggunas.nama_belakang',
                'penggunas.alamat',
                'penggunas.latitude',
                'penggunas.longitude',
                'penggunas.tanggal_lahir',
                'penggunas.no_telp',
                'sensors.temperature',
                'sensors.wifi_status'
            )
            ->get();

        $pdf = Pdf::loadView('admin.datauser_pdf', compact('users'));

        return $pdf->download('data_pengguna.pdf');
    }
}
