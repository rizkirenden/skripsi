<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/homepage.css') }}" rel="stylesheet">
</head>

<body>
    @include('header')
    <div class="container-content">
        <div class="text-content">
            <p class="large-text"><strong>Dinas Pemadam Kebakaran dan Peyelamatan</strong></p>
            <p style="font-size: 80%;">Pemadam Kebakaran Kota Palu adalah institusi yang bertanggung jawab atas
                penanggulangan kebakaran dan penyelamatan di wilayah Kota Palu, Sulawesi Tengah. Tugas utamanya meliputi
                penanggulangan kebakaran, penyelamatan dalam situasi darurat, serta penyuluhan dan edukasi mengenai
                pencegahan kebakaran kepada masyarakat. Mereka dilengkapi dengan fasilitas dan peralatan canggih seperti
                mobil pemadam kebakaran, peralatan penyelamatan, dan sistem komunikasi yang modern. Personel pemadam
                kebakaran terdiri dari individu terlatih yang menjalani pelatihan intensif dan berkelanjutan untuk
                memastikan kesiapan dalam menangani berbagai situasi darurat.</p>
            <a href="learn-more" class="btn-learn-more">Learn More</a>
        </div>
        <div class="image-content">
            <img src="/img/landingpage1-removebg-preview.png" alt="Image">
        </div>
    </div>
    <script src="{{ asset('/') }}assets/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>
</body>

</html>
