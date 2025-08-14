<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminLogin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins'; // Nama tabel yang benar
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = ['nama_depan', 'nama_belakang', 'no_telp', 'username', 'password'];
    protected $hidden = ['password', 'remember_token'];
}
