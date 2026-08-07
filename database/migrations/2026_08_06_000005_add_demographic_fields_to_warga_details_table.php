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
        Schema::table('warga_details', function (Blueprint $table) {
            if (!Schema::hasColumn('warga_details', 'nik')) {
                $table->string('nik', 20)->nullable()->after('user_id');
                $table->string('tempat_lahir', 100)->nullable()->after('nik');
                $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
                $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('tanggal_lahir');
                
                $table->foreignId('agama_id')->nullable()->after('jenis_kelamin')->constrained('agamas')->nullOnDelete();
                $table->foreignId('status_perkawinan_id')->nullable()->after('agama_id')->constrained('status_perkawinans')->nullOnDelete();
                $table->foreignId('hubungan_keluarga_id')->nullable()->after('status_perkawinan_id')->constrained('hubungan_keluargas')->nullOnDelete();
                $table->foreignId('pekerjaan_id')->nullable()->after('hubungan_keluarga_id')->constrained('pekerjaans')->nullOnDelete();
                $table->foreignId('status_penduduk_id')->nullable()->after('pekerjaan_id')->constrained('status_penduduks')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warga_details', function (Blueprint $table) {
            $table->dropForeign(['status_penduduk_id']);
            $table->dropForeign(['pekerjaan_id']);
            $table->dropForeign(['hubungan_keluarga_id']);
            $table->dropForeign(['status_perkawinan_id']);
            $table->dropForeign(['agama_id']);

            $table->dropColumn([
                'nik',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama_id',
                'status_perkawinan_id',
                'hubungan_keluarga_id',
                'pekerjaan_id',
                'status_penduduk_id',
            ]);
        });
    }
};
