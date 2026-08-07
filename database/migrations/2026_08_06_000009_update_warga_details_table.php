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
            if (!Schema::hasColumn('warga_details', 'kartu_keluarga_id')) {
                $table->foreignId('kartu_keluarga_id')->nullable()->after('user_id')->constrained('kartu_keluargas')->nullOnDelete();
            }

            if (Schema::hasColumn('warga_details', 'blok_rumah')) {
                $table->dropColumn('blok_rumah');
            }

            if (Schema::hasColumn('warga_details', 'alamat')) {
                $table->dropColumn('alamat');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warga_details', function (Blueprint $table) {
            if (Schema::hasColumn('warga_details', 'kartu_keluarga_id')) {
                $table->dropForeign(['kartu_keluarga_id']);
                $table->dropColumn('kartu_keluarga_id');
            }

            if (!Schema::hasColumn('warga_details', 'blok_rumah')) {
                $table->string('blok_rumah', 30)->nullable();
            }

            if (!Schema::hasColumn('warga_details', 'alamat')) {
                $table->text('alamat')->nullable();
            }
        });
    }
};
