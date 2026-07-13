@extends('layouts.admin')

@section('title','Data Pesanan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">
            Data Pesanan
        </h3>

        <p class="text-muted mb-0">
            Kelola seluruh pesanan produk pelanggan
        </p>

    </div>

</div>

@if(session('success'))

<div class="alert alert-success border-0 shadow-sm">

    {{ session('success') }}

</div>

@endif
<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-2">

        <div class="table-responsive">

            <table class="table table-sm table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr class="small text-muted">

                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pesanan as $item)

                    <tr>

                        <td class="fw-semibold small">
                            {{ $item->kode_pesanan }}
                        </td>

                        <td class="small">
                            {{ $item->user->nama }}
                        </td>

                        <td class="small fw-semibold text-primary">
                            Rp {{ number_format($item->total_harga,0,',','.') }}
                        </td>

                        <td>

                            @if($item->status == 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif($item->status == 'diproses')
                                <span class="badge bg-info text-dark">Diproses</span>
                            @elseif($item->status == 'dikirim')
                                <span class="badge bg-primary">Dikirim</span>
                            @elseif($item->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($item->status == 'dibatalkan')
                                <span class="badge bg-danger">Dibatalkan</span>
                            @endif

                        </td>

                        <td>

                            <form action="{{ route('admin.pesanan.status',$item->id) }}" method="POST">
                                @csrf

                                <div class="d-flex gap-2">

                                    <select name="status" class="form-select form-select-sm">

                                        <option value="menunggu">Menunggu</option>
                                        <option value="diproses">Diproses</option>
                                        <option value="dikirim">Dikirim</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="dibatalkan">Dibatalkan</option>

                                    </select>

                                    <button class="btn btn-sm btn-success">
                                        OK
                                    </button>

                                </div>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Belum ada pesanan
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection