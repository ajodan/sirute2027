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
        // 1. Add RW & RT support to warga_details
        Schema::table('warga_details', function (Blueprint $table) {
            if (!Schema::hasColumn('warga_details', 'rw')) {
                $table->string('rw', 10)->default('RW 13')->after('user_id');
            }
            if (!Schema::hasColumn('warga_details', 'rt')) {
                $table->string('rt', 10)->default('RT 01')->after('rw');
            }
        });

        // 2. Add RT target to pengumuman
        Schema::table('pengumumen', function (Blueprint $table) {
            if (!Schema::hasColumn('pengumumen', 'rt_target')) {
                $table->string('rt_target', 20)->default('Semua RT')->after('prioritas');
            }
        });

        // 3. Add RT target to agendas
        Schema::table('agendas', function (Blueprint $table) {
            if (!Schema::hasColumn('agendas', 'rt_target')) {
                $table->string('rt_target', 20)->default('Semua RT')->after('lokasi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warga_details', function (Blueprint $table) {
            $table->dropColumn(['rw', 'rt']);
        });

        Schema::table('pengumumen', function (Blueprint $table) {
            $table->dropColumn('rt_target');
        });

        Schema::table('agendas', function (Blueprint $table) {
            $table->dropColumn('rt_target');
        });
    }
};
