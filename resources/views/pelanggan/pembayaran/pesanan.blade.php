@extends('layouts.pelanggan')

@section('title','Pembayaran Pesanan')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">

                Pembayaran Pesanan

            </h3>

            <div class="alert alert-success">

                Total Pembayaran :

                <strong>

                    Rp {{ number_format($pesanan->total_harga,0,',','.') }}

                </strong>

            </div>

            <form
                action="{{ route('pembayaran.pesanan.store',$pesanan->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="mb-4">

                    <label class="form-label fw-semibold">

                        Metode Pembayaran

                    </label>

                    <select
                        id="metodePembayaran"
                        name="metode_pembayaran"
                        class="form-select">

                        <option value="Transfer Bank">

                            Transfer Bank

                        </option>

                        <option value="QRIS">

                            QRIS

                        </option>

                    </select>

                </div>

                <div
                    id="bankCard"
                    class="card border-success mb-4">

                    <div class="card-body">

                        <h5 class="text-success fw-bold">

                            Transfer Bank

                        </h5>

                        <hr>

                        <p class="mb-1">

                            Bank:
                            {{ config('payment.bank.nama_bank') }}

                        </p>

                        <h4 class="fw-bold">

                            {{ config('payment.bank.nomor_rekening') }}

                        </h4>

                        <p class="text-muted mb-0">

                            a.n
                            {{ config('payment.bank.atas_nama') }}

                        </p>

                    </div>

                </div>

                <div
                    id="qrisCard"
                    class="card border-primary mb-4"
                    style="display:none;">

                    <div class="card-body text-center">

                        <h5 class="fw-bold">

                            Scan QRIS

                        </h5>

                        <hr>

                        <img
                            src="{{ asset(config('payment.qris.gambar')) }}"
                            class="img-fluid"
                            style="max-width:250px">

                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">

                        Upload Bukti Pembayaran

                    </label>

                    <input
                        type="file"
                        name="bukti_pembayaran"
                        class="form-control">

                </div>

                <div class="d-flex gap-2">

                    <a
                        href="{{ route('pesanan.riwayat') }}"
                        class="btn btn-outline-secondary">

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn btn-success">

                        Kirim Pembayaran

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

document
.getElementById('metodePembayaran')
.addEventListener(
    'change',
    function(){

        let bank =
            document.getElementById('bankCard');

        let qris =
            document.getElementById('qrisCard');

        if(this.value === 'Transfer Bank')
        {
            bank.style.display='block';
            qris.style.display='none';
        }
        else
        {
            bank.style.display='none';
            qris.style.display='block';
        }
    }
);

</script>

@endsection