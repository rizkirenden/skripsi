<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DataKebakaran</title>
    <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/datapage.css') }}" rel="stylesheet">
</head>

<body style="background-color: #191D3D">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <div class="navbar-brand d-flex align-items-center">
                <img src="/img/Lambang_Kota_Palu.png" alt="Logo 1" width="35" height="40"
                    class="d-inline-block align-top">
                <img src="/img/damkar-removebg-preview.png" alt="Logo 2" width="60" height="50"
                    class="d-inline-block align-top ms-2">
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ url('homepage') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('aboutus') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('datapage') }}">Data Kebakaran</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <hr class="custom-hr">
    <div class="content">
        <div class="card-wrapper">
            <div class="card">
                <div class="flex-container">
                    <div class="table-options">
                        <div class="show">Show:
                            <select class="showentries" id="showEntries">
                                <option style="color: #ffffff" value="10">10</option>
                                <option style="color: #ffffff" value="25">25</option>
                                <option style="color: #ffffff" value="50">50</option>
                                <option style="color: #ffffff" value="100">100</option>
                            </select>
                        </div>
                        <div class="entries">Entries</div>
                        <input class="search" type="text" id="searchInput" placeholder="Search">
                        <button class="tahun">Tahun</button>
                    </div>
                </div>
                <div class="container-table">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Bulan</th>
                                <th scope="col">Palu Barat</th>
                                <th scope="col">Palu Timur</th>
                                <th scope="col">Palu Selatan</th>
                                <th scope="col">Palu Utara</th>
                                <th scope="col">Mantikulore</th>
                                <th scope="col">Tawaili</th>
                                <th scope="col">Tatanga</th>
                                <th scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Januari</td>
                                <td>2</td>
                                <td>3</td>
                                <td>-</td>
                                <td>1</td>
                                <td>7</td>
                                <td>-</td>
                                <td>1</td>
                                <td>10</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="keseluruhan">
                        <p>Total Keseluruhan : 20</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('/') }}assets/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>
</body>

</html>
