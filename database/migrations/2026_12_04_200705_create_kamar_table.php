<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel kamar dengan kolom nomor, tipe, harga, dan status.
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->string('no_kamar')->unique();
            $table->string('tipe');
            $table->decimal('harga', 12, 2);
            $table->string('status')->default('tersedia');
            $table->timestamps();
        });
    }

    // Menghapus tabel kamar.
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
