@extends('layouts.admin')

@section('title','Manajemen User')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">
            Manajemen User
        </h3>

        <p class="text-muted mb-0">
            Kelola akun admin dan pelanggan
        </p>

    </div>

    <a
        href="{{ route('user.create') }}"
        class="btn btn-success">

        <i class="bi bi-plus-circle me-2"></i>

        Tambah User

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
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-center" width="160">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($user as $item)

                    <tr>

                        <td class="fw-semibold small">

                            {{ $item->nama }}

                        </td>

                        <td class="small text-muted">

                            {{ $item->email }}

                        </td>

                        <td>

                            @if($item->role == 'admin')

                            <span class="badge bg-danger-subtle text-danger px-2 py-1">

                                Admin

                            </span>

                            @else

                            <span class="badge bg-primary-subtle text-primary px-2 py-1">

                                Pelanggan

                            </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <div class="btn-group btn-group-sm">

                                <a
                                    href="{{ route('user.show',$item->id) }}"
                                    class="btn btn-outline-info">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a
                                    href="{{ route('user.edit',$item->id) }}"
                                    class="btn btn-outline-warning">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form
                                    action="{{ route('user.destroy',$item->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Hapus user?')"
                                        class="btn btn-outline-danger">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="4"
                            class="text-center py-4 text-muted small">

                            Belum ada data user

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection