<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['setting_key' => 'nama_rt', 'setting_value' => 'RT 01 / RW 05'],
            ['setting_key' => 'ketua_rt', 'setting_value' => 'Bapak Slamet Riyadi'],
            ['setting_key' => 'alamat_rt', 'setting_value' => 'Jl. Mawar No.10, Kelurahan Melati'],
            ['setting_key' => 'logo_rt', 'setting_value' => null],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::create($setting);
        }
    }
}
