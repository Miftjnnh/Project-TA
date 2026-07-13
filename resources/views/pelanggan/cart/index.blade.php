@extends('layouts.pelanggan')

@section('title','Keranjang')

@section('content')

<div class="container py-4">

    <h3>Keranjang Belanja</h3>

    @if(session('cart'))
        <div class="card mt-3">
            <div class="card-body">

                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php $total = 0; @endphp

                        @foreach(session('cart') as $item)
                            @php $total += $item['subtotal']; @endphp

                            <tr>
                                <td>{{ $item['nama'] }}</td>
                                <td>Rp {{ number_format($item['harga'],0,',','.') }}</td>

                                <td>
                                    <form action="{{ route('cart.update', $item['id']) }}" method="POST">
                                        @csrf
                                        <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="form-control w-50">
                                    </form>
                                </td>

                                <td>Rp {{ number_format($item['subtotal'],0,',','.') }}</td>

                                <td>
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

                <h5>Total: Rp {{ number_format($total,0,',','.') }}</h5>

            </div>
        </div>

    @else
        <p>Keranjang kosong</p>
    @endif

</div>

@endsection
