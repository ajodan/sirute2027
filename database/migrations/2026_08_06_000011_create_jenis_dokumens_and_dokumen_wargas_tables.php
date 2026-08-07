<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Table jenis_dokumens
        if (!Schema::hasTable('jenis_dokumens')) {
            Schema::create('jenis_dokumens', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('keterangan')->nullable();
                $table->timestamps();
            });

            // Insert initial master data jenis dokumen
            DB::table('jenis_dokumens')->insert([
                ['nama' => 'Kartu Keluarga (KK)', 'keterangan' => 'Scan / Foto Dokumen Fisik Kartu Keluarga', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'KTP Kepala Keluarga', 'keterangan' => 'Scan / Foto KTP Kepala Keluarga', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'KTP Anggota Keluarga', 'keterangan' => 'Scan / Foto KTP Istri atau Anak', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Akta Kelahiran', 'keterangan' => 'Scan / Foto Akta Kelahiran Anak', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Buku Nikah / Akta Perkawinan', 'keterangan' => 'Scan / Foto Buku Nikah / Akta Nikah', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Sertifikat Rumah / PBB', 'keterangan' => 'Dokumen Kepemilikan atau PBB Tempat Tinggal', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'BPJS / KIS', 'keterangan' => 'Scan / Foto Kartu BPJS / KIS Keluarga', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Dokumen Pendukung Lainnya', 'keterangan' => 'Dokumen atau Surat Penting Lainnya', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 2. Table dokumen_wargas
        if (!Schema::hasTable('dokumen_wargas')) {
            Schema::create('dokumen_wargas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kartu_keluarga_id')->constrained('kartu_keluargas')->cascadeOnDelete();
                $table->foreignId('jenis_dokumen_id')->nullable()->constrained('jenis_dokumens')->nullOnDelete();
                $table->string('nama_dokumen', 255);
                $table->string('file_dokumen', 255);
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_wargas');
        Schema::dropIfExists('jenis_dokumens');
    }
};
