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
        Schema::create('kas_manuals', function (Blueprint $table) {

            $table->id();
            $table->foreignId('jenis_iuran_id')->constrained('jenis_iurans');
            $table->decimal('jumlah', 15, 2);
            $table->text('keterangan');
            $table->foreignId('input_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas_manuals');
    }
};
