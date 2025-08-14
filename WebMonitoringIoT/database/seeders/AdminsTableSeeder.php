<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admins')->insert([
            'nama_depan' => 'rizki',
            'nama_belakang' => 'renden',
            'no_telp' => '082196230006',
            'username' => 'admin',
            'password' => Hash::make('admin')
        ]);
    }
}
