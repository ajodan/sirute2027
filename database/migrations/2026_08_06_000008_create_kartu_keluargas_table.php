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
        if (!Schema::hasTable('kartu_keluargas')) {
            Schema::create('kartu_keluargas', function (Blueprint $table) {
                $table->id();
                $table->string('no_kk', 30)->unique();
                $table->string('no_rumah', 30)->nullable();
                $table->text('alamat_domisili')->nullable();
                $table->text('alamat_ktp')->nullable();
                $table->string('rt', 20)->default('RT 01');
                $table->string('rw', 20)->default('RW 13');
                $table->foreignId('kepala_keluarga_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kartu_keluargas');
    }
};
