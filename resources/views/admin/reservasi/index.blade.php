@extends('layouts.admin')

@section('title','Data Reservasi')

@section('content')


<div class="d-flex justify-content-between align-items-end mb-4">

    <div>

        <h3 class="fw-bold mb-1">Data Reservasi</h3>

        <p class="text-muted mb-0 small">
            Kelola seluruh reservasi pelanggan
        </p>

    </div>

</div>

@if(session('success'))

<div class="alert alert-success border-0 shadow-sm rounded-3 py-2">
    {{ session('success') }}
</div>

@endif

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-2 p-md-3">

        <div class="table-responsive">

            <table class="table table-hover table-sm align-middle mb-0">

                <thead class="table-light">

                    <tr class="small text-muted">

                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Hewan</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-center" width="220">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($reservasi as $r)

                    <tr>

                        <!-- KODE -->
                        <td class="fw-semibold small">
                            {{ $r->kode_reservasi }}
                        </td>

                        <!-- PELANGGAN -->
                        <td class="small">
                            {{ $r->user->nama }}
                        </td>

                        <!-- HEWAN -->
                        <td class="small">
                            {{ $r->hewan->nama_hewan }}
                        </td>

                        <!-- LAYANAN -->
                        <td class="small">
                            {{ $r->layanan->nama_layanan }}
                        </td>

                        <!-- TANGGAL -->
                        <td class="small text-muted">
                            {{ \Carbon\Carbon::parse($r->tanggal_reservasi)->format('d M Y') }}
                        </td>

                        <!-- STATUS -->
                        <td>

                            @if($r->status == 'menunggu')

                                <span class="badge bg-warning text-dark">
                                    Menunggu
                                </span>

                            @elseif($r->status == 'diproses')

                                <span class="badge bg-info text-dark">
                                    Diproses
                                </span>

                            @elseif($r->status == 'selesai')

                                <span class="badge bg-success">
                                    Selesai
                                </span>

                            @elseif($r->status == 'dibatalkan')

                                <span class="badge bg-danger">
                                    Dibatalkan
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ $r->status }}
                                </span>

                            @endif

                        </td>

                        <!-- AKSI -->
                        <td>

                            <form
                                action="{{ route('admin.reservasi.status',$r->id) }}"
                                method="POST">

                                @csrf

                                <div class="d-flex gap-2">

                                    <select
                                        name="status"
                                        class="form-select form-select-sm">

                                        <option value="menunggu" {{ $r->status == 'menunggu' ? 'selected' : '' }}>
                                            Menunggu
                                        </option>

                                        <option value="diproses" {{ $r->status == 'diproses' ? 'selected' : '' }}>
                                            Diproses
                                        </option>

                                        <option value="selesai" {{ $r->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>

                                        <option value="dibatalkan" {{ $r->status == 'dibatalkan' ? 'selected' : '' }}>
                                            Dibatalkan
                                        </option>

                                    </select>

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-success">

                                        <i class="bi bi-check-lg"></i>

                                    </button>

                                </div>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center py-5 text-muted small">

                            <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>

                            Belum ada data reservasi

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection