<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data User</title>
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
    <h2>Data User</h2>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Titik Koordinat</th>
                <th>Date</th>
                <th>No Hp</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <th scope="row">{{ $user->id_pengguna }}</th>
                    <td>{{ $user->nama_depan }} {{ $user->nama_belakang }}</td>
                    <td>{{ $user->alamat }}</td>
                    <td>{{ $user->latitude }}, {{ $user->longitude }}</td>
                    <td>{{ \Carbon\Carbon::parse($user->sensor_created_at)->format('d-m-Y') }}</td>
                    <td>{{ $user->no_telp }}</td>
                    <td style="background-color: {{ $user->wifi_status == 'online' ? '#EBF9F1' : '#F9EBEB' }};">
                        {{ ucfirst($user->wifi_status) }}
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>
</body>

</html>
