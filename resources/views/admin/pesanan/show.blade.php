@extends('layouts.admin')

@section('title','Detail Pesanan')

@section('content')

<div class="mb-4">

    <a
        href="{{ route('admin.pesanan.index') }}"
        class="btn btn-light border">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

</div>

<div class="card dashboard-card border-0 shadow-sm">

    <div class="card-body p-4">

        <h3 class="fw-bold mb-4">

            Detail Pesanan

        </h3>

        <div class="row">

            <div class="col-md-6">

                <table class="table">

                    <tr>
                        <th>Kode Pesanan</th>
                        <td>{{ $pesanan->kode_pesanan }}</td>
                    </tr>

                    <tr>
                        <th>Pelanggan</th>
                        <td>{{ $pesanan->user->nama }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{{ ucfirst($pesanan->status) }}</td>
                    </tr>

                    <tr>
                        <th>Total</th>
                        <td>
                            Rp {{ number_format($pesanan->total_harga,0,',','.') }}
                        </td>
                    </tr>

                </table>

            </div>

            <div class="col-md-6">

                <table class="table">

                    <tr>
                        <th>Metode</th>
                        <td>
                            {{ $pesanan->pembayaran->metode_pembayaran ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Status Bayar</th>
                        <td>
                            {{ $pesanan->pembayaran->status ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Bukti</th>
                        <td>

                            @if($pesanan->pembayaran)

                                <a
                                    href="{{ asset('storage/'.$pesanan->pembayaran->bukti_pembayaran) }}"
                                    target="_blank">

                                    Lihat Bukti

                                </a>

                            @endif

                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<div class="card dashboard-card border-0 shadow-sm mt-4">

    <div class="card-body">

        <h5 class="fw-bold mb-3">

            Produk Dipesan

        </h5>

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>

                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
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
                            Rp {{ number_format($detail->harga,0,',','.') }}
                        </td>

                        <td>
                            {{ $detail->jumlah }}
                        </td>

                        <td>
                            Rp {{ number_format($detail->subtotal,0,',','.') }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection