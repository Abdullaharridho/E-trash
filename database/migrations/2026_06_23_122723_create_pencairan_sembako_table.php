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
        Schema::create('pencairan_sembako', function (Blueprint $table) {
    $table->id();

    $table->foreignId('warga_id')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->foreignId('pengurus_id')
        ->nullable()
        ->constrained('users')
        ->nullOnDelete();

    $table->foreignId('sembako_id')
        ->constrained('sembako')
        ->cascadeOnDelete();

    $table->integer('jumlah')->default(1);

    $table->integer('total_harga');

    $table->enum('status', [
        'pending',
        'approved',
        'rejected'
    ])->default('pending');

    $table->timestamp('tanggal_verifikasi')->nullable();
    $table->timestamp('tanggal_pencairan')->nullable();

    $table->text('catatan')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pencairan_sembako');
    }
};
