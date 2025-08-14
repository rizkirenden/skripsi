<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="{{ asset('assets/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/login.css') }}" rel="stylesheet">
</head>

<body>
    <div class="logo1-container">
        <img src="{{ asset('img/logo1.png') }}" width="60%" height="60%">
    </div>
    <div class="container">
        <div class="card custom-card">
            <div class="card-body">
                <div class="center-content">
                    <img src="{{ asset('img/loginadmin.png') }}" style="width:150px; margin-bottom: 20px;"
                        alt="Logo">
                </div>
                <div class="center-content">
                    <h4>Welcome</h4>
                </div>
                <div>
                    <form action="{{ route('login-proses') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" class="form-control" id="username" name="username" required>
                            @error('username')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-control" id="password" name="password" required>
                            @error('password')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="center-content">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                    <div class="center-content">
                        <img src="{{ asset('img/logo.png') }}" style="width:100px" height="100px">
                        <p>Support By Baverse</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/dist/js/bootstrap.bundle.min.js') }}"></script>

    @if (Session::has('failed'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ Session::get('failed') }}',
                    footer: '<a href="#">Why do I have this issue?</a>'
                });
            });
        </script>
    @endif

</body>

</html>
