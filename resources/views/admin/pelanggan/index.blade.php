@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')

<div class="d-flex justify-content-between align-items-end mb-4">

    <div>

        <h3 class="fw-bold mb-1">Data Pelanggan</h3>

        <p class="text-muted mb-0 small">
            Daftar seluruh pelanggan yang menggunakan sistem
        </p>

    </div>

</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover table-sm align-middle mb-0">

                <thead class="table-light">

                    <tr class="small text-muted text-uppercase">

                        <th class="ps-3" width="60">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Alamat</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($customers as $key => $customer)

                    <tr>

                        <!-- NO -->
                        <td class="ps-3 small text-muted">
                            {{ $key + 1 }}
                        </td>

                        <!-- NAMA -->
                        <td class="fw-semibold small">
                            {{ $customer->nama }}
                        </td>

                        <!-- EMAIL -->
                        <td class="small">
                            {{ $customer->email }}
                        </td>

                        <!-- NO HP -->
                        <td class="small">
                            {{ $customer->nomor_hp }}
                        </td>

                        <!-- ALAMAT -->
                        <td class="small text-muted">
                            {{ $customer->alamat }}
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center py-5 text-muted">

                            <i class="bi bi-people fs-3 d-block mb-2"></i>

                            Tidak ada data pelanggan

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection