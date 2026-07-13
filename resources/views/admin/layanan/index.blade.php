@extends('layouts.admin')

@section('title','Layanan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">
            Data Layanan
        </h3>

        <p class="text-muted mb-0">
            Kelola seluruh layanan klinik.
        </p>

    </div>

    <a
        href="{{ route('layanan.create') }}"
        class="btn btn-success">

        <i class="bi bi-plus-circle me-2"></i>

        Tambah Layanan

    </a>

</div>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-2 p-md-3">

        <div class="table-responsive">

            <table class="table table-hover table-sm align-middle mb-0">

                <thead class="table-light">

                    <tr class="small text-muted">

                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th class="text-center" width="160">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($layanan as $item)

                    <tr>

                        <!-- NAMA -->
                        <td class="fw-semibold small">
                            {{ $item->nama_layanan }}
                        </td>

                        <!-- KATEGORI -->
                        <td>
                            <span class="badge bg-light text-dark border small">
                                {{ $item->kategori_layanan }}
                            </span>
                        </td>

                        <!-- HARGA -->
                        <td class="small fw-semibold text-primary">
                            Rp {{ number_format($item->harga,0,',','.') }}
                        </td>

                        <!-- DURASI -->
                        <td class="small">
                            {{ $item->durasi_menit }} Menit
                        </td>

                        <!-- STATUS -->
                        <td>

                            @if($item->status)

                            <span class="badge bg-success-subtle text-success px-2 py-1">
                                Aktif
                            </span>

                            @else

                            <span class="badge bg-danger-subtle text-danger px-2 py-1">
                                Nonaktif
                            </span>

                            @endif

                        </td>

                        <!-- AKSI -->
                        <td class="text-center">

                            <div class="btn-group btn-group-sm">

                                <a
                                    href="{{ route('layanan.show',$item->id) }}"
                                    class="btn btn-outline-info">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a
                                    href="{{ route('layanan.edit',$item->id) }}"
                                    class="btn btn-outline-warning">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form
                                    action="{{ route('layanan.destroy',$item->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Hapus layanan?')"
                                        class="btn btn-outline-danger">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center py-4 text-muted small">

                            Belum ada data layanan

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection