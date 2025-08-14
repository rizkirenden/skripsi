<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'temperature',
        'gas',
        'flame',
        'wifi_status'
    ];

    public function pengguna()
    {
        return $this->hasOne(Pengguna::class, 'id_sensor', 'id');
    }
}
