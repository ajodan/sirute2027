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
        if (!Schema::hasTable('pendidikans')) {
            Schema::create('pendidikans', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->timestamps();
            });

            // Seed initial data pendidikan terakhir
            DB::table('pendidikans')->insert([
                ['nama' => 'Tidak / Belum Sekolah', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Belum Tamat SD / Sederajat', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'SD / Sederajat', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'SMP / Sederajat', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'SMA / SMK / Sederajat', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Diploma I / II', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Diploma III / Akademi', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Diploma IV / Strata I (S1)', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Strata II (S2)', 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Strata III (S3)', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendidikans');
    }
};
