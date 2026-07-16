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
        Schema::create('rt_profiles', function (Blueprint $table) {

            $table->id();
            $table->string('nama_rt');
            $table->string('ketua_rt');
            $table->text('alamat_rt');
            $table->string('logo_rt')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rt_profiles');
    }
};
