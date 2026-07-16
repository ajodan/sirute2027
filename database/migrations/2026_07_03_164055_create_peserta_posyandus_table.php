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
        Schema::create('peserta_posyandus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwal_posyandus')->cascadeOnDelete();
            $table->string('nama_anak');
            $table->string('nama_ibu')->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable(); // in kg
            $table->decimal('tinggi_badan', 5, 2)->nullable(); // in cm
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_posyandus');
    }
};
