@extends('layouts.admin')

@section('title','Tambah Layanan')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card dashboard-card">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    Tambah Layanan

                </h5>

            </div>

            <div class="card-body">

                <form
                    action="{{ route('layanan.store') }}"
                    method="POST">

                    @csrf

                    @include('admin.layanan.form')

                    <div class="mt-4 text-end">

                        <a
                            href="{{ route('layanan.index') }}"
                            class="btn btn-light">

                            Kembali

                        </a>

                        <button
                            type="submit"
                            class="btn btn-success">

                            Simpan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection