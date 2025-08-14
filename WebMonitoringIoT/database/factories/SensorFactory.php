<?php

namespace Database\Factories;

use App\Models\Pengguna; // Menggunakan model Pengguna
use App\Models\Sensor;
use Illuminate\Database\Eloquent\Factories\Factory;

class SensorFactory extends Factory
{
    protected $model = Sensor::class;

    public function definition()
    {
        return [
            'temperature' => $this->faker->randomFloat(2, 20, 100), // Suhu dalam rentang 20-100
            'gas' => $this->faker->randomFloat(2, 100, 400),       // Gas dalam rentang 100-400
            'flame' => $this->faker->randomFloat(2, 0, 1023),      // Flame dalam rentang 0-1023
            'wifi_status' => $this->faker->randomElement(['online', 'offline']),
        ];
    }
}
