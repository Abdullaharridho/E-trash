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
        Schema::create('sembako', function (Blueprint $table) {

            $table->id();

            $table->string('nama');

            $table->string('gambar')->nullable();

            $table->decimal('harga', 12, 2);

            $table->enum('volume', ['KG', 'L']);

            $table->foreignId('pengurus_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sembako');
    }
};