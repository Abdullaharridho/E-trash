<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {

            $table->id();

            $table->foreignId('warga_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('tanggal_jual');

            // 🔥 TAMBAHAN BARU
            $table->string('tempat_penjemputan')->nullable();

            $table->enum('tipe_pengiriman', [
                'dijemput',
                'diantar'
            ])->default('dijemput');

            $table->decimal('total_berat', 10, 2)
                ->default(0);

            $table->decimal('total_harga', 12, 2)
                ->default(0);

            $table->enum('status_pengambilan', [
                'pending',
                'selesai'
            ])->default('pending');

            $table->enum('metode_pencairan', [
                'cash',
                'saldo',
                'hibah'
            ])->nullable();

            $table->enum('status_pencairan', [
                'pending',
                'disetujui',
                'ditolak',
                'selesai'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};