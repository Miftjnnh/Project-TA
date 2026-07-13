<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {

            $table->id();

            $table->foreignId('reservasi_id')
                ->nullable()
                ->constrained('reservasi')
                ->nullOnDelete();

            $table->foreignId('pesanan_id')
                ->nullable()
                ->constrained('pesanan')
                ->nullOnDelete();

            $table->string('metode_pembayaran');

            $table->decimal('jumlah_bayar', 12, 2);

            $table->string('bukti_pembayaran')->nullable();

            $table->dateTime('tanggal_bayar')->nullable();

            $table->enum('status', [
                'menunggu',
                'diterima',
                'ditolak'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
