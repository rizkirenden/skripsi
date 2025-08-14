<link href="{{ asset('css/header.css') }}" rel="stylesheet"> <!-- Add this line -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <div class="navbar-brand d-flex align-items-center">
            <img src="/img/Lambang_Kota_Palu.png" alt="Logo 1" width="35" height="40"
                class="d-inline-block align-top">
            <img src="/img/damkar.jpg" alt="Logo 2" width="60" height="50"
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
