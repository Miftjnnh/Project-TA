@extends('layouts.admin')

@section('title','Edit Produk')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card dashboard-card">

            <div class="card-header bg-white">

                <h5 class="mb-0">

                    Edit Produk

                </h5>

            </div>

            <div class="card-body">

                <form
                    action="{{ route('produk.update',$produk->id) }}"
                   method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    @include('admin.produk.form')

                    <div class="text-end mt-4">

                        <button
                            type="submit"
                            class="btn btn-success">

                            Update

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection