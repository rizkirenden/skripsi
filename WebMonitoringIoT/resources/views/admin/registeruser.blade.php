<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin/registeruser.css') }}" rel="stylesheet">
    <style>
        .rectangle {
            position: fixed;
            width: 110%;
            height: 1030px;
            background-color: white;
            transform: rotate(30deg);
            top: -16.42px;
            left: 930.40px;
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 2;
        }
    </style>
</head>

<body style="background-color: #191D3D">
    <div class="rectangle"></div>
    <div class="container content">
        <header class="logo text-center">
            <img src="/img/logo.png" alt="Logo" width="100" height="100">
        </header>
        <h2 class="text-center text-light mt-5 mb-5">Register User</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <form action="/admin/registeruser" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="id_sensor" placeholder="Id Sensor"
                                    required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="nama_depan" placeholder="Nama Depan"
                                    required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="nama_belakang"
                                    placeholder="Nama Belakang" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="tempat_lahir"
                                    placeholder="Tempat Lahir" required>
                            </div>
                            <div class="mb-3">
                                <input type="date" class="form-control" name="tanggal_lahir"
                                    placeholder="Tanggal Lahir" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="alamat" placeholder="Alamat" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="latitude" placeholder="Latitude"
                                    required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="longitude" placeholder="Longitude"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="no_telp" placeholder="No Telp"
                                    required>
                            </div>
                            <div class="mb-3">
                                {{-- <label for="email" class="form-label text-light">Email</label> --}}
                                <input type="email" class="form-control" name="email" placeholder="Email" required>
                            </div>

                            <div class="mb-3">
                                <input type="text" class="form-control" name="username" placeholder="Username"
                                    required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" name="password" placeholder="Password"
                                    required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" name="password_confirmation"
                                    placeholder="Re-Password" required>
                            </div>
                            <div class="row mt-5">
                                <div class="col text-center">
                                    <div class="btn-group">
                                        <button type="submit"
                                            class="btn btn-secondary text-dark btn-white-bg custom-radius"
                                            style="width: 110px">Submit</button>
                                    </div>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.datauser') }}"
                                            class="btn btn-secondary text-dark btn-white-bg custom-radius"
                                            style="width: 110px">Kembali</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-4 d-flex align-items-center justify-content-center">
                <img src="/img/gambarregis.png" alt="Gambar" width="80%" height="80%">
            </div>
        </div>
    </div>

    <script src="{{ asset('/') }}assets/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>
</body>

</html>
