<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SMKN 1 Takalar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            background-color: #f8f9fa;
            color: #000000;
        }
        .card {
            border: none;
        }
        .display-5 {
            color: #213757; 
        }
        .lead {
            color: #6c757d;
        }
        h2 {
            color: #343a40;
        }
        .custom-navbar {
            background-color: #ffffff;
        }
        .custom-navbar .navbar-brand,
        .custom-navbar .nav-link {
            color: #212529;
        }
        .custom-navbar .nav-link:hover {
            color: #0d6efd;
        }
    </style>
</head>
<body class="text-dark">

    <header>
        <nav class="navbar navbar-expand-lg custom-navbar shadow-sm sticky-top">
            <div class="container py-2">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="/dok/Sekolah/SMKN 1 TAKALAR.png" alt="Logo SMKN 1 Takalar" width="40" height="40" class="rounded-circle me-2">
                    <span class="fw-bold fs-5">SMKN 1 Takalar</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#home">HOME</a>
                        </li>
                        <li class="nav-item">
                            <!-- ✅ Diperbarui: menuju ke jurusan.php -->
                            <a class="nav-link" href="jurusan.php">JURUSAN</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="ekskul.html">EKSTRAKURIKULER</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="kontak.html">KONTAK</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.html">ABOUT US</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <section id="home" class="mb-5">
            <div class="card p-4 p-md-5 shadow-lg rounded-3">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1 class="display-5 fw-bold mb-4">Selamat Datang di SMK Negeri 1 Takalar</h1>
                        <p class="lead text-justify">
                            SMK Negeri 1 Takalar adalah sekolah kejuruan negeri beralamat di Jl. Karaeng Salamaka No. 1, Desa Boddia, Kecamatan Galesong, Kabupaten Takalar, Sulawesi Selatan. Sekolah ini berstatus terakreditasi B dan memiliki sertifikasi ISO 9001:2000 sebagai standar mutu pendidikan. Dengan jumlah siswa sekitar 468 orang, SMKN 1 Takalar menyelenggarakan delapan kompetensi keahlian. Mengusung visi menghasilkan lulusan berakhlak, terampil, mandiri, dan kompetitif, sekolah ini membentuk peserta didik yang disiplin serta siap menghadapi tantangan dunia kerja maupun melanjutkan pendidikan ke jenjang lebih tinggi.
                        </p>
                    </div>
                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <div id="schoolCarousel" class="carousel slide shadow rounded-3" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#schoolCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#schoolCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#schoolCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            </div>
                            <div class="carousel-inner rounded-3">
                                <div class="carousel-item active">
                                    <img src="/dok/Sekolah/Siswa Sedang Praktik.jpg" class="d-block w-100" alt="Suasana Ruang Kelas">
                                </div>
                                <div class="carousel-item">
                                    <img src="/dok/Sekolah/Kegiatan.jpg" class="d-block w-100" alt="Siswa sedang praktik">
                                </div>
                                <div class="carousel-item">
                                    <img src="/dok/Sekolah/Gerbang Depan Sekolah.jpg" class="d-block w-100" alt="Halaman Depan Sekolah">
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#schoolCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#schoolCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="video" class="mb-5">
            <div class="card p-4 p-md-5 shadow-lg rounded-3">
                <h2 class="fw-bold text-center mb-4">Video Profil Sekolah</h2>
                <div class="ratio ratio-16x9">
                    <iframe class="rounded-3" src="https://www.youtube.com/embed/zfvIfAfKfSM?si=onaGFU4EFrbNquNg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
        </section>

        <section id="lokasi" class="mb-5">
            <div class="card p-4 p-md-5 shadow-lg rounded-3">
                <h2 class="fw-bold text-center mb-4">Lokasi Sekolah</h2>
                <div class="overflow-hidden rounded-3">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.591203051906!2d119.36094207398148!3d-5.326277194652204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dbf21a93b54774b%3A0xef3e3299d38c9117!2sSMK%20Negeri%201Takalar!5e0!3m2!1sid!2sid!4v1758715011232!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-white py-5">
        <div class="container text-center">
            <p class="fw-bold fs-5">SMK Negeri 1 Takalar</p>
            <p class="text-white-50 mt-1">Jl. Karaeng Salamaka No. 1, Desa Boddia, Kec. Galesong, Kab. Takalar, Sulawesi Selatan</p>
            <div class="mt-4">
                <a href="#" class="text-white-50 mx-2 text-decoration-none"><i class="fab fa-facebook-f fa-lg"></i></a>
                <a href="#" class="text-white-50 mx-2 text-decoration-none"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="https://www.youtube.com/channel/UC3xWNMPwPMK_SlfX6FDzSCA" class="text-white-50 mx-2 text-decoration-none"><i class="fab fa-youtube fa-lg"></i></a>
            </div>
            <hr class="my-4">
            <p class="text-white-50 small">© 2025 SMK Negeri 1 Takalar. Kelompok 2</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
