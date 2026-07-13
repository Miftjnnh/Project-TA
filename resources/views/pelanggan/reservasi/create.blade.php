@extends('layouts.pelanggan')

@section('title','Buat Reservasi')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">

                        Reservasi Layanan

                    </h4>

                    <form
                        action="{{ route('reservasi.store') }}"
                        method="POST">

                        @csrf

                        <input
                            type="hidden"
                            name="layanan_id"
                            value="{{ $layanan->id }}">

                        <div class="mb-3">

                            <label class="form-label">

                                Layanan

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $layanan->nama_layanan }}"
                                readonly>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Hewan Peliharaan

                            </label>

                            <select
                                name="hewan_id"
                                class="form-select"
                                required>

                                <option value="">
                                    Pilih Hewan
                                </option>

                                @foreach($hewan as $item)

                                <option value="{{ $item->id }}">

                                    {{ $item->nama_hewan }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Tanggal

                                </label>

                                <input
                                    type="date"
                                    name="tanggal_reservasi"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Jam

                                </label>

                                <input
                                    type="time"
                                    name="jam_reservasi"
                                    class="form-control"
                                    required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Catatan

                            </label>

                            <textarea
                                name="catatan"
                                rows="3"
                                class="form-control"></textarea>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success">

                            Simpan Reservasi

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection