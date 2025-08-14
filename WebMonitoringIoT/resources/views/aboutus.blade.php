<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Dinas Pemadam Kebakaran dan Penanggulangan Bencana</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="{{ asset('/') }}assets/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="{{ asset('/') }}assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/header.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .header,
        .footer {
            background-color: #000;
            color: #fff;
            text-align: center;
            padding: 1em 0;
        }

        .content {
            padding: 2em;
        }

        .section-title {
            text-align: center;
            margin-bottom: 2em;
        }

        .section-title h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .section-title h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .section-title p {
            font-size: 16px;
            color: #555;
            text-align: justify;
            margin-top: 0;
        }

        .about-container {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            /* To ensure responsiveness */
            opacity: 0;
            /* Start hidden */
            animation: fadeInUp 1s forwards;
            /* Apply animation */
        }

        .about-container img {
            max-width: 40%;
            border-radius: 10px;
            flex: 1;
            animation: fadeIn 1s forwards;
            /* Apply animation */
        }

        .about-container div {
            flex: 2;
            animation: fadeInUp 1s 0.5s forwards;
            /* Apply animation with delay */
        }

        .center-text {
            text-align: center;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 2em;
        }

        .card {
            background-color: #191d3d;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 20px;
            flex: 1;
            min-width: 250px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: white;
        }

        .card h3 {
            font-size: 20px;
            margin-bottom: 5px;
            text-align: center;
            color: white;
        }

        .card p {
            font-size: 16px;
            color: white;
            text-align: justify;
        }

        .card i {
            margin-right: 10px;
        }

        .contact-info {
            margin-bottom: 2em;
        }

        .contact-info div {
            margin-bottom: 10px;
        }

        .contact-info p {
            font-size: 16px;
            color: #555;
        }

        .contact-info i {
            margin-right: 10px;
        }

        hr {
            border: 1px solid #ccc;
            margin: 2em 0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
            }

            to {
                transform: translateX(0);
            }
        }
    </style>
</head>

<body>
    @include('header')
    <div class="content">
        <div class="section-title">
            <div class="about-container">
                <img src="/img/damkarpalu.jpg" alt="Image">
                <div>
                    <h1>TENTANG KAMI</h1>
                    <p>Selamat datang di situs resmi Dinas Pemadam Kebakaran dan Penanggulangan Bencana Kebakaran. Kami
                        adalah institusi yang berdedikasi untuk melindungi kehidupan, properti, dan lingkungan dari
                        bahaya
                        kebakaran serta bencana lainnya. Dengan komitmen terhadap keselamatan dan respons cepat, kami
                        terus
                        berupaya memberikan pelayanan terbaik kepada masyarakat.</p>
                </div>
            </div>
        </div>

        <div class="section-title center-text">
            <h2>Misi Kami</h2>
        </div>

        <div class="cards">
            <div class="card">
                <h3><i class="fas fa-fire-extinguisher icon"></i> Mencegah Kebakaran</h3>
                <p>Kami berfokus pada upaya pencegahan kebakaran melalui edukasi masyarakat, inspeksi keselamatan, dan
                    penerapan standar keamanan. Edukasi yang kami lakukan meliputi penyuluhan di sekolah-sekolah,
                    perkantoran, dan komunitas untuk meningkatkan kesadaran tentang pentingnya pencegahan kebakaran.</p>
            </div>
            <div class="card">
                <h3><i class="fas fa-clock icon"></i> Merespons dengan Cepat dan Efektif</h3>
                <p>Tim pemadam kebakaran kami terlatih dan siap sedia merespons setiap panggilan darurat dengan cepat.
                    Dengan peralatan modern dan teknologi terkini, kami berupaya meminimalisir kerugian yang ditimbulkan
                    oleh kebakaran dan bencana.</p>
            </div>
            <div class="card">
                <h3><i class="fas fa-hands-helping icon"></i> Pemulihan Pasca Bencana</h3>
                <p>Kami juga berperan dalam upaya pemulihan pasca bencana. Bekerjasama dengan berbagai pihak, kami
                    membantu masyarakat untuk bangkit kembali setelah mengalami bencana melalui program rehabilitasi dan
                    rekonstruksi.</p>
            </div>
        </div>

        <hr>

        <div class="cards">
            <div class="card">
                <h3><i class="fas fa-concierge-bell icon"></i> Layanan Kami</h3>
                <p>Kami menyediakan layanan pemadaman kebakaran untuk berbagai jenis kebakaran, baik di kawasan
                    pemukiman,
                    perkantoran, industri, maupun hutan dan lahan. Tim kami terlatih dalam penanganan insiden yang
                    melibatkan bahan berbahaya, termasuk bahan kimia dan gas beracun. Kami menyelenggarakan berbagai
                    pelatihan
                    dan edukasi mengenai pencegahan kebakaran, penggunaan alat pemadam api ringan (APAR), dan evakuasi
                    darurat.</p>
            </div>
            <div class="card">
                <h3><i class="fas fa-bullseye icon"></i> Visi Kami</h3>
                <p>Menjadi lembaga yang terdepan dalam penanggulangan kebakaran dan bencana, dengan mengedepankan
                    profesionalisme, responsivitas, dan inovasi teknologi untuk keselamatan masyarakat.</p>
            </div>
        </div>

        <hr>

        <div class="section-title">
            <h4>Kontak Kami</h4>
        </div>

        <div class="contact-info">
            <div>
                <p><i class="fas fa-phone-alt"></i> <strong>Telepon:</strong> (021) 123-4567</p>
            </div>
            <div>
                <p><i class="fas fa-envelope"></i> <strong>Email:</strong> info@damkarbencana.go.id</p>
            </div>
            <div>
                <p><i class="fas fa-map-marker-alt"></i> <strong>Alamat:</strong> Jl. Keselamatan No. 123, Jakarta</p>
            </div>
        </div>
    </div>
</body>

</html>
