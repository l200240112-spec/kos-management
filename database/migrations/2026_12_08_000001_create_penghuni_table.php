<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel penghuni dengan relasi unik ke kamar.
    public function up(): void
    {
        Schema::create('penghuni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kamar_id')->unique()->constrained('kamar')->restrictOnDelete();
            $table->string('nama');
            $table->string('no_hp', 20);
            $table->string('alamat_asal')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->timestamps();
        });
    }

    // Menghapus tabel penghuni.
    public function down(): void
    {
        Schema::dropIfExists('penghuni');
    }
};
