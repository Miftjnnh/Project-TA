@extends('layouts.admin')

@section('title','Pembayaran')

@section('content')

<div class="d-flex justify-content-between align-items-end mb-4">

    <div>

        <h3 class="fw-bold mb-1">Verifikasi Pembayaran</h3>

        <p class="text-muted mb-0 small">
            Kelola dan verifikasi seluruh pembayaran pelanggan
        </p>

    </div>

</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr class="small text-muted text-uppercase">

                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Tipe</th>
                        <th>Metode</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th class="text-center" style="width:200px;">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pembayaran as $item)

                    <tr>

                        <!-- KODE -->
                        <td class="fw-semibold small">

                            @if($item->reservasi_id)
                                {{ $item->reservasi->kode_reservasi }}
                            @else
                                {{ $item->pesanan->kode_pesanan }}
                            @endif

                        </td>

                        <!-- PELANGGAN -->
                        <td class="small">

                            @if($item->reservasi_id)
                                {{ $item->reservasi->user->nama }}
                            @else
                                {{ $item->pesanan->user->nama }}
                            @endif

                        </td>

                        <!-- TOTAL -->
                        <td class="small fw-semibold text-primary">
                            Rp {{ number_format($item->jumlah_bayar,0,',','.') }}
                        </td>

                        <!-- TIPE -->
                        <td>
                            @if($item->reservasi_id)
                                <span class="badge bg-info text-dark">Reservasi</span>
                            @else
                                <span class="badge bg-primary">Pesanan</span>
                            @endif
                        </td>

                        <!-- METODE -->
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $item->metode_pembayaran }}
                            </span>
                        </td>

                        <!-- BUKTI -->
                        <td>
                            <a
                                href="{{ asset('storage/'.$item->bukti_pembayaran) }}"
                                target="_blank"
                                class="btn btn-sm btn-outline-secondary">

                                <i class="bi bi-eye"></i> Lihat

                            </a>
                        </td>

                        <!-- STATUS -->
                        <td>

                            <span class="badge
                                @if($item->status == 'pending') bg-warning text-dark
                                @elseif($item->status == 'diterima') bg-success
                                @elseif($item->status == 'ditolak') bg-danger
                                @else bg-secondary
                                @endif
                            ">
                                {{ ucfirst($item->status) }}
                            </span>

                        </td>

                        <!-- AKSI -->
                        <td>

                            <form action="{{ route('admin.pembayaran.verifikasi',$item->id) }}" method="POST">
                                @csrf

                                <div class="d-flex gap-2">

                                    <select name="status" class="form-select form-select-sm">

                                        <option value="diterima">Diterima</option>
                                        <option value="ditolak">Ditolak</option>

                                    </select>

                                    <button class="btn btn-sm btn-outline-success">
                                        Simpan
                                    </button>

                                </div>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center py-5 text-muted">

                            <i class="bi bi-cash-stack fs-3 d-block mb-2"></i>

                            Belum ada pembayaran

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection