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
        Schema::table('bank_sampahs', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()->constrained('bank_sampah_kategoris')->nullOnDelete();
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->date('tanggal')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bank_sampahs', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn(['kategori_id', 'status', 'tanggal']);
        });
    }
};
