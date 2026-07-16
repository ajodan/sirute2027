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
        Schema::create('koperasi_cicilans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pinjaman_id')->constrained('koperasi_pinjamans')->cascadeOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->string('bukti_pembayaran')->nullable();
            $table->date('tanggal_pembayaran');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('koperasi_cicilans');
    }
};
