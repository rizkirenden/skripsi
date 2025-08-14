<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenggunasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sensorIds = DB::table('sensors')->pluck('id')->toArray(); // Ambil semua ID sensor

        if (empty($sensorIds)) {
            $this->command->warn('No sensors found. Skipping Penggunas seeder.');
            return; // Jika tidak ada sensor, hentikan proses seeder
        }

        foreach ($sensorIds as $sensorId) {
            DB::table('penggunas')->insert([
                'id_sensor' => $sensorId, // Gunakan ID sensor yang valid
                'nama_depan' => fake()->firstName(),
                'nama_belakang' => fake()->lastName(),
                'tempat_lahir' => fake()->city(),
                'tanggal_lahir' => fake()->date(),
                'alamat' => fake()->address(),
                'latitude' => fake()->latitude(),
                'longitude' => fake()->longitude(),
                'no_telp' => fake()->phoneNumber(),
                'username' => fake()->userName(),
                'email' => fake()->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
