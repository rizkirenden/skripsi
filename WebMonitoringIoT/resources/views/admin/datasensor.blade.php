<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sensor</title>
    <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin/datasensor.css') }}" rel="stylesheet">
</head>

<body style="background-color: #191D3D">
    @include('admin.sidebar')
    <div class="content">
        <div class="card-wrapper">
            <div class="card">
                <div class="flex-container">
                    <div class="table-options">
                        <div class="show">Show:
                            <select class="showentries" id="showEntries" onchange="updateTable()">
                                <option style="color: #ffffff" value="10">10</option>
                                <option style="color: #ffffff" value="25">25</option>
                                <option style="color: #ffffff" value="50">50</option>
                                <option style="color: #ffffff" value="100">100</option>
                            </select>
                        </div>
                        <div class="entries">Entries</div>
                        <input class="search" type="text" id="searchInput" placeholder="Search"
                            onkeyup="searchTable()">
                        <button class="online" onclick="filterTable('online')">Online</button>
                        <button class="offline" onclick="filterTable('offline')">Offline</button>
                        <form action="{{ route('admin.datasensor.pdf') }}" method="GET">
                            @csrf
                            <button formtarget="_blank" type="submit" class="cetak" style="width: 100px">Cetak
                                PDF</button>
                        </form>
                    </div>
                </div>

                <div class="container-table">
                    <table class="table" id="sensorTable">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Alamat</th>
                                <th scope="col">Titik Koordinat</th>
                                <th scope="col">Date</th>
                                <th scope="col">Api</th>
                                <th scope="col">Gas</th>
                                <th scope="col">Suhu</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody id="sensorTableBody">
                            @foreach ($sensors as $sensor)
                                <tr>
                                    <td>{{ $sensor->id }}</td>
                                    <td>{{ $sensor->pengguna->nama_depan ?? '' }}
                                        {{ $sensor->pengguna->nama_belakang ?? '' }}</td>
                                    <td>{{ $sensor->pengguna->alamat ?? '' }}</td>
                                    <td>
                                        <a href="maps.html?latitude={{ $sensor->pengguna->latitude ?? '' }}&longitude={{ $sensor->pengguna->longitude ?? '' }}"
                                            class="text-white">
                                            {{ $sensor->pengguna->latitude ?? '' }},
                                            {{ $sensor->pengguna->longitude ?? '' }}
                                        </a>
                                    </td>
                                    <td>{{ $sensor->created_at->format('d-m-Y') }}</td>
                                    <td>{{ $sensor->flame > 100 ? 'Aman' : 'Ada Api' }}</td>
                                    <td>{{ $sensor->gas > 50 ? 'Ada Gas' : 'Aman' }}</td>
                                    <td>{{ $sensor->temperature }}°</td>
                                    <td class="status"
                                        style="background-color: {{ $sensor->wifi_status == 'online' ? '#EBF9F1' : '#F9EBEB' }};">
                                        {{ ucfirst($sensor->wifi_status) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="pagination-container">
                        <button id="prevPage" class="btn" onclick="changePage(-1)">Back</button>
                        <span id="paginationNumbers"></span>
                        <button id="nextPage" class="btn" onclick="changePage(1)">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('/') }}assets/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let currentPage = 1;
        let entriesPerPage = 10;
        let filterStatus = ''; // Status filter aktif ('online', 'offline', atau '')
        let sensorData = @json($sensors->toArray()['data']); // Data dari controller
        let lastUpdateTimes = {}; // Menyimpan waktu update terakhir untuk setiap sensor
        let lastData = {}; // Menyimpan data terakhir untuk perbandingan

        // Fungsi untuk memeriksa status sensor berdasarkan perubahan data
        function checkSensorStatus(sensor) {
            const sensorId = sensor.id;
            const currentTime = new Date().getTime(); // Current time in milliseconds

            // Check if the sensor has an entry in lastUpdateTimes
            if (lastUpdateTimes[sensorId]) {
                const lastUpdateTime = lastUpdateTimes[sensorId];
                const timeDiff = (currentTime - lastUpdateTime) / 1000; // Time difference in seconds

                // If more than 1 minute has passed without a change, mark as 'offline'
                if (timeDiff >= 60) {
                    return 'offline';
                }
            }

            // Check if there is any change in the flame, gas, or temperature data
            const dataChanged = lastData[sensorId] ? (
                lastData[sensorId].flame !== sensor.flame ||
                lastData[sensorId].gas !== sensor.gas ||
                lastData[sensorId].temperature !== sensor.temperature
            ) : true; // If there is no previous data, treat it as changed

            if (dataChanged) {
                // If there is a change, update the last update time and data
                lastUpdateTimes[sensorId] = currentTime;
                lastData[sensorId] = {
                    flame: sensor.flame,
                    gas: sensor.gas,
                    temperature: sensor.temperature
                };
                return 'online'; // Return 'online' if data has changed
            }

            // If no changes and less than 1 minute has passed, stay 'online'
            return 'online'; // If no changes, we return 'online' as the default
        }

        function loadTable() {
            const tableBody = document.getElementById('sensorTableBody');
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();

            // Filter data untuk memastikan hanya sensor dengan id_pengguna yang tampil
            let filteredData = sensorData.filter(sensor => {
                const hasPengguna = sensor.pengguna !== null; // Pastikan id_pengguna tidak null
                const matchesSearch = hasPengguna &&
                    (
                        (sensor.pengguna.nama_depan + ' ' + sensor.pengguna.nama_belakang).toLowerCase().includes(
                            searchTerm) ||
                        sensor.pengguna.alamat.toLowerCase().includes(searchTerm)
                    );
                const matchesFilter = filterStatus === '' || sensor.wifi_status === filterStatus;

                return hasPengguna && matchesSearch && matchesFilter;
            });

            const totalRows = filteredData.length;
            const totalPages = Math.ceil(totalRows / entriesPerPage);
            const start = (currentPage - 1) * entriesPerPage;
            const end = start + entriesPerPage;

            filteredData = filteredData.slice(start, end);

            tableBody.innerHTML = '';
            filteredData.forEach(sensor => {
                const status = checkSensorStatus(sensor); // Cek status berdasarkan perubahan data

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${sensor.id}</td>
                    <td>${sensor.pengguna.nama_depan ?? ''} ${sensor.pengguna.nama_belakang ?? ''}</td>
                    <td>${sensor.pengguna.alamat ?? ''}</td>
                    <td>
    <a href="maps?latitude={{ $sensor->pengguna->latitude ?? '' }}&longitude={{ $sensor->pengguna->longitude ?? '' }}"
       class="text-white">
        {{ $sensor->pengguna->latitude ?? '' }}, {{ $sensor->pengguna->longitude ?? '' }}
    </a>
</td>
                    <td>${new Date().toLocaleDateString('id-ID')}</td> <!-- Display current date -->
                    <td>${sensor.flame > 100 ? 'Aman' : 'Ada Api'}</td>
                    <td>${sensor.gas > 50 ? 'Ada Gas' : 'Aman'}</td>
                    <td>${sensor.temperature}°</td>
                    <td class="status" style="background-color: ${status === 'online' ? '#EBF9F1' : '#F9EBEB'};">
                        ${status.charAt(0).toUpperCase() + status.slice(1)}
                    </td>
                `;
                tableBody.appendChild(row);
            });

            const paginationNumbers = document.getElementById('paginationNumbers');
            paginationNumbers.innerHTML = '';
            for (let i = 1; i <= totalPages; i++) {
                const pageButton = document.createElement('button');
                pageButton.classList.add('btn');
                pageButton.textContent = i;
                pageButton.style.backgroundColor = (i === currentPage) ? '#1C6DD0' : '#d3d3d3';
                pageButton.onclick = () => {
                    currentPage = i;
                    loadTable();
                };
                paginationNumbers.appendChild(pageButton);
            }

            document.getElementById('prevPage').disabled = currentPage === 1;
            document.getElementById('nextPage').disabled = currentPage === totalPages;
        }

        // Event Listeners
        document.getElementById('showEntries').addEventListener('change', () => {
            entriesPerPage = parseInt(document.getElementById('showEntries').value);
            currentPage = 1; // Reset to first page
            loadTable();
        });

        document.getElementById('searchInput').addEventListener('input', () => {
            currentPage = 1; // Reset to first page
            loadTable();
        });

        document.getElementById('prevPage').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                loadTable();
            }
        });

        document.getElementById('nextPage').addEventListener('click', () => {
            currentPage++;
            loadTable();
        });

        // Initial Table Render
        loadTable();

        // Refresh table every second
        // Refresh table every second
        setInterval(() => {
            loadTable(); // Memperbarui tabel setiap detik untuk mengecek perubahan
        }, 1000);

        // Reload the page every 30 seconds
        setInterval(() => {
            location.reload(); // Reloads the page
        }, 3000); // 30000 milliseconds = 30 seconds
    </script>
</body>

</html>
