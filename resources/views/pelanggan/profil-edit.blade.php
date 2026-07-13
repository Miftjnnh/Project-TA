@extends('layouts.pelanggan')

@section('title','Edit Profil')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <div class="d-flex justify-content-between align-items-center">

                        <h5 class="mb-0">

                            Edit Profil

                        </h5>

                        <a
                            href="{{ route('profil.index') }}"
                            class="btn btn-outline-secondary btn-sm">

                            Kembali

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <form
                        @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                        @endif
                        action="{{ route('profil.update') }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Nama Lengkap

                                </label>

                                <input
                                    type="text"
                                    name="nama"
                                    class="form-control"
                                    value="{{ old('nama', auth()->user()->nama) }}"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Email

                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email', auth()->user()->email) }}"
                                    required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Nomor HP

                            </label>

                            <input
                                type="text"
                                name="nomor_hp"
                                class="form-control"
                                value="{{ old('nomor_hp', auth()->user()->nomor_hp) }}"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Alamat

                            </label>

                            <textarea
                                name="alamat"
                                rows="4"
                                class="form-control"
                                required>{{ old('alamat', auth()->user()->alamat) }}</textarea>

                        </div>

                        <div class="text-end">

                            <button
                                type="submit"
                                class="btn btn-success">

                                Simpan Perubahan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection