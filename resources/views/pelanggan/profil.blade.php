@extends('layouts.pelanggan')

@section('title','Profil Saya')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center p-4">

                    <div
                        class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                        style="width:100px;height:100px;font-size:40px;">

                        {{ strtoupper(substr(auth()->user()->nama,0,1)) }}

                    </div>

                    <h3 class="fw-bold">

                        {{ auth()->user()->nama }}

                    </h3>

                    <p class="text-muted">

                        {{ auth()->user()->email }}

                    </p>

                </div>

            </div>

            <div class="card border-0 shadow-sm mt-4">

                <div class="card-body">

                    <h5 class="mb-4">

                        Informasi Akun

                    </h5>

                    <table class="table table-borderless">

                        <tr>

                            <th width="200">

                                Nama Lengkap

                            </th>

                            <td>

                                {{ auth()->user()->nama }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Email

                            </th>

                            <td>

                                {{ auth()->user()->email }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Nomor HP

                            </th>

                            <td>

                                {{ auth()->user()->nomor_hp }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Alamat

                            </th>

                            <td>

                                {{ auth()->user()->alamat }}

                            </td>

                        </tr>

                    </table>

                    <div class="text-end">

                        <a
                            href="{{ route('profil.edit') }}"
                            class="btn btn-success">

                            Edit Profil

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection