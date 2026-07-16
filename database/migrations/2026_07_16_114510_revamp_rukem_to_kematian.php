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
        Schema::dropIfExists('rukem_bookings');
        Schema::dropIfExists('rukems');

        Schema::create('laporan_kematians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelapor_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_almarhum');
            $table->date('tanggal_meninggal');
            $table->string('penyebab')->nullable();
            $table->string('tempat_pemakaman')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['pending', 'diverifikasi'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kematians');

        Schema::create('rukems', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruang');
            $table->text('fasilitas')->nullable();
            $table->timestamps();
        });

        Schema::create('rukem_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rukem_id')->constrained('rukems')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }
};
