@extends('layouts.admin')

@section('title','Tambah Produk')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card dashboard-card">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    Tambah Produk

                </h5>

            </div>

            <div class="card-body">

                <form
                    action="{{ route('produk.store') }}"
                    method="POST" enctype="multipart/form-data">

                    @csrf

                    @include('admin.produk.form')

                    <div class="text-end mt-4">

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