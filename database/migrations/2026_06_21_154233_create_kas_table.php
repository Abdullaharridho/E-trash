<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas', function (Blueprint $table) {
            $table->id();

            // jenis kas: pemasukan / pengeluaran
            $table->enum('jenis', ['masuk', 'keluar']);

            // nama transaksi
            $table->string('nama');

            // nominal uang
            $table->decimal('nominal', 15, 2);

            // bukti transaksi (optional)
            $table->string('gambar')->nullable();

            // relasi ke users (tanpa foreign key constraint)
            $table->unsignedBigInteger('user_id');

            // keterangan tambahan
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas');
    }
};