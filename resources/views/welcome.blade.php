<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Okey Pet Clinic</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        :root{
            --primary:#0d6efd;
            --secondary:#1e88e5;
            --accent:#FFD166;
            --dark:#0a2a5e;
            --light:#F8F9FA;
        }

        body{
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar{
            background: rgba(13,110,253,.95);
            backdrop-filter: blur(10px);
        }

        .hero{
            min-height: 90vh;
            background: linear-gradient(
                rgba(13,110,253,.85),
                rgba(13,110,253,.85)
            ),
            url('https://images.unsplash.com/photo-1518791841217-8f162f1e1131');
            background-size: cover;
            background-position: center;
            color: white;
            display:flex;
            align-items:center;
        }

        .section-title{
            font-weight:700;
            margin-bottom:50px;
        }

        .feature-card{
            transition:.3s;
            border:none;
        }

        .feature-card:hover{
            transform:translateY(-8px);
        }

        .product-card{
            transition:.3s;
        }

        .product-card:hover{
            transform:translateY(-8px);
        }

        .stats{
            background:#fff;
            margin-top:-60px;
            border-radius:20px;
            box-shadow:0 5px 25px rgba(0,0,0,.1);
        }

        footer{
            background:var(--dark);
        }

    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            🐾 Okey Pet Clinic
        </a>

        <button class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#layanan">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#produk">Produk</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang Kami</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>

                <li class="nav-item ms-2">
                    <a href="/login" class="btn btn-light">
                        Login
                    </a>
                </li>

                <li class="nav-item ms-2">
                    <a href="/register" class="btn btn-warning">
                        Register
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- HERO -->
<section class="hero" id="beranda">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-7">

                <span class="badge bg-warning text-dark px-3 py-2 mb-3">
                    Pet Clinic & Pet Shop
                </span>

                <h2 class="display-5 fw-bold">
                    Perawatan Terbaik Untuk Hewan Kesayangan Anda
                </h2>

                <p class="lead mt-4">
                    Reservasi layanan klinik hewan, grooming, vaksinasi, konsultasi dokter hewan serta pembelian produk kebutuhan hewan peliharaan dalam satu platform.
                </p>

                <div class="mt-4">

                    <a href="/register" class="btn btn-warning btn-lg me-2">
                        Reservasi Sekarang
                    </a>

                    <a href="#produk" class="btn btn-outline-light btn-lg">
                        Lihat Produk
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- STATISTIK -->
<div class="container">

    <div class="stats p-4">

        <div class="row text-center">

            <div class="col-md-3">
                <h2 class="fw-bold text-primary">100+</h2>
                <p>Pelanggan</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-primary">200+</h2>
                <p>Reservasi</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-primary">100+</h2>
                <p>Produk</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-primary">5+</h2>
                <p>Tahun Pengalaman</p>
            </div>

        </div>

    </div>

</div>

<!-- LAYANAN -->
<section class="py-5" id="layanan">

    <div class="container">

        <h2 class="text-center section-title">
            Layanan Unggulan
        </h2>

        <div class="row g-4">

            <div class="col-md-3">

                <div class="card feature-card shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="bi bi-scissors fs-1 text-primary"></i>

                        <h5 class="mt-3">Grooming</h5>

                        <p>Perawatan dan kebersihan hewan peliharaan.</p>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card feature-card shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="bi bi-shield-check fs-1 text-primary"></i>

                        <h5 class="mt-3">Vaksinasi</h5>

                        <p>Pencegahan penyakit hewan secara berkala.</p>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card feature-card shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="bi bi-heart-pulse-fill fs-1 text-primary"></i>

                        <h5 class="mt-3">Konsultasi</h5>

                        <p>Konsultasi langsung dengan dokter hewan.</p>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card feature-card shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="bi bi-hospital fs-1 text-primary"></i>

                        <h5 class="mt-3">Rawat Inap</h5>

                        <p>Layanan perawatan intensif untuk hewan.</p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- PRODUK -->
<section class="bg-light py-5" id="produk">

    <div class="container">

        <h2 class="text-center section-title">
            Produk Terlaris
        </h2>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card product-card shadow border-0">

                    <img src="https://placehold.co/400x250" class="card-img-top">

                    <div class="card-body">

                        <span class="badge bg-primary">
                            Tersedia
                        </span>

                        <h5 class="mt-3">
                            Royal Canin
                        </h5>

                        <p>
                            Makanan premium untuk kucing dewasa.
                        </p>

                        <h4 class="text-primary">
                            Rp120.000
                        </h4>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card product-card shadow border-0">

                    <img src="https://placehold.co/400x250" class="card-img-top">

                    <div class="card-body">

                        <span class="badge bg-primary">
                            Tersedia
                        </span>

                        <h5 class="mt-3">
                            Vitamin Hewan
                        </h5>

                        <p>
                            Menjaga daya tahan tubuh hewan peliharaan.
                        </p>

                        <h4 class="text-primary">
                            Rp75.000
                        </h4>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card product-card shadow border-0">

                    <img src="https://placehold.co/400x250" class="card-img-top">

                    <div class="card-body">

                        <span class="badge bg-primary">
                            Tersedia
                        </span>

                        <h5 class="mt-3">
                            Shampoo Hewan
                        </h5>

                        <p>
                            kebersihan dan kesehatan bulu hewan.
                        </p>

                        <h4 class="text-primary">
                            Rp50.000
                        </h4>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- KEUNGGULAN -->
<section class="py-5" id="tentang">

    <div class="container">

        <h2 class="text-center section-title">
            Mengapa Memilih Kami?
        </h2>

        <div class="row text-center">

            <div class="col-md-4">

                <i class="bi bi-award fs-1 text-primary"></i>

                <h5 class="mt-3">
                    Dokter Profesional
                </h5>

                <p>
                    Ditangani oleh tenaga medis berpengalaman.
                </p>

            </div>

            <div class="col-md-4">

                <i class="bi bi-clock-history fs-1 text-primary"></i>

                <h5 class="mt-3">
                    Reservasi Cepat
                </h5>

                <p>
                    Proses reservasi layanan lebih mudah dan cepat.
                </p>

            </div>

            <div class="col-md-4">

                <i class="bi bi-bag-check fs-1 text-primary"></i>

                <h5 class="mt-3">
                    Produk Berkualitas
                </h5>

                <p>
                    Menyediakan produk terpercaya untuk hewan peliharaan.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- CARA RESERVASI -->
<section class="bg-light py-5">

    <div class="container">

        <h2 class="text-center section-title">
            Cara Reservasi
        </h2>

        <div class="row text-center">

            <div class="col-md-3">
                <h1 class="text-primary">1</h1>
                <p>Daftar Akun</p>
            </div>

            <div class="col-md-3">
                <h1 class="text-primary">2</h1>
                <p>Tambah Data Hewan</p>
            </div>

            <div class="col-md-3">
                <h1 class="text-primary">3</h1>
                <p>Pilih Layanan</p>
            </div>

            <div class="col-md-3">
                <h1 class="text-primary">4</h1>
                <p>Lakukan Pembayaran</p>
            </div>

        </div>

    </div>

</section>

<!-- TESTIMONI -->
<section class="py-5">

    <div class="container">

        <h2 class="text-center section-title">
            Testimoni Pelanggan
        </h2>

        <div class="row">

            <div class="col-md-4">

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        ⭐⭐⭐⭐⭐

                        <p class="mt-3">
                            Pelayanan baik dan proses reservasi mudah.
                        </p>

                        <strong>
                            Andi Saputra
                        </strong>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        ⭐⭐⭐⭐⭐

                        <p class="mt-3">
                            Produk lengkap dan pengiriman cepat.
                        </p>

                        <strong>
                            Rina Putri
                        </strong>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        ⭐⭐⭐⭐⭐

                        <p class="mt-3">
                            Dokter hewan sangat ramah dan profesional.
                        </p>

                        <strong>
                            Budi Santoso
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="text-white py-5" id="kontak">

    <div class="container text-center">

        <h4>🐾 Okey Pet Clinic</h4>

        <p>
            Ruko Trans Cyber (Depan Taspen) Jln Kalimulya, Kec.Cilodong Depok Indonesia 
        </p>

        <p>
            okeypetclinic@gmail.com
        </p>

        <p>
            087 773 355 609
        </p>

        <hr>

        <p class="mb-0">
            © 2026 Okey Pet Clinic. All Rights Reserved.
        </p>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>