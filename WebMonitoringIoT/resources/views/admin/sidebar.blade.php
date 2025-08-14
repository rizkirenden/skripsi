<link href="{{ asset('css/admin/sidebar.css') }}" rel="stylesheet">
<!-- Anda mungkin perlu menambahkan link ke font-awesome jika belum ada -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body>
    <div class="sidebar">
        <img src="/img/logo.png" alt="Logo">
        <ul>
            <li><a class="fas fa-tachometer-alt" href="{{ url('admin/dashboard') }}"> Dashboard</a></li>
            <li><a class="fas fa-digital-tachograph" href="{{ url('admin/datasensor') }}"> Data Sensor</a></li>
            <li><a class="fas fa-users" href="{{ url('admin/datauser') }}"> Data User</a></li>
            <li><a class="fas fa-map-marked-alt" href="{{ url('admin/maps') }}"> Maps</a></li>
            <li><a class="fas fa-user-plus" href="{{ url('admin/registeruser') }}"> Registrasi User</a></li>
            <li>
                <a class="fas fa-sign-out-alt" href="#"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> Log Out</a>
            </li>
        </ul>
    </div>

    <!-- Form logout -->
    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
