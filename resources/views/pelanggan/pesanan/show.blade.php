@extends('layouts.pelanggan')

@section('title','Detail Pesanan')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">

                Detail Pesanan

            </h3>

            <div class="mb-4">

                <strong>Kode Pesanan :</strong>

                {{ $pesanan->kode_pesanan }}

            </div>

            <div class="table-responsive">

                <table class="table">

                    <thead>

                        <tr>

                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($pesanan->detailPesanan as $detail)

                        <tr>

                            <td>
                                {{ $detail->produk->nama_produk }}
                            </td>

                            <td>
                                {{ $detail->jumlah }}
                            </td>

                            <td>
                                Rp {{ number_format($detail->harga,0,',','.') }}
                            </td>

                            <td>
                                Rp {{ number_format($detail->subtotal,0,',','.') }}
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="alert alert-success">

                Total :
                <strong>

                    Rp {{ number_format($pesanan->total_harga,0,',','.') }}

                </strong>

            </div>

            <a
                href="{{ route('pesanan.riwayat') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection