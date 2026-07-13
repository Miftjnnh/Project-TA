@extends('layouts.pelanggan')

@section('title','Riwayat Pembayaran')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Riwayat Pembayaran

            </h3>

            <p class="text-muted mb-0">

                Daftar pembayaran reservasi Anda

            </p>

        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Kode Reservasi</th>
                            <th>Layanan</th>
                            <th>Jumlah</th>
                            <th>Tanggal Bayar</th>
                            <th>Status</th>
                            <th>Bukti</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pembayaran as $item)

                        <tr>

                            <td>

                                {{ $item->reservasi->kode_reservasi }}

                            </td>

                            <td>

                                {{ $item->reservasi->layanan->nama_layanan }}

                            </td>

                            <td>

                                Rp {{ number_format($item->jumlah_bayar,0,',','.') }}

                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y H:i') }}

                            </td>

                            <td>

                                @if($item->status == 'menunggu')

                                    <span class="badge bg-warning-subtle text-warning">

                                        Menunggu

                                    </span>

                                @elseif($item->status == 'diterima')

                                    <span class="badge bg-success-subtle text-success">

                                        Diterima

                                    </span>

                                @elseif($item->status == 'ditolak')

                                    <span class="badge bg-danger-subtle text-danger">

                                        Ditolak

                                    </span>

                                @endif

                            </td>

                            <td>

                                <a
                                    href="{{ asset('storage/'.$item->bukti_pembayaran) }}"
                                    target="_blank">

                                    <img
                                        src="{{ asset('storage/'.$item->bukti_pembayaran) }}"
                                        width="60"
                                        class="rounded border">

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6">

                                <div class="text-center py-5">

                                    <i class="bi bi-receipt fs-1 text-muted"></i>

                                    <p class="text-muted mt-3 mb-0">

                                        Belum ada riwayat pembayaran

                                    </p>

                                </div>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection