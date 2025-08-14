<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Sensor</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2>Data Sensor</h2>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Titik Koordinat</th>
                <th>Date</th>
                <th>Api</th>
                <th>Gas</th>
                <th>Suhu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sensors as $sensor)
                <tr>
                    <td>{{ $sensor['id_sensor'] }}</td>
                    <td>{{ $sensor['nama_depan'] }} {{ $sensor['nama_belakang'] }}</td>
                    <td>{{ $sensor['alamat'] }}</td>
                    <td>{{ $sensor['latitude'] }}, {{ $sensor['longitude'] }}</td>
                    <td>{{ \Carbon\Carbon::parse($sensor['tanggal_lahir'])->format('d-m-Y') }}</td>
                    <td>{{ $sensor['flame'] > 100 ? 'Api Tidak Terdeteksi' : 'Api Terdeteksi' }}</td>
                    <td>{{ $sensor['gas'] > 50 ? 'Gas Terdeteksi' : 'Gas Aman' }}</td>
                    <td>{{ $sensor['temperature'] }}°</td>
                    <td style="background-color: {{ $sensor['wifi_status'] == 'online' ? '#EBF9F1' : '#F9EBEB' }};">
                        {{ ucfirst($sensor['wifi_status']) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
