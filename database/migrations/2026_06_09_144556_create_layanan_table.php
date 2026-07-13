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
        Schema::create('layanan', function (Blueprint $table) {

            $table->id();

            $table->string('nama_layanan');

            $table->string('kategori_layanan');

            $table->text('deskripsi')->nullable();

            $table->decimal('harga', 12, 2);

            $table->integer('durasi_menit')->nullable();

            $table->string('gambar')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
