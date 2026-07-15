<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penggajian_petugas', function (Blueprint $table) {

            $table->id();

            // petugas yang menerima gaji
            $table->foreignId('petugas_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // pengurus yang melakukan pembayaran
            $table->foreignId('pengurus_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('periode');

            $table->decimal('nominal', 12, 2);

            $table->enum('status', [
                'pending',
                'dibayar'
            ])->default('pending');

            $table->text('keterangan')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggajian_petugas');
    }
};