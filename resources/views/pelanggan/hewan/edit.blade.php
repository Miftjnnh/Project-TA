@extends('layouts.pelanggan')

@section('title','Edit Hewan')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="mb-4">

                        <h3 class="fw-bold text-success">

                            ✏️ Edit Hewan Peliharaan

                        </h3>

                        <p class="text-muted mb-0">

                            Perbarui informasi hewan peliharaan Anda.

                        </p>

                    </div>

                    <form
                        action="{{ route('hewan.update',$hewan->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        @include('pelanggan.hewan.form')

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a
                                href="{{ route('hewan.index') }}"
                                class="btn btn-outline-secondary">

                                Batal

                            </a>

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