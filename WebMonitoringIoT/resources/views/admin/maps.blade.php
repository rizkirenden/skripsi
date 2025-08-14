<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Maps</title>
    <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />

    <!-- Include Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

    <!-- Include Leaflet Heatmap after Leaflet JS -->
    <script src="https://unpkg.com/leaflet.heat/dist/leaflet-heat.js"></script>

    <style>
        #map {
            height: 400px;
            width: 100%;
        }

        .shift-right {
            margin-left: 250px;
            margin-right: 40px;
            width: auto;
        }

        .form-control {
            border-radius: 20px;
        }

        .input-group .input-group-text {
            border-radius: 0 20px 20px 0;
            background-color: #fff;
            border-color: #ced4da;
            color: #495057;
        }

        .input-group .form-control {
            border-radius: 20px 0 0 20px;
        }

        .input-group .input-group-text.icon {
            border-radius: 0 20px 20px 0;
            background-color: #191D3D;
        }

        .latitude-longitude-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .latitude-longitude-wrapper input {
            width: calc(50% - 7.5px);
            /* Membuat input latitude dan longitude masing-masing 50% dari kolom */
        }
    </style>
</head>

<body style="background-color: #191D3D">
    @include('admin.sidebar')

    <div class="container shift-right mt-5">
        <div class="row mb-3">
            <div class="col-md-12 mb-3">
                <div class="input-group">
                    <input type="text" id="address" class="form-control" placeholder="Alamat">
                    <span class="input-group-text icon" onclick="searchByAddress()"><i
                            class="fas fa-search text-white"></i></span>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12 mb-3">
                <div class="latitude-longitude-wrapper">
                    <input type="text" id="latitude" class="form-control" placeholder="Latitude">
                    <input type="text" id="longitude" class="form-control" placeholder="Longitude">
                    <button class="btn btn-primary" style="height: 100%;" onclick="searchByLatLng()">Search by
                        Koordinat</button>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div id="map"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script>
        // Membuat icon khusus untuk marker
        var customIcon = L.icon({
            iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.3/images/marker-icon.png', // URL gambar untuk marker
            iconSize: [25, 41], // Ukuran marker
            iconAnchor: [12, 41], // Titik anchor di marker
            popupAnchor: [1, -34], // Posisi popup di sekitar marker
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.3/images/marker-shadow.png', // URL shadow marker
            shadowSize: [41, 41] // Ukuran shadow
        });

        // Initialize the map
        var map = L.map('map').setView([-0.8577, 119.883993], 13);

        // Set up the OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: 'Â© OpenStreetMap'
        }).addTo(map);

        var marker;
        var heat = L.heatLayer([], {
            radius: 20, // Reduce the radius to make the heatmap points smaller
            blur: 10, // Reduce the blur for a sharper, more defined heatmap
            maxZoom: 19,
            gradient: {
                0.1: 'rgba(128, 0, 0, 0.6)', // Darker red
                0.4: 'rgba(255, 69, 0, 0.6)', // Dark orange
                0.7: 'rgba(255, 140, 0, 0.6)', // Orange
                1.0: 'rgba(255, 255, 0, 0.6)' // Yellow
            }
        }).addTo(map);

        // Search by Address
        function searchByAddress() {
            var address = document.getElementById("address").value;

            fetch("{{ route('maps.search') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        address: address
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        var heatPoints = [];
                        data.forEach(function(loc) {
                            heatPoints.push([loc.latitude, loc.longitude, 1]); // Push points to heatmap
                        });

                        heat.setLatLngs(heatPoints); // Update heatmap
                        map.setView([heatPoints[0][0], heatPoints[0][1]], 13); // Center map on the first result

                        // Menambahkan marker untuk alamat yang ditemukan dengan custom icon
                        if (marker) map.removeLayer(marker); // Menghapus marker sebelumnya
                        marker = L.marker([heatPoints[0][0], heatPoints[0][1]], {
                            icon: customIcon
                        }).addTo(map); // Menambahkan marker baru
                    } else {
                        alert("Location not found");
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Search by Latitude and Longitude
        function searchByLatLng() {
            var latitude = document.getElementById("latitude").value;
            var longitude = document.getElementById("longitude").value;

            fetch("{{ route('maps.search') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        latitude: latitude,
                        longitude: longitude
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.lat && data.lon) {
                        // Menghapus marker sebelumnya jika ada
                        if (marker) map.removeLayer(marker);

                        // Menambahkan marker baru dengan custom icon berdasarkan latitude dan longitude
                        marker = L.marker([data.lat, data.lon], {
                            icon: customIcon
                        }).addTo(map);
                        map.setView([data.lat, data.lon], 13);
                    } else {
                        alert("Location not found");
                    }
                })
                .catch(error => console.error('Error:', error));
        }
        // Get latitude and longitude from URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const latitude = urlParams.get('latitude');
        const longitude = urlParams.get('longitude');

        // If latitude and longitude are available in the URL, populate the form and the map
        if (latitude && longitude) {
            document.getElementById('latitude').value = latitude;
            document.getElementById('longitude').value = longitude;

            // Set the map center and add marker
            map.setView([latitude, longitude], 13);
            if (marker) map.removeLayer(marker); // Remove previous marker
            marker = L.marker([latitude, longitude], {
                icon: customIcon
            }).addTo(map); // Add new marker
        }
    </script>

    <script src="{{ asset('/') }}assets/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>
