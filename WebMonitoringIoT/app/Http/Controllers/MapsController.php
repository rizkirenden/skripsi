<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MapsController extends Controller
{
    /**
     * Menampilkan halaman peta.
     */
    public function index()
    {
        return view('admin.maps');
    }

    /**
     * API untuk mencari lokasi berdasarkan alamat atau koordinat.
     */
    public function searchLocation(Request $request)
    {
        $request->validate([
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $address = $request->input('address');
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        // Jika alamat disediakan
        if ($address) {
            $addressParts = explode(' ', $address); // Pecah alamat menjadi kata-kata
            $query = DB::table('penggunas');

            // Loop untuk menambahkan kondisi pencarian
            foreach ($addressParts as $part) {
                $query->orWhere('alamat', 'like', '%' . $part . '%');
            }

            $locations = $query->get();

            // Jika lokasi ditemukan di database
            if ($locations->isNotEmpty()) {
                return response()->json($locations, 200);
            }

            // Fallback ke OpenStreetMap API
            $response = Http::get('https://nominatim.openstreetmap.org/search', [
                'q' => $address,
                'format' => 'json',
                'limit' => 1,
            ]);

            if ($response->ok() && count($response->json()) > 0) {
                return response()->json($response->json()[0], 200);
            }

            return response()->json(['error' => 'Alamat tidak ditemukan'], 404);
        }

        // Jika koordinat disediakan
        if ($latitude && $longitude) {
            $location = DB::table('penggunas')
                ->where('latitude', $latitude)
                ->where('longitude', $longitude)
                ->first();

            if ($location) {
                return response()->json([
                    'lat' => $location->latitude,
                    'lon' => $location->longitude,
                    'address' => $location->alamat,
                ], 200);
            }

            // Fallback ke OpenStreetMap API
            $response = Http::get('https://nominatim.openstreetmap.org/reverse', [
                'lat' => $latitude,
                'lon' => $longitude,
                'format' => 'json',
            ]);

            if ($response->ok()) {
                return response()->json($response->json(), 200);
            }

            return response()->json(['error' => 'Koordinat tidak ditemukan'], 404);
        }

        // Jika tidak ada input
        return response()->json(['error' => 'Alamat atau Koordinat diperlukan'], 400);
    }
}
