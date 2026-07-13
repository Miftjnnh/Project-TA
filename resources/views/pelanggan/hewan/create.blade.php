@extends('layouts.pelanggan')

@section('title','Tambah Hewan')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="mb-4">

                        <h3 class="fw-bold text-success">

                            🐾 Tambah Hewan Peliharaan

                        </h3>

                        <p class="text-muted mb-0">

                            Lengkapi data hewan peliharaan yang akan digunakan untuk reservasi layanan di Okey Pet Clinic.

                        </p>

                    </div>

                    <form
                        action="{{ route('hewan.store') }}"
                        method="POST">

                        @csrf

                        @include('pelanggan.hewan.form')

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a
                                href="{{ route('hewan.index') }}"
                                class="btn btn-outline-secondary">

                                Kembali

                            </a>

                            <button
                                type="submit"
                                class="btn btn-success">

                                Simpan Data

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection