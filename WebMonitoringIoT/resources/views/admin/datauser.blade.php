<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
    <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin/datauser.css') }}" rel="stylesheet">
    <style>
        /* Gunakan styling default dari Anda sebelumnya */
        .table td,
        .table th {
            vertical-align: middle;
            text-align: center;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .action-buttons button,
        .action-buttons form {
            display: inline-block;
        }

        .pagination-list {
            display: flex;
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .pagination-list .page-item {
            margin: 0 5px;
            cursor: pointer;
            padding: 5px 10px;
            border: 1px solid #007bff;
            color: #007bff;
            border-radius: 5px;
        }

        .pagination-list .page-item.active {
            font-weight: bold;
            background-color: #007bff;
            color: #ffffff;
        }

        .table-options {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn.disabled {
            color: #ffffff;
            cursor: not-allowed;
        }
    </style>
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
                        <form action="{{ route('admin.datauser.pdf') }}" method="GET">
                            @csrf
                            <button formtarget="_blank" type="submit" class="cetak" style="width: 100px">Cetak
                                PDF</button>
                        </form>
                        <a href="{{ route('admin.registeruser') }}"><button class="tambahdata">Tambah Data</button></a>
                    </div>
                </div>
                <div class="container-table">
                    <table class="table" id="userTable">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Alamat</th>
                                <th scope="col">Titik Kordinat</th>
                                <th scope="col">Date</th>
                                <th scope="col">No Hp</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="userTableBody">
                            @foreach ($users as $user)
                                <tr data-status="{{ $user->wifi_status }}">
                                    <td>{{ $user->id_pengguna }}</td>
                                    <td>{{ $user->nama_depan }} {{ $user->nama_belakang }}</td>
                                    <td>{{ $user->alamat }}</td>
                                    <a href="maps.html?latitude={{ $sensor->pengguna->latitude ?? '' }}&longitude={{ $sensor->pengguna->longitude ?? '' }}"
                                        class="text-white">
                                        {{ $sensor->pengguna->latitude ?? '' }},
                                        {{ $sensor->pengguna->longitude ?? '' }}
                                    </a>
                                    <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d-m-Y') }}</td>
                                    <td>
                                        <a href="https://wa.me/{{ $user->no_telp }}" target="_blank">
                                            <i class="fab fa-whatsapp" style="font-size: 24px; color: #25d366;"></i>
                                        </a>
                                    </td>

                                    <td class="status"
                                        style="background-color: {{ $user->wifi_status == 'online' ? '#EBF9F1' : '#F9EBEB' }}">
                                        {{ ucfirst($user->wifi_status) }}
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-primary edit-link"
                                                data-id="{{ $user->id_pengguna }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-link"
                                                data-id="{{ $user->id_pengguna }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pagination-container">
                        <button id="prevPage" class="btn" onclick="changePage(-1)">Back</button>
                        <ul id="paginationNumbers" class="pagination-list"></ul>
                        <button id="nextPage" class="btn" onclick="changePage(1)">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="editNamaDepan">Nama Depan</label>
                            <input type="text" name="nama_depan" id="editNamaDepan" class="form-control"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="editNamaBelakang">Nama Belakang</label>
                            <input type="text" name="nama_belakang" id="editNamaBelakang" class="form-control"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="editAlamat">Alamat</label>
                            <input type="text" name="alamat" id="editAlamat" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="editLatitude">Latitude</label>
                            <input type="text" name="latitude" id="editLatitude" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="editLongitude">Longitude</label>
                            <input type="text" name="longitude" id="editLongitude" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="editNoTelp">No Telp</label>
                            <input type="text" name="no_telp" id="editNoTelp" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="editTanggalLahir">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="editTanggalLahir" class="form-control"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('/') }}assets/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const userTableBody = document.getElementById('userTableBody');
            const searchInput = document.getElementById('searchInput');
            const showEntriesSelect = document.getElementById('showEntries');
            const paginationNumbers = document.getElementById('paginationNumbers');
            const prevPageButton = document.getElementById('prevPage');
            const nextPageButton = document.getElementById('nextPage');
            const onlineButton = document.querySelector('.online');
            const offlineButton = document.querySelector('.offline');

            let userData = @json($users->items()); // Ambil data dari server
            let currentPage = 1;
            let entriesPerPage = parseInt(showEntriesSelect.value);
            let filterStatus = ''; // Menyimpan status filter ('online', 'offline', atau '')

            // Load table with filtered and paginated data
            function loadTable() {
                // Clear current table content
                userTableBody.innerHTML = '';

                // Get the search term
                const searchTerm = searchInput.value.toLowerCase();

                // Filter data based on search term and status filter
                const filteredData = userData.filter(user => {
                    const matchesSearch =
                        (user.nama_depan + ' ' + user.nama_belakang).toLowerCase().includes(searchTerm) ||
                        user.alamat.toLowerCase().includes(searchTerm) ||
                        user.wifi_status.toLowerCase().includes(searchTerm);

                    const matchesStatus = filterStatus ? user.wifi_status.toLowerCase() === filterStatus :
                        true;

                    return matchesSearch && matchesStatus;
                });

                // Paginate filtered data
                const startIndex = (currentPage - 1) * entriesPerPage;
                const endIndex = startIndex + entriesPerPage;
                const paginatedData = filteredData.slice(startIndex, endIndex);

                // Populate the table with paginated data
                paginatedData.forEach(user => {
                    const row = document.createElement('tr');
                    row.setAttribute('data-status', user.wifi_status);

                    row.innerHTML = `
                    <td>${user.id_pengguna}</td>
                    <td>${user.nama_depan} ${user.nama_belakang}</td>
                    <td>${user.alamat}</td>
                    <td>
                        <a href="maps?latitude=${user.latitude}&longitude=${user.longitude}" target="_blank">
                            ${user.latitude}, ${user.longitude}
                        </a>
                    </td>
                    <td>${new Date(user.created_at).toLocaleDateString('id-ID')}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <a href="https://wa.me/{{ $user->no_telp }}" target="_blank" style="text-decoration: none;">
                                <i class="fab fa-whatsapp" style="font-size: 24px; color: #25d366;"></i> ${user.no_telp}
                            </a>
                        </div>
                    </td>
                    <td class="status" style="background-color: ${user.wifi_status === 'online' ? '#EBF9F1' : '#F9EBEB'};">
                        ${user.wifi_status.charAt(0).toUpperCase() + user.wifi_status.slice(1)}
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-primary edit-link" data-id="${user.id_pengguna}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-link" data-id="${user.id_pengguna}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                `;
                    userTableBody.appendChild(row);
                });

                // Update pagination
                updatePagination(filteredData.length);
            }

            // Update pagination UI
            function updatePagination(totalEntries) {
                paginationNumbers.innerHTML = '';

                const totalPages = Math.ceil(totalEntries / entriesPerPage);
                for (let i = 1; i <= totalPages; i++) {
                    const pageItem = document.createElement('li');
                    pageItem.classList.add('page-item');
                    if (i === currentPage) pageItem.classList.add('active');
                    pageItem.textContent = i;
                    pageItem.addEventListener('click', () => {
                        currentPage = i;
                        loadTable();
                    });
                    paginationNumbers.appendChild(pageItem);
                }

                prevPageButton.disabled = currentPage === 1;
                nextPageButton.disabled = currentPage === totalPages;
            }

            // Change page when the "next" or "prev" button is clicked
            function changePage(direction) {
                currentPage += direction;
                loadTable();
            }

            // Perform search on keyup (live search)
            function searchTable() {
                currentPage = 1; // Reset to page 1 when searching
                loadTable();
            }

            // Filter users by status (online or offline)
            function filterTable(status) {
                filterStatus = status;
                currentPage = 1; // Reset to page 1 when applying filter
                loadTable();
            }

            // Initial load
            loadTable();

            // Bind event listeners
            searchInput.addEventListener('keyup', searchTable);
            onlineButton.addEventListener('click', () => filterTable('online'));
            offlineButton.addEventListener('click', () => filterTable('offline'));
        });
    </script>

</body>

</html>
