<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penguruses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('tingkat', ['RW', 'RT'])->default('RT');
            $table->string('wilayah'); // Contoh: 'RW 13', 'RT 01', 'RT 02', 'RT 03', 'RT 04'
            $table->string('role_key')->default('lainnya'); // ketua, sekretaris, bendahara, keamanan, sosial, lainnya
            $table->string('jabatan'); // Contoh: 'Ketua RT 01', 'Sekretaris RW 13'
            $table->string('nama');
            $table->string('kontak')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penguruses');
    }
};
