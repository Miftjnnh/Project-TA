@extends('layouts.pelanggan')

@section('title','Dashboard Pelanggan')

@section('content')

<div class="bg-success bg-gradient text-white py-4">

    <div class="container">

        <h1 class="fw-bold">

            Halo,
            {{ auth()->user()->nama }}

        </h1>

        <p>

            Selamat datang kembali di
            Okey Pet Clinic

        </p>

    </div>

</div>
<div class="container mt-4">

    <div class="row g-4">

        <div class="col-lg-4 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Hewan Saya
                            </small>

                            <h2 class="fw-bold mt-2">
                                {{ $jumlahHewan }}
                            </h2>

                        </div>

                        <div class="fs-1">
                            🐾
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Reservasi
                            </small>

                            <h2 class="fw-bold mt-2">
                                {{ $jumlahReservasi }}
                            </h2>

                        </div>

                        <div class="fs-1">
                            📅
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-12">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Pesanan
                            </small>

                            <h2 class="fw-bold mt-2">
                                {{ $jumlahPesanan }}
                            </h2>

                        </div>

                        <div class="fs-1">
                            🛒
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="fw-bold mb-0">
            Menu Cepat
        </h4>

    </div>

    <div class="row g-3">

        <div class="col-md-4">

            <a
                href="{{ route('reservasi.index') }}"
                class="nav-link {{ request()->routeIs('reservasi.index') ? 'active' : '' }}">


                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body text-center py-4">

                        <div class="fs-1 mb-2">📅</div>

                        <h6 class="mb-0">
                            Reservasi Sekarang
                        </h6>

                    </div>

                </div>

            </a>

        </div>

        <div class="col-md-4">

            <a href="/hewan"
                class="text-decoration-none">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body text-center py-4">

                        <div class="fs-1 mb-2">🐾</div>

                        <h6 class="mb-0">
                            Hewan Saya
                        </h6>

                    </div>

                </div>

            </a>

        </div>

        <div class="col-md-4">

            <a href="/produk"
                class="text-decoration-none">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body text-center py-4">

                        <div class="fs-1 mb-2">🛍️</div>

                        <h6 class="mb-0">
                            Belanja Produk
                        </h6>

                    </div>

                </div>

            </a>

        </div>

    </div>

</div>
<div class="container mt-5 mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">

            <h5 class="mb-0">
                Aktivitas Terbaru
            </h5>

        </div>

        <div class="card-body">

            <p class="text-muted mb-0">

                Belum ada aktivitas terbaru.

            </p>

        </div>

    </div>

</div>
@endsection