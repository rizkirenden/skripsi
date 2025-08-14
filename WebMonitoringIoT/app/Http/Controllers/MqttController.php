<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\Exceptions\MqttClientException;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MqttController extends Controller
{
    protected $mqttClient;

    // public function __construct()
    // {
    //     $host = '192.168.1.13'; // Alamat broker MQTT
    //     $port = 1883; // Port MQTT
    //     $clientId = 'mqttx_499c1bd9'; // Client ID unik untuk Laravel

    //     $connectionSettings = (new ConnectionSettings) // koneksi jika mqtt menggunakan username dan password
    //         ->setUsername('admin')
    //         ->setPassword('admin')
    //         ->setKeepAliveInterval(60)
    //         ->setUseTls(false);
    //     // $connectionSettings = (new ConnectionSettings)
    //     //     ->setKeepAliveInterval(60); // Hapus username dan password jika tidak diperlukan

    //     $this->mqttClient = new MqttClient($host, $port, $clientId);
    //     $this->mqttClient->connect($connectionSettings);
    // }

    public function __construct()
    {
        $host = '10.10.99.87'; // Alamat broker MQTT
        $port = 1883; // Port MQTT

        // Membuat clientId yang unik secara dinamis
        $clientId = uniqid('mqtt_client_', true); // Membuat clientId unik secara otomatis

        // Menggunakan pengaturan koneksi dengan username dan password
        $connectionSettings = (new ConnectionSettings)
            ->setUsername('admin')
            ->setPassword('admin')
            ->setKeepAliveInterval(60)
            ->setUseTls(false);

        // Membuat instance klien MQTT
        $this->mqttClient = new MqttClient($host, $port, $clientId);

        // Menghubungkan ke broker menggunakan pengaturan koneksi
        $this->mqttClient->connect($connectionSettings);
    }

    public function connectAndSubscribe()
    {
        try {
            // Subscribe ke topik sensors/suhu
            $this->mqttClient->subscribe('sensors/suhu', function ($topic, $message) {
                $this->handleTemperatureMessage($message);
            }, 0);

            // Subscribe ke topik sensors/gas
            $this->mqttClient->subscribe('sensors/gas', function ($topic, $message) {
                $this->handleGasMessage($message);
            }, 0);

            // Subscribe ke topik sensors/api
            $this->mqttClient->subscribe('sensors/api', function ($topic, $message) {
                $this->handleApiMessage($message);
            }, 0);

            // Jalankan proses penerimaan pesan secara berkelanjutan
            $this->mqttClient->loop(true);
        } catch (MqttClientException $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function publishMessage(Request $request, $id)
    {
        try {
            // Ambil sensor berdasarkan ID dari database
            $sensor = DB::table('sensors')->where('id', $id)->first();

            if (!$sensor) {
                return response()->json(['error' => 'Sensor tidak ditemukan'], 404);
            }

            // Ambil topic dan value dari request body
            $topic = $request->input('topic');
            $value = $request->input('value');

            // Validasi topik yang diizinkan
            if (!in_array($topic, ['sensors/suhu', 'sensors/gas', 'sensors/api'])) {
                return response()->json(['error' => 'Topik tidak valid'], 400);
            }

            // Tentukan field yang akan diupdate berdasarkan topik
            $fieldToUpdate = '';
            switch ($topic) {
                case 'sensors/suhu':
                    $fieldToUpdate = 'temperature';
                    break;
                case 'sensors/gas':
                    $fieldToUpdate = 'gas';
                    break;
                case 'sensors/api':
                    $fieldToUpdate = 'flame';
                    break;
                default:
                    return response()->json(['error' => 'Topik tidak dikenal'], 400);
            }

            // Siapkan payload untuk dikirim ke MQTT broker
            $payload = json_encode([
                'id' => $id,
                'value' => $value
            ]);

            // Publish pesan ke broker
            $this->mqttClient->publish($topic, $payload, 0);
            $this->mqttClient->disconnect();

            // Update nilai di database sesuai topik dan field yang relevan
            DB::update("UPDATE sensors SET $fieldToUpdate = ?, wifi_status = 'online', updated_at = ? WHERE id = ?", [
                $value,
                now(),
                $id
            ]);

            return response()->json(['message' => 'Pesan berhasil dikirim dan database diperbarui'], 200);
        } catch (MqttClientException $e) {
            Log::error('Error publishing message to MQTT broker: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function publishMessageForUser(Request $request)
    {
        try {
            // Ambil user yang sedang login
            $userId = auth()->id(); // Mengambil user_id dari user yang login

            // Cari sensor yang terkait dengan user tersebut
            $sensor = DB::table('sensors')->where('user_id', $userId)->first();

            if (!$sensor) {
                return response()->json(['error' => 'Sensor tidak ditemukan untuk pengguna ini'], 404);
            }

            // Ambil topic dan value dari request body
            $topic = $request->input('topic');
            $value = $request->input('value');

            // Trim dan pastikan tidak ada spasi ekstra di topik
            $topic = trim($topic);

            // Validasi topik yang diizinkan
            $allowedTopics = ['sensors/suhu', 'sensors/gas', 'sensors/api'];

            if (!in_array($topic, $allowedTopics)) {
                return response()->json(['error' => 'Topik tidak valid'], 400);
            }

            // Tentukan field yang akan diupdate berdasarkan topik
            $fieldToUpdate = '';
            switch ($topic) {
                case 'sensors/suhu':
                    $fieldToUpdate = 'temperature';
                    break;
                case 'sensors/gas':
                    $fieldToUpdate = 'gas';
                    break;
                case 'sensors/api':
                    $fieldToUpdate = 'flame';
                    break;
                default:
                    return response()->json(['error' => 'Topik tidak dikenal'], 400);
            }

            // Siapkan payload untuk dikirim ke MQTT broker
            $payload = json_encode([
                'id' => $sensor->id,
                'value' => $value
            ]);

            // Publish pesan ke broker
            $this->mqttClient->publish($topic, $payload, 0);
            $this->mqttClient->disconnect();

            // Update nilai di database sesuai topik dan field yang relevan
            DB::update("UPDATE sensors SET $fieldToUpdate = ?, wifi_status = 'online', updated_at = ? WHERE id = ?", [
                $value,
                now(),
                $sensor->id
            ]);

            return response()->json(['message' => 'Pesan berhasil dikirim dan database diperbarui'], 200);
        } catch (MqttClientException $e) {
            Log::error('Error publishing message to MQTT broker: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    protected function handleGasMessage($message)
    {
        $data = json_decode($message, true);
        $sensorValue = $data['value'] ?? 0;

        // Pastikan id dan value tersedia
        if (isset($data['id']) && isset($data['value'])) {
            // Update data di tabel sensors berdasarkan id
            $affectedRows = DB::update(
                "UPDATE sensors SET gas = ?, wifi_status = 'online', updated_at = ? WHERE id = ?",
                [$sensorValue, now(), $data['id']]
            );

            // Log berapa banyak baris yang diperbarui
            Log::info("Rows affected in gas update: " . $affectedRows);
        } else {
            Log::error("Invalid gas data received: " . $message);
        }
    }


    protected function handleApiMessage($message)
    {
        $data = json_decode($message, true);

        // Pastikan 'id' dan 'value' tersedia di dalam payload
        if (isset($data['id']) && isset($data['value'])) {
            $sensorValue = $data['value'];

            // Update data di tabel sensors berdasarkan id
            DB::table('sensors')
                ->where('id', $data['id'])
                ->update([
                    'flame' => $sensorValue,
                    'wifi_status' => 'online',
                    'updated_at' => now()
                ]);

            Log::info('Flame updated for sensor ID: ' . $data['id']);
        } else {
            Log::error("Invalid flame data received: " . json_encode($data));
        }
    }

    protected function handleSuhuMessage($message)
    {
        $data = json_decode($message, true);
        // dd($data);
        // Pastikan 'id' dan 'value' tersedia di dalam payload
        if (isset($data['id']) && isset($data['value'])) {
            $sensorValue = $data['value'];

            // Update data di tabel sensors berdasarkan id
            DB::table('sensors')
                ->where('id', $data['id'])
                ->update([
                    'temperature' => $sensorValue,
                    'wifi_status' => 'online',
                    'updated_at' => now()
                ]);

            Log::info('Temperature updated for sensor ID: ' . $data['id']);
        } else {
            Log::error("Invalid temperature data received: " . json_encode($data));
        }
    }




    // public function connectAndSubscribe()
    // {
    //     try {
    //         // Subscribe ke topik gas
    //         $this->mqttClient->subscribe('sensors/gas', function ($topic, $message) {
    //             $this->handleGasMessage($message);
    //         }, 0);

    //         // Subscribe ke topik api
    //         $this->mqttClient->subscribe('sensors/api', function ($topic, $message) {
    //             $this->handleApiMessage($message);
    //         }, 0);

    //         // Subscribe ke topik suhu
    //         $this->mqttClient->subscribe('sensors/suhu', function ($topic, $message) {
    //             $this->handleSuhuMessage($message);
    //         }, 0);

    //         // Jalankan proses penerimaan pesan secara berkelanjutan
    //         $this->mqttClient->loop(true);
    //     } catch (MqttClientException $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    // public function publishMessage(Request $request)
    // {
    //     try {
    //         // Mendapatkan topik dan pesan dari request
    //         $topic = $request->input('topic');
    //         $message = $request->input('message');

    //         // Publish pesan ke topik yang diinginkan
    //         $this->mqttClient->publish($topic, $message, 0);

    //         // Tutup koneksi setelah publish
    //         $this->mqttClient->disconnect();

    //         return response()->json(['message' => 'Pesan berhasil dikirim'], 200);
    //     } catch (MqttClientException $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    // protected function handleGasMessage($message)
    // {
    //     // Parsing message gas
    //     $data = json_decode($message, true);

    //     // Pastikan sensor_id dan value tersedia di dalam payload
    //     if (isset($data['sensor_id']) && isset($data['value'])) {
    //         $sensorValue = $data['value'];

    //         // Ambang batas gas untuk menentukan status
    //         $status = $sensorValue > 50 ? 'Gas Terdeteksi' : 'Gas Aman';

    //         // Update data gas di tabel sensors sesuai sensor_id
    //         DB::table('sensors')
    //             ->where('id', $data['sensor_id'])
    //             ->update([
    //                 'gas' => $sensorValue,      // Update kolom gas dengan nilai yang diterima
    //                 'status' => $status,        // Update status berdasarkan value
    //                 'wifi_status' => 'online',  // Set wifi_status ke online
    //                 'updated_at' => now()       // Update waktu terakhir diterima
    //             ]);

    //         // (Optional) Log untuk memastikan proses berjalan dengan baik
    //         Log::info("Gas updated for sensor_id: " . $data['sensor_id']);
    //     } else {
    //         Log::error("Data format error in handleGasMessage: " . $message);
    //     }
    // }

    // protected function handleApiMessage($message)
    // {
    //     // Parsing message api
    //     $data = json_decode($message, true);

    //     // Pastikan sensor_id dan value tersedia di dalam payload
    //     if (isset($data['sensor_id']) && isset($data['value'])) {
    //         $sensorValue = $data['value'];

    //         // Ambang batas api untuk menentukan status
    //         $status = $sensorValue > 10 ? 'Api Terdeteksi' : 'Api Tidak Terdeteksi';

    //         // Update data api di tabel sensors sesuai sensor_id
    //         DB::table('sensors')
    //             ->where('id', $data['sensor_id'])
    //             ->update([
    //                 'flame' => $sensorValue,    // Update kolom flame dengan nilai yang diterima
    //                 'status' => $status,        // Update status berdasarkan value
    //                 'wifi_status' => 'online',  // Set wifi_status ke online
    //                 'updated_at' => now()       // Update waktu terakhir diterima
    //             ]);

    //         // (Optional) Log untuk memastikan proses berjalan dengan baik
    //         Log::info("Flame updated for sensor_id: " . $data['sensor_id']);
    //     } else {
    //         Log::error("Data format error in handleApiMessage: " . $message);
    //     }
    // }

    // protected function handleSuhuMessage($message)
    // {
    //     // Parsing message suhu
    //     $data = json_decode($message, true);

    //     // Pastikan sensor_id dan value tersedia di dalam payload
    //     if (isset($data['sensor_id']) && isset($data['value'])) {
    //         $suhu = $data['value'];

    //         // Update suhu di tabel sensors sesuai sensor_id
    //         DB::table('sensors')
    //             ->where('id', $data['sensor_id'])
    //             ->update([
    //                 'temperature' => $suhu,      // Update kolom temperature dengan nilai yang diterima
    //                 'wifi_status' => 'online',   // Set wifi_status ke online
    //                 'updated_at' => now()        // Update waktu terakhir diterima
    //             ]);

    //         // (Optional) Log untuk memastikan proses berjalan dengan baik
    //         Log::info("Temperature updated for sensor_id: " . $data['sensor_id']);
    //     } else {
    //         Log::error("Data format error in handleSuhuMessage: " . $message);
    //     }
    // }

    // protected function handleTemperatureMessage($message)
    // {
    //     Log::info('Received temperature message: ' . $message); // Log the received message
    //     $data = json_decode($message, true);

    //     if (isset($data['sensor_id']) && isset($data['value'])) {
    //         Log::info("Updating temperature for sensor ID: " . $data['sensor_id'] . " with value: " . $data['value']);

    //         DB::table('sensors')
    //             ->where('id', $data['sensor_id'])
    //             ->update([
    //                 'temperature' => $data['value'],
    //                 'wifi_status' => 'online',
    //                 'updated_at' => now()
    //             ]);
    //     } else {
    //         Log::error("Invalid temperature data received: " . $message);
    //     }
    // }
    // protected function handleSuhuMessage($message)
    // {
    //     // Parsing pesan suhu
    //     $data = json_decode($message, true);

    //     // Pastikan bahwa `sensor_id` dan `value` ada dalam payload
    //     if (isset($data['sensor_id']) && isset($data['value'])) {
    //         $suhu = $data['value'];

    //         // Perbarui suhu di tabel sensors berdasarkan sensor_id
    //         DB::table('sensors')
    //             ->where('id', $data['sensor_id'])
    //             ->update([
    //                 'temperature' => $suhu,
    //                 'wifi_status' => 'online', // Anggap sensor selalu online ketika menerima pesan
    //                 'updated_at' => now() // Update timestamp
    //             ]);
    //     } else {
    //         Log::error("Format data tidak valid: " . json_encode($data));
    //     }
    // }


    // protected function handleGasMessage($message)
    // {
    //     Log::info('Received gas message: ' . $message); // Log the received message
    //     $data = json_decode($message, true);

    //     if (isset($data['sensor_id']) && isset($data['value'])) {
    //         Log::info("Updating gas for sensor ID: " . $data['sensor_id'] . " with value: " . $data['value']);

    //         DB::table('sensors')
    //             ->where('id', $data['sensor_id'])
    //             ->update([
    //                 'gas' => $data['value'],
    //                 'wifi_status' => 'online',
    //                 'updated_at' => now()
    //             ]);
    //     } else {
    //         Log::error("Invalid gas data received: " . $message);
    //     }
    // }

    // protected function handleApiMessage($message)
    // {
    //     Log::info('Received API (flame) message: ' . $message); // Log the received message
    //     $data = json_decode($message, true);

    //     if (isset($data['sensor_id']) && isset($data['value'])) {
    //         Log::info("Updating flame for sensor ID: " . $data['sensor_id'] . " with value: " . $data['value']);

    //         DB::table('sensors')
    //             ->where('id', $data['sensor_id'])
    //             ->update([
    //                 'flame' => $data['value'],
    //                 'wifi_status' => 'online',
    //                 'updated_at' => now()
    //             ]);
    //     } else {
    //         Log::error("Invalid API (flame) data received: " . $message);
    //     }
    // }
}
