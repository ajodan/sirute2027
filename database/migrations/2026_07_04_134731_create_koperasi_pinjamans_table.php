<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koperasi_pinjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('koperasi_anggotas')->cascadeOnDelete();
            $table->decimal('jumlah_pinjaman', 15, 2);
            $table->integer('tenor_bulan');
            $table->decimal('bunga_persen', 5, 2)->default(0); // flat interest
            $table->decimal('total_kembali', 15, 2);
            $table->decimal('cicilan_per_bulan', 15, 2);
            $table->date('tanggal_pengajuan');
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'lunas'])->default('pending');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koperasi_pinjamans');
    }
};
