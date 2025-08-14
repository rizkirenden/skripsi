<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable; // Gunakan User sebagai Authenticatable
use Illuminate\Support\Facades\Hash;

class Pengguna extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

    // Tabel yang digunakan oleh model ini
    protected $table = 'penggunas';
    protected $primaryKey = 'id_pengguna';
    public $incrementing = true;
    public $timestamps = true;

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'id_sensor',
        'nama_depan',
        'nama_belakang',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'latitude',
        'longitude',
        'no_telp',
        'username',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
    ];

    // Kolom yang disembunyikan saat serialisasi model
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting kolom
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi dengan model Sensor
    public function sensor()
    {
        return $this->belongsTo(Sensor::class, 'id_sensor', 'id');
    }

    // Fungsi untuk mencari pengguna berdasarkan email (opsional)
    public static function findByEmail($email)
    {
        return self::where('email', $email)->first();
    }

    // Fungsi untuk mengecek autentikasi (opsional)
    public function isAuthenticated($password)
    {
        return Hash::check($password, $this->password);
    }
}
