<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['setting_key' => 'nama_rw', 'setting_value' => 'RW 13'],
            ['setting_key' => 'ketua_rw', 'setting_value' => 'Bpk. H. Riky Ridwan'],
            ['setting_key' => 'daftar_rt', 'setting_value' => 'RT 01, RT 02, RT 03, RT 04'],
            ['setting_key' => 'nama_rt', 'setting_value' => 'RW 13 (RT 01 - RT 04)'],
            ['setting_key' => 'ketua_rt', 'setting_value' => 'Pengurus Terpadu RW 13'],
            ['setting_key' => 'alamat_rt', 'setting_value' => 'Balai Warga RW 13, Jl. Melati Indah No. 12'],
            ['setting_key' => 'logo_rt', 'setting_value' => null],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(
                ['setting_key' => $setting['setting_key']],
                ['setting_value' => $setting['setting_value']]
            );
        }
    }
}
