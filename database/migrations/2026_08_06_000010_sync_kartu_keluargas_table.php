<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\WargaDetail;
use App\Models\KartuKeluarga;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Auto-sync all existing warga_details records to kartu_keluargas table by no_kk
        $details = WargaDetail::whereNotNull('no_kk')->get();
        foreach ($details as $detail) {
            $noKk = trim($detail->no_kk);
            if (!$noKk) continue;

            $kk = KartuKeluarga::firstOrCreate(
                ['no_kk' => $noKk],
                [
                    'rt' => $detail->rt ?: 'RT 01',
                    'rw' => 'RW 13',
                ]
            );

            // Link warga_details to kartu_keluarga_id
            if (!$detail->kartu_keluarga_id || $detail->kartu_keluarga_id != $kk->id) {
                $detail->kartu_keluarga_id = $kk->id;
                $detail->save();
            }

            // Check if this member is Kepala Keluarga
            $hkName = strtolower($detail->hubunganKeluarga->nama ?? '');
            if (str_contains($hkName, 'kepala keluarga') && !$kk->kepala_keluarga_user_id) {
                $kk->kepala_keluarga_user_id = $detail->user_id;
                $kk->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down action needed
    }
};
