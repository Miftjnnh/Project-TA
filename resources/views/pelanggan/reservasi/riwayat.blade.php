@extends('layouts.pelanggan')

@section('title','Riwayat Reservasi')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">
            Riwayat Reservasi
        </h3>

        <a
            href="{{ route('reservasi.index') }}"
            class="btn btn-outline-success">

            Reservasi Baru

        </a>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Kode</th>
                        <th>Hewan</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Total</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($reservasi as $item)

                    <tr>

                        <td>{{ $item->kode_reservasi }}</td>

                        <td>{{ $item->hewan->nama_hewan }}</td>

                        <td>{{ $item->layanan->nama_layanan }}</td>

                        <td>
                            {{ $item->tanggal_reservasi }}
                        </td>

                        <td>

                            @if($item->status == 'menunggu')
                                <span class="badge bg-warning-subtle text-warning">
                                    Menunggu
                                </span>
                            @elseif($item->status == 'diproses')
                                <span class="badge bg-info-subtle text-info">
                                    Diproses
                                </span>
                            @elseif($item->status == 'selesai')
                                <span class="badge bg-success-subtle text-success">
                                    Selesai
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">
                                    Dibatalkan
                                </span>
                            @endif

                        </td>

                        <td>

                            Rp {{ number_format($item->total_biaya,0,',','.') }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center py-4">

                            Belum ada reservasi

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection