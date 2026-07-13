@extends('layouts.admin')

@section('title','Detail Layanan')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-9">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white border-0 py-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h4 class="fw-bold mb-1">

                            {{ $layanan->nama_layanan }}

                        </h4>

                        <span class="text-muted">

                            Detail Informasi Layanan

                        </span>

                    </div>

                    <div>

                        @if($layanan->status)

                            <span class="badge bg-success-subtle text-success px-3 py-2">

                                Aktif

                            </span>

                        @else

                            <span class="badge bg-danger-subtle text-danger px-3 py-2">

                                Tidak Aktif

                            </span>

                        @endif

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="border rounded-3 p-3 h-100">

                            <small class="text-muted d-block mb-1">

                                Nama Layanan

                            </small>

                            <div class="fw-semibold">

                                {{ $layanan->nama_layanan }}

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="border rounded-3 p-3 h-100">

                            <small class="text-muted d-block mb-1">

                                Kategori

                            </small>

                            <div class="fw-semibold">

                                {{ $layanan->kategori_layanan }}

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="border rounded-3 p-3 h-100">

                            <small class="text-muted d-block mb-1">

                                Harga Layanan

                            </small>

                            <div class="fw-semibold text-success">

                                Rp {{ number_format($layanan->harga,0,',','.') }}

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="border rounded-3 p-3 h-100">

                            <small class="text-muted d-block mb-1">

                                Durasi

                            </small>

                            <div class="fw-semibold">

                                {{ $layanan->durasi_menit }} Menit

                            </div>

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="border rounded-3 p-3">

                            <small class="text-muted d-block mb-2">

                                Deskripsi Layanan

                            </small>

                            <div>

                                {{ $layanan->deskripsi ?: '-' }}

                            </div>

                        </div>

                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a
                        href="{{ route('layanan.index') }}"
                        class="btn btn-light border">

                        <i class="bi bi-arrow-left me-2"></i>

                        Kembali

                    </a>

                    <a
                        href="{{ route('layanan.edit',$layanan->id) }}"
                        class="btn btn-success">

                        <i class="bi bi-pencil-square me-2"></i>

                        Edit Layanan

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection