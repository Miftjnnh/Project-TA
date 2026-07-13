@extends('layouts.admin')

@section('title','Data Produk')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

    <div>

        <h3 class="fw-bold mb-1">
            Data Produk
        </h3>

        <p class="text-muted mb-0">
            Kelola seluruh produk dan obat yang tersedia.
        </p>

    </div>

    <a
        href="{{ route('produk.create') }}"
        class="btn btn-success shadow-sm px-3">

        <i class="bi bi-plus-circle me-2"></i>

        Tambah Produk

    </a>

</div>

@if(session('success'))

<div class="alert alert-success border-0 shadow-sm rounded-3">

    {{ session('success') }}

</div>

@endif

<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-2 p-md-3">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0 table-sm">

                <thead class="table-light">

                    <tr class="small text-muted">

                        <th class="ps-2">Nama Produk</th>
                        <th>Gambar</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-center" width="120">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($produk as $item)

                    <tr>

                        <!-- Nama -->
                        <td class="ps-2">
                            <div class="fw-semibold small">
                                {{ $item->nama_produk }}
                            </div>
                        </td>

                        <!-- Gambar -->
                        <td>
                            @if($item->gambar)
                            <img
                                src="{{ Storage::url($item->gambar) }}"
                                class="rounded"
                                style="width: 45px; height: 45px; object-fit: cover;">
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                        </td>

                        <!-- Kategori -->
                        <td>
                            <span class="badge bg-light text-dark border small">
                                {{ $item->kategori_produk }}
                            </span>
                        </td>

                        <!-- Harga -->
                        <td class="small fw-semibold text-primary">
                            Rp {{ number_format($item->harga,0,',','.') }}
                        </td>

                        <!-- Stok -->
                        <td>
                            <span class="badge bg-secondary-subtle text-dark">
                                {{ $item->stok }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td>
                            @if($item->status)
                            <span class="badge bg-success-subtle text-success">
                                Aktif
                            </span>
                            @else
                            <span class="badge bg-danger-subtle text-danger">
                                Off
                            </span>
                            @endif
                        </td>

                        <!-- Aksi -->
                        <td class="text-center">

                            <div class="btn-group btn-group-sm">

                                <a href="{{ route('produk.show',$item->id) }}"
                                    class="btn btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('produk.edit',$item->id) }}"
                                    class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('produk.destroy',$item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-outline-danger"
                                        onclick="return confirm('Hapus produk ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted small">
                            Belum ada data produk
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination lebih rapat -->
        <div class="px-2 py-2 border-top">

            {{ $produk->links() }}

        </div>

    </div>

</div>

@endsection