<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agama;
use App\Models\StatusPerkawinan;
use App\Models\HubunganKeluarga;
use App\Models\Pekerjaan;
use App\Models\StatusPenduduk;

class MasterDemografiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agamas = ['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'];
        foreach ($agamas as $nama) {
            Agama::firstOrCreate(['nama' => $nama]);
        }

        $statusPerkawinans = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
        foreach ($statusPerkawinans as $nama) {
            StatusPerkawinan::firstOrCreate(['nama' => $nama]);
        }

        $hubunganKeluargas = ['Kepala Keluarga', 'Suami', 'Istri', 'Anak', 'Cucu', 'Orangtua', 'Mertua', 'Famili Lain', 'Lainnya'];
        foreach ($hubunganKeluargas as $nama) {
            HubunganKeluarga::firstOrCreate(['nama' => $nama]);
        }

        $pekerjaans = [
            'Belum/Tidak Bekerja',
            'Mengurus Rumah Tangga',
            'Pelajar/Mahasiswa',
            'Pegawai Negeri Sipil (PNS)',
            'TNI / Polri',
            'Karyawan Swasta',
            'Karyawan BUMN',
            'Wiraswasta',
            'Buruh Harian Lepas',
            'Pensiunan',
            'Lainnya'
        ];
        foreach ($pekerjaans as $nama) {
            Pekerjaan::firstOrCreate(['nama' => $nama]);
        }

        $statusPenduduks = ['Tetap', 'Kontrak / Kost', 'Pindah', 'Sementara / Transit'];
        foreach ($statusPenduduks as $nama) {
            StatusPenduduk::firstOrCreate(['nama' => $nama]);
        }
    }
}
