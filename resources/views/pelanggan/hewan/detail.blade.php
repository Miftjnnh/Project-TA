@extends('layouts.pelanggan')

@section('title','Detail Hewan')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="mb-4">

                        <h3 class="fw-bold text-success">

                            🐾 Detail Hewan

                        </h3>

                        <p class="text-muted mb-0">

                            Informasi lengkap hewan peliharaan Anda.

                        </p>

                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <div class="border rounded p-3">

                                <small class="text-muted">

                                    Nama Hewan

                                </small>

                                <div class="fw-semibold">

                                    {{ $hewan->nama_hewan }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="border rounded p-3">

                                <small class="text-muted">

                                    Jenis Hewan

                                </small>

                                <div class="fw-semibold">

                                    {{ $hewan->jenis_hewan }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="border rounded p-3">

                                <small class="text-muted">

                                    Ras Hewan

                                </small>

                                <div class="fw-semibold">

                                    {{ $hewan->ras_hewan }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="border rounded p-3">

                                <small class="text-muted">

                                    Jenis Kelamin

                                </small>

                                <div class="fw-semibold">

                                    {{ $hewan->jenis_kelamin }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="border rounded p-3">

                                <small class="text-muted">

                                    Umur

                                </small>

                                <div class="fw-semibold">

                                    {{ $hewan->umur }} Tahun

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="mt-4">

                        <label class="text-muted mb-2">

                            Catatan Tambahan

                        </label>

                        <div class="border rounded p-3 bg-light">

                            {{ $hewan->catatan ?: 'Tidak ada catatan.' }}

                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a
                            href="{{ route('hewan.index') }}"
                            class="btn btn-outline-secondary">

                            Kembali

                        </a>

                        <a
                            href="{{ route('hewan.edit',$hewan->id) }}"
                            class="btn btn-success">

                            Edit Hewan

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection