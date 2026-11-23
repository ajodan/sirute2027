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
        // Sync existing warga_details.nik to users.username
        $details = DB::table('warga_details')
            ->whereNotNull('nik')
            ->where('nik', '!=', '')
            ->get();

        foreach ($details as $d) {
            if ($d->user_id && $d->nik) {
                DB::table('users')
                    ->where('id', $d->user_id)
                    ->update(['username' => $d->nik]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
