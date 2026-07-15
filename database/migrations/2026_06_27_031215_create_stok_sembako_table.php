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
        Schema::create('stok_sembako', function (Blueprint $table) {

            $table->id();

            $table->foreignId('sembako_id')
                ->constrained('sembako')
                ->cascadeOnDelete();

            $table->foreignId('pengurus_id')
                ->constrained('users')
                ->cascadeOnDelete();
$table->enum('jenis', ['masuk', 'keluar'])
          ->default('masuk');
            // Jumlah stok yang ditambahkan
            $table->decimal('jumlah', 10, 2);

            // Harga beli per KG/L
            $table->decimal('harga_beli', 12, 2);

            // Total pembelian
            $table->decimal('total', 12, 2);

            // Opsional
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_sembako');
    }
};