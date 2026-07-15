<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencairan', function (
            Blueprint $table
        ) {

            $table->id();

            $table->foreignId('warga_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // pengurus yang memverifikasi
            $table->foreignId('pengurus_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal(
                'nominal',
                12,
                2
            );

            $table->enum(
                'metode',
                [
                    'cash',
                    'hibah'
                ]
            );

            $table->enum(
                'status',
                [
                    'pending',
                    'disetujui',
                    'ditolak',
                    'selesai'
                ]
            )
            ->default(
                'pending'
            );

            $table->timestamp(
                'tanggal_verifikasi'
            )
            ->nullable();

            $table->timestamp(
                'tanggal_pencairan'
            )
            ->nullable();

            $table->text(
                'catatan'
            )
            ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'pencairan'
        );
    }
};