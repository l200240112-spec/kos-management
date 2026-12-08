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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kamar_id')->constrained('kamar')->restrictOnDelete();
            $table->foreignId('penghuni_id')->nullable()->constrained('penghuni')->nullOnDelete();
            $table->string('nama_pengirim');
            $table->string('bukti_bayar');
            $table->string('status')->default('menunggu_validasi');
            $table->decimal('nominal', 12, 2)->nullable();
            $table->string('periode')->nullable();
            $table->timestamp('divalidasi_pada')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
