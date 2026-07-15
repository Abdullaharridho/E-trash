<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_perum', function (Blueprint $table) {

            $table->id();

            // siapa yang menginput
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // nama pengeluaran
            $table->string('nama_transaksi');

            // nominal pengeluaran
            $table->decimal('nominal', 12, 2);

            // tanggal transaksi
            $table->date('tanggal');

            // bukti transaksi
            $table->string('gambar')
                ->nullable();

            // keterangan tambahan
            $table->text('keterangan')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_perum');
    }
};