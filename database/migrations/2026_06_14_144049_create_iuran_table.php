<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iuran', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pengurus_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nama_iuran');

            $table->decimal('nominal', 12, 2);

            $table->date('tanggal_mulai');

            $table->date('tanggal_jatuh_tempo');

            $table->text('keterangan')
                ->nullable();

            $table->enum('status', [
                'aktif',
                'selesai'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iuran');
    }
};