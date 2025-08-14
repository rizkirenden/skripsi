<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sensor;
use Illuminate\Support\Facades\DB;

class SensorsTableSeeder extends Seeder
{
    public function run()
    {
        // Membuat 20 pengguna dengan data dummy
        Sensor::factory()->count(20)->create();
    }

    // public function run(): void
    // {
    //     $penggunaIds = DB::table('penggunas')->pluck('id_pengguna')->toArray(); // Ambil semua ID pengguna

    //     foreach ($penggunaIds as $penggunaId) {
    //         DB::table('sensors')->insert([
    //             'pengguna_id' => $penggunaId, // Gunakan ID yang sudah ada
    //             'temperature' => fake()->randomFloat(2, 20, 100),
    //             'gas' => fake()->randomFloat(2, 50, 300),
    //             'flame' => fake()->randomFloat(2, 10, 500),
    //             'wifi_status' => fake()->randomElement(['online', 'offline']),
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);
    //     }
    // }
}
