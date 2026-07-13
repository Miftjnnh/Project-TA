@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">
            Dashboard Admin
        </h3>

        <p class="text-muted mb-0">
            Selamat datang kembali,
            {{ auth()->user()->nama }}
        </p>

    </div>

</div>

{{-- Statistik --}}
<div class="row g-4">

    <div class="col-xl-3 col-md-6">

        <div class="card dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Total Produk
                        </small>

                        <h2 class="fw-bold mb-0 mt-2">
                            {{ $jumlahProduk }}
                        </h2>

                    </div>

                    <div class="dashboard-icon bg-success-subtle">

                        <i class="bi bi-bag text-success"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Total Layanan
                        </small>

                        <h2 class="fw-bold mb-0 mt-2">
                            {{ $jumlahLayanan }}
                        </h2>

                    </div>

                    <div class="dashboard-icon bg-primary-subtle">

                        <i class="bi bi-heart-pulse text-primary"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Reservasi
                        </small>

                        <h2 class="fw-bold mb-0 mt-2">
                            {{ $jumlahReservasi }}
                        </h2>

                    </div>

                    <div class="dashboard-icon bg-warning-subtle">

                        <i class="bi bi-calendar-check text-warning"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="card dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Pelanggan
                        </small>

                        <h2 class="fw-bold mb-0 mt-2">
                            {{ $jumlahPelanggan }}
                        </h2>

                    </div>

                    <div class="dashboard-icon bg-info-subtle">

                        <i class="bi bi-people text-info"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- Quick Action --}}
<div class="row mt-4 g-4">

    <div class="col-lg-4">

        <div class="card dashboard-card">

            <div class="card-header bg-white border-0">

                <h5 class="mb-0">
                    Quick Action
                </h5>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-12">

                        <a
                            href="{{ route('layanan.create') }}"
                            class="text-decoration-none">

                            <div class="action-card">

                                <i class="bi bi-plus-circle text-success fs-3"></i>

                                <span class="text-dark fw-semibold">

                                    Tambah Layanan

                                </span>

                            </div>

                        </a>

                    </div>

                    <div class="col-12">

                        <a href="{{ route('produk.create') }}"
                            class="text-decoration-none">

                            <div class="action-card">

                                <i class="bi bi-bag-plus text-primary fs-3"></i>

                                <span>
                                    Tambah Produk
                                </span>

                            </div>

                        </a>

                    </div>

                    <div class="col-12">

                        <a href="#"
                            class="text-decoration-none">

                            <div class="action-card">

                                <i class="bi bi-calendar-check text-warning fs-3"></i>

                                <span>
                                    Lihat Reservasi
                                </span>

                            </div>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="card dashboard-card h-100">

            <div class="card-body">

                <h5 class="fw-semibold">

                    Ringkasan Sistem

                </h5>

                <p class="text-muted mb-0">

                    Dashboard ini digunakan untuk mengelola seluruh aktivitas Okey Pet Clinic mulai dari layanan, produk, reservasi pelanggan, pesanan, hingga pembayaran secara terintegrasi.

                </p>

            </div>

        </div>

    </div>

</div>

{{-- Tabel --}}
<div class="row mt-4 g-4">

    <div class="col-lg-6">

        <div class="card dashboard-card">

            <div class="card-header bg-white border-0">

                <h5 class="mb-0">

                    Reservasi Terbaru

                </h5>

            </div>

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>

                        <tr>

                            <th>Kode Reservasi</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($reservasiTerbaru as $item)

                        <tr>

                            <td>

                                {{ $item->kode_reservasi }}

                            </td>

                            <td>

                                <span class="badge rounded-pill text-bg-success">

                                    {{ $item->status }}

                                </span>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="2" class="text-center text-muted py-4">

                                Belum ada data reservasi

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="card dashboard-card">

            <div class="card-header bg-white border-0">

                <h5 class="mb-0">

                    Pesanan Terbaru

                </h5>

            </div>

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>

                        <tr>

                            <th>ID Pesanan</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pesananTerbaru as $item)

                        <tr>

                            <td>

                                #{{ $item->id }}

                            </td>

                            <td>

                                <span class="badge rounded-pill text-bg-primary">

                                    {{ $item->status }}

                                </span>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="2" class="text-center text-muted py-4">

                                Belum ada data pesanan

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection