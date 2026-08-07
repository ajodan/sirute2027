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
            if (!Schema::hasColumn('warga_details', 'pendidikan_id')) {
                $table->foreignId('pendidikan_id')->nullable()->after('pekerjaan_id')->constrained('pendidikans')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warga_details', function (Blueprint $table) {
            if (Schema::hasColumn('warga_details', 'pendidikan_id')) {
                $table->dropForeign(['pendidikan_id']);
                $table->dropColumn('pendidikan_id');
            }
        });
    }
};
