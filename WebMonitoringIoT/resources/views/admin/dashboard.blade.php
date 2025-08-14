<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin/dashboard.css') }}" rel="stylesheet"> <!-- Add this line -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Include Chart.js library -->
</head>

<body style="background-color: #191D3D">
    @include('admin.sidebar')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Total Sensors</h5>
                        <p class="card-text h4">{{ $totalSensors }}</p> <!-- Dynamic total sensors -->
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Online Sensors</h5>
                        <p class="card-text h4">{{ $onlineSensors }}</p> <!-- Dynamic online sensors -->
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Offline Sensors</h5>
                        <p class="card-text h4">{{ $offlineSensors }}</p> <!-- Dynamic offline sensors -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Activity Sensor</h5>
                        <canvas id="sensorActivityChart" width="400" height="200"></canvas>
                        <!-- Add canvas element for the chart -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('/') }}assets/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sensorActivityData = @json($sensorActivity); // Data dari server
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            console.log('Parsed Sensor Activity Data:', sensorActivityData);

            // Ambil elemen canvas
            const ctx = document.getElementById('sensorActivityChart').getContext('2d');

            // Buat grafik baru
            chartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: months, // Label bulan
                    datasets: [{
                        label: 'Sensor Activity (Online)',
                        data: sensorActivityData, // Data aktivitas
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true, // Tidak mulai dari 0
                            min: 0, // Minimum nilai pada sumbu y
                            max: 10, // Maksimum nilai pada sumbu y
                            stepSize: 1, // Langkah sumbu y (1 per 1)
                            title: {
                                display: true,
                                text: 'Activity Count'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Month'
                            }
                        }
                    }
                }
            });
        });
    </script>

    {{-- <script>
        // Data langsung dari server (sudah array)
        const sensorActivityData = @json($sensorActivity);
        console.log('Parsed Sensor Activity Data:', sensorActivityData);

        // Labels untuk bulan
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // Render Chart
        const ctx = document.getElementById('sensorActivityChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months, // Label untuk sumbu X
                datasets: [{
                    label: 'Sensor Activity (Online)', // Label data
                    data: sensorActivityData, // Data array (online activity per bulan)
                    backgroundColor: 'rgba(75, 192, 192, 0.2)', // Warna bar
                    borderColor: 'rgba(75, 192, 192, 1)', // Warna border bar
                    borderWidth: 1 // Ketebalan border
                }]
            },

            options: {
                responsive: true, // Menyesuaikan ukuran
                maintainAspectRatio: true, // Menjaga aspek rasio
                scales: {
                    y: {
                        beginAtZero: true, // Y-axis dimulai dari 0
                        title: {
                            display: true,
                            text: 'Activity Count' // Judul Y-axis
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month' // Judul X-axis
                        }
                    }
                }
            }
        });
    </script> --}}

</body>

</html>
