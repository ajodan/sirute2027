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
        if (Schema::hasTable('database_backups') && !Schema::hasColumn('database_backups', 'file_size')) {
            Schema::table('database_backups', function (Blueprint $table) {
                $table->unsignedBigInteger('file_size')->default(0)->after('file_path');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('database_backups') && Schema::hasColumn('database_backups', 'file_size')) {
            Schema::table('database_backups', function (Blueprint $table) {
                $table->dropColumn('file_size');
            });
        }
    }
};
