@extends('layouts.pelanggan')

@section('title','Hewan Saya')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                🐾 Hewan Peliharaan Saya

            </h2>

            <p class="text-muted mb-0">

                Kelola seluruh data hewan peliharaan Anda.

            </p>

        </div>

        <a
            href="{{ route('hewan.create') }}"
            class="btn btn-success">

            <i class="bi bi-plus-circle me-1"></i>

            Tambah Hewan

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success border-0 shadow-sm">

            {{ session('success') }}

        </div>

    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            @if($hewan->count())

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Nama Hewan</th>
                            <th>Jenis</th>
                            <th>Ras</th>
                            <th>Umur</th>
                            <th width="180">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($hewan as $item)

                        <tr>

                            <td>

                                <div class="fw-semibold">

                                    {{ $item->nama_hewan }}

                                </div>

                            </td>

                            <td>

                                <span class="badge bg-success-subtle text-success">

                                    {{ $item->jenis_hewan }}

                                </span>

                            </td>

                            <td>

                                {{ $item->ras_hewan }}

                            </td>

                            <td>

                                {{ $item->umur }} Tahun

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a
                                        href="{{ route('hewan.show',$item->id) }}"
                                        class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <a
                                        href="{{ route('hewan.edit',$item->id) }}"
                                        class="btn btn-sm btn-outline-warning">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <form
                                        action="{{ route('hewan.destroy',$item->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Yakin ingin menghapus data hewan ini?')">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @else

            <div class="text-center py-5">

                <div
                    style="font-size:70px">

                    🐾

                </div>

                <h5 class="fw-bold mt-3">

                    Belum Ada Data Hewan

                </h5>

                <p class="text-muted">

                    Tambahkan hewan peliharaan Anda terlebih dahulu.

                </p>

                <a
                    href="{{ route('hewan.create') }}"
                    class="btn btn-success">

                    Tambah Hewan Pertama

                </a>

            </div>

            @endif

        </div>

    </div>

</div>

@endsection