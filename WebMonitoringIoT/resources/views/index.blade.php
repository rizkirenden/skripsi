    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Welcome</title>
        <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
        <link href="{{ asset('css/user/index.css') }}" rel="stylesheet"> <!-- Add this line -->
    </head>

    <body>
        <!-- Latar belakang -->
        <div class="bg-image"></div>

        <!-- Logo -->
        <div class="text-center">
            <img src="/img/logo.png" alt="Logo" class="logo">
        </div>

        <script src="{{ asset('/') }}assets/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
        </script>
        <script>
            // Mengambil elemen logo dengan menggunakan class
            var logo = document.querySelector('.logo');

            // Menambahkan event listener untuk mendengarkan akhir animasi
            logo.addEventListener('animationend', function() {
                // Pindah halaman setelah animasi selesai
                window.location.href = '{{ route('admin.login') }}';
            });
        </script>

    </body>

    </html>
