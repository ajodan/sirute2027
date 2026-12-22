<?php

namespace App\Services;

use App\Models\WargaDetail;
use App\Models\KartuKeluarga;
use App\Models\HubunganKeluarga;
use App\Models\Setting;
use App\Models\User;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\BankSampah;
use App\Models\BankSampahKategori;
use App\Models\PenarikanBankSampah;
use App\Models\Pengurus;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class StatistikRwService
{
    /**
     * Nama RW default.
     */
    protected string $rwName = 'RW 13';

    /**
     * Daftar RT default di RW 13.
     */
    protected array $activeRts = ['RT 01', 'RT 02', 'RT 03', 'RT 04'];

    public function __construct()
    {
        $settingRw = Setting::where('setting_key', 'nama_rw')->value('setting_value');
        if ($settingRw) {
            $this->rwName = $settingRw;
        }

        $settingRts = Setting::where('setting_key', 'daftar_rt')->value('setting_value');
        if ($settingRts) {
            $parsedRts = array_map('trim', explode(',', $settingRts));
            if (!empty($parsedRts)) {
                $this->activeRts = $parsedRts;
            }
        }
    }

    public function getRwName(): string
    {
        return $this->rwName;
    }

    public function getActiveRts(): array
    {
        return $this->activeRts;
    }

    /**
     * Hitung total Kepala Keluarga berdasarkan Hubungan Keluarga = Kepala Keluarga untuk seluruh RW.
     */
    public function countKkForRw(): int
    {
        $kkHeaderIds = HubunganKeluarga::where('nama', 'like', '%Kepala Keluarga%')->pluck('id');

        if ($kkHeaderIds->isEmpty()) {
            return 0;
        }

        return WargaDetail::whereIn('hubungan_keluarga_id', $kkHeaderIds)->count();
    }

    /**
     * Hitung total Kepala Keluarga berdasarkan Hubungan Keluarga = Kepala Keluarga untuk RT tertentu.
     */
    public function countKkForRt(string $rt): int
    {
        $kkHeaderIds = HubunganKeluarga::where('nama', 'like', '%Kepala Keluarga%')->pluck('id');

        if ($kkHeaderIds->isEmpty()) {
            return 0;
        }

        return $this->rtQuery($rt)
            ->whereIn('hubungan_keluarga_id', $kkHeaderIds)
            ->count();
    }

    /**
     * Ringkasan cepat (count) untuk satu RT.
     */
    public function buildRtSummary(string $rt): array
    {
        $query = $this->rtQuery($rt);

        $jumlahWarga = (clone $query)->count();
        $jumlahKk = $this->countKkForRt($rt);
        $lakiLaki = (clone $query)->where('jenis_kelamin', 'Laki-laki')->count();
        $perempuan = (clone $query)->where('jenis_kelamin', 'Perempuan')->count();

        $usiaData = (clone $query)->whereNotNull('tanggal_lahir')->get(['tanggal_lahir']);
        $balita = $anak = $dewasa = $lansia = 0;
        foreach ($usiaData as $w) {
            $age = Carbon::parse($w->tanggal_lahir)->age;
            if ($age <= 5) {
                $balita++;
            } elseif ($age <= 17) {
                $anak++;
            } elseif ($age <= 59) {
                $dewasa++;
            } else {
                $lansia++;
            }
        }

        return [
            'rt' => $rt,
            'jumlah_warga' => $jumlahWarga,
            'jumlahWarga' => $jumlahWarga,
            'jumlah_kk' => $jumlahKk,
            'jumlahKk' => $jumlahKk,
            'laki_laki' => $lakiLaki,
            'lakiLaki' => $lakiLaki,
            'perempuan' => $perempuan,
            'balita' => $balita,
            'anak' => $anak,
            'dewasa' => $dewasa,
            'lansia' => $lansia,
        ];
    }

    /**
     * Data demografi lengkap untuk satu RT.
     */
    public function buildRtDetail(string $rt): array
    {
        $query = $this->rtQuery($rt);
        $jumlahWarga = (clone $query)->count();
        $jumlahKk = $this->countKkForRt($rt);

        $jenisKelamin = (clone $query)
            ->selectRaw('jenis_kelamin, count(id) as count')
            ->whereNotNull('jenis_kelamin')
            ->groupBy('jenis_kelamin')
            ->pluck('count', 'jenis_kelamin')->toArray();

        $usiaStats = ['Balita (0-5)' => 0, 'Anak (6-17)' => 0, 'Dewasa (18-59)' => 0, 'Lansia (60+)' => 0];
        foreach ((clone $query)->whereNotNull('tanggal_lahir')->get(['tanggal_lahir']) as $w) {
            $age = Carbon::parse($w->tanggal_lahir)->age;
            if ($age <= 5) {
                $usiaStats['Balita (0-5)']++;
            } elseif ($age <= 17) {
                $usiaStats['Anak (6-17)']++;
            } elseif ($age <= 59) {
                $usiaStats['Dewasa (18-59)']++;
            } else {
                $usiaStats['Lansia (60+)']++;
            }
        }

        $pendidikan = (clone $query)
            ->join('pendidikans', 'warga_details.pendidikan_id', '=', 'pendidikans.id')
            ->selectRaw('pendidikans.nama, count(warga_details.id) as count')
            ->groupBy('pendidikans.nama')->pluck('count', 'nama')->toArray();

        $pekerjaan = (clone $query)
            ->join('pekerjaans', 'warga_details.pekerjaan_id', '=', 'pekerjaans.id')
            ->selectRaw('pekerjaans.nama, count(warga_details.id) as count')
            ->groupBy('pekerjaans.nama')->orderByDesc('count')->limit(8)
            ->pluck('count', 'nama')->toArray();

        $statusPerkawinan = (clone $query)
            ->join('status_perkawinans', 'warga_details.status_perkawinan_id', '=', 'status_perkawinans.id')
            ->selectRaw('status_perkawinans.nama, count(warga_details.id) as count')
            ->groupBy('status_perkawinans.nama')->pluck('count', 'nama')->toArray();

        $agama = (clone $query)
            ->join('agamas', 'warga_details.agama_id', '=', 'agamas.id')
            ->selectRaw('agamas.nama, count(warga_details.id) as count')
            ->groupBy('agamas.nama')->pluck('count', 'nama')->toArray();

        $statusPenduduk = (clone $query)
            ->join('status_penduduks', 'warga_details.status_penduduk_id', '=', 'status_penduduks.id')
            ->selectRaw('status_penduduks.nama, count(warga_details.id) as count')
            ->groupBy('status_penduduks.nama')->pluck('count', 'nama')->toArray();

        $hubunganKeluarga = (clone $query)
            ->join('hubungan_keluargas', 'warga_details.hubungan_keluarga_id', '=', 'hubungan_keluargas.id')
            ->selectRaw('hubungan_keluargas.nama, count(warga_details.id) as count')
            ->groupBy('hubungan_keluargas.nama')->pluck('count', 'nama')->toArray();

        return compact(
            'rt',
            'jumlahWarga',
            'jumlahKk',
            'jenisKelamin',
            'usiaStats',
            'pendidikan',
            'pekerjaan',
            'statusPerkawinan',
            'agama',
            'statusPenduduk',
            'hubunganKeluarga'
        );
    }

    /**
     * Demografi statistik dengan scope RT atau RW (null = tanpa filter).
     */
    public function getDemografiStats(?string $rt = null): array
    {
        $query = $rt ? $this->rtQuery($rt) : WargaDetail::query();

        $jenisKelamin = (clone $query)
            ->selectRaw('jenis_kelamin, count(id) as count')
            ->whereNotNull('jenis_kelamin')
            ->groupBy('jenis_kelamin')->pluck('count', 'jenis_kelamin')->toArray();

        $usiaStats = ['Balita (0-5)' => 0, 'Anak (6-17)' => 0, 'Dewasa (18-59)' => 0, 'Lansia (60+)' => 0];
        foreach ((clone $query)->whereNotNull('tanggal_lahir')->get(['tanggal_lahir']) as $w) {
            $age = Carbon::parse($w->tanggal_lahir)->age;
            if ($age <= 5) {
                $usiaStats['Balita (0-5)']++;
            } elseif ($age <= 17) {
                $usiaStats['Anak (6-17)']++;
            } elseif ($age <= 59) {
                $usiaStats['Dewasa (18-59)']++;
            } else {
                $usiaStats['Lansia (60+)']++;
            }
        }

        $pendidikan = (clone $query)
            ->join('pendidikans', 'warga_details.pendidikan_id', '=', 'pendidikans.id')
            ->selectRaw('pendidikans.nama, count(warga_details.id) as count')
            ->groupBy('pendidikans.nama')->pluck('count', 'nama')->toArray();

        $pekerjaan = (clone $query)
            ->join('pekerjaans', 'warga_details.pekerjaan_id', '=', 'pekerjaans.id')
            ->selectRaw('pekerjaans.nama, count(warga_details.id) as count')
            ->groupBy('pekerjaans.nama')->orderByDesc('count')->limit(10)
            ->pluck('count', 'nama')->toArray();

        $agama = (clone $query)
            ->join('agamas', 'warga_details.agama_id', '=', 'agamas.id')
            ->selectRaw('agamas.nama, count(warga_details.id) as count')
            ->groupBy('agamas.nama')->pluck('count', 'nama')->toArray();

        $statusPerkawinan = (clone $query)
            ->join('status_perkawinans', 'warga_details.status_perkawinan_id', '=', 'status_perkawinans.id')
            ->selectRaw('status_perkawinans.nama, count(warga_details.id) as count')
            ->groupBy('status_perkawinans.nama')->pluck('count', 'nama')->toArray();

        return compact('jenisKelamin', 'usiaStats', 'pendidikan', 'pekerjaan', 'agama', 'statusPerkawinan');
    }

    /**
     * Ambil data lengkap RW dan rincian seluruh RT untuk tampilan frontend & dashboard.
     */
    public function getFullStatistics(): array
    {
        $rwName = $this->rwName;
        $activeRts = $this->activeRts;

        $totalWargaRw = WargaDetail::where('status_warga', 'aktif')->count();
        if ($totalWargaRw === 0) {
            $totalWargaRw = WargaDetail::count();
        }
        $totalKkRw = $this->countKkForRw();
        $totalRt = count($activeRts);
        $avgPerRt = $totalRt > 0 ? round($totalWargaRw / $totalRt) : 0;

        // Data ringkasan per RT
        $perRtStats = [];
        $rtDetails = [];
        foreach ($activeRts as $rt) {
            $perRtStats[$rt] = $this->buildRtSummary($rt);
            $rtDetails[$rt] = $this->buildRtDetail($rt);
        }

        // Demografi gabungan seluruh RW
        $rwDemografi = $this->getDemografiStats(null);

        // Chart data distribusi per RT
        $wargaPerRtChart = [
            'labels' => array_keys($perRtStats),
            'data' => array_column(array_values($perRtStats), 'jumlah_warga'),
            'kk' => array_column(array_values($perRtStats), 'jumlah_kk'),
            'laki' => array_column(array_values($perRtStats), 'laki_laki'),
            'perempuan' => array_column(array_values($perRtStats), 'perempuan'),
        ];

        return compact(
            'rwName',
            'activeRts',
            'totalWargaRw',
            'totalKkRw',
            'totalRt',
            'avgPerRt',
            'perRtStats',
            'rtDetails',
            'rwDemografi',
            'wargaPerRtChart'
        );
    }

    /**
     * Data struktur profil pengurus berdasarkan RW dan didetailkan per RT.
     */
    public function getPengurusProfileData(): array
    {
        $rwName = $this->rwName;
        $activeRts = $this->activeRts;

        $roleMetaMap = [
            'ketua' => ['badge' => 'Pimpinan', 'color' => '#7367F0', 'icon' => 'fa-user-tie'],
            'sekretaris' => ['badge' => 'Administrasi & Data', 'color' => '#00CFDD', 'icon' => 'fa-file-signature'],
            'bendahara' => ['badge' => 'Keuangan', 'color' => '#28C76F', 'icon' => 'fa-calculator'],
            'keamanan' => ['badge' => 'Keamanan & Ketertiban', 'color' => '#FF9F43', 'icon' => 'fa-shield-halved'],
            'sosial' => ['badge' => 'Sosial & Warga', 'color' => '#EA5455', 'icon' => 'fa-hand-holding-heart'],
            'lainnya' => ['badge' => 'Pengurus', 'color' => '#7367F0', 'icon' => 'fa-user'],
        ];

        $hasPengurusTable = Schema::hasTable('penguruses');
        $dbRwPengurus = $hasPengurusTable
            ? Pengurus::active()->where('tingkat', 'RW')->get()
            : collect();

        if ($dbRwPengurus->isNotEmpty()) {
            $pengurusRw = $dbRwPengurus->map(function ($p) use ($roleMetaMap) {
                $meta = $roleMetaMap[$p->role_key] ?? $roleMetaMap['lainnya'];
                return [
                    'jabatan' => $p->jabatan,
                    'nama' => $p->nama,
                    'role_badge' => $meta['badge'],
                    'badge_color' => $meta['color'],
                    'deskripsi' => $p->deskripsi ?: 'Pengurus aktif tingkat RW.',
                    'icon' => $meta['icon'],
                    'kontak' => $p->kontak ?: '-',
                    'foto' => $p->foto,
                ];
            })->all();
        } else {
            // Ketua RW
            $settingKetuaRw = Setting::where('setting_key', 'ketua_rw')->value('setting_value');
            $superadminUser = User::whereHas('role', fn($q) => $q->where('name', 'superadmin'))->first();
            $ketuaRwName = $settingKetuaRw ?: ($superadminUser?->fullname ?: 'Bpk. H. Riky Ridwan');

            // Bendahara RW
            $bendaharaRwUser = User::whereHas('role', fn($q) => $q->where('name', 'bendahara'))->first();
            $bendaharaRwName = $bendaharaRwUser?->fullname ?: 'Ibu Syafiqa Ahmad, S.E.';

            // Pengurus Inti RW
            $pengurusRw = [
                [
                    'jabatan' => 'Ketua ' . $rwName,
                    'nama' => $ketuaRwName,
                    'role_badge' => 'Pimpinan RW',
                    'badge_color' => '#7367F0',
                    'deskripsi' => 'Bertanggung jawab atas tata kelola lingkungan, koordinasi seluruh RT (01 - 04), kebijakan wilayah, serta hubungan kemasyarakatan.',
                    'icon' => 'fa-user-tie',
                    'kontak' => $superadminUser?->no_hp ?: '+62 811-9871-976',
                    'foto' => null,
                ],
                [
                    'jabatan' => 'Sekretaris ' . $rwName,
                    'nama' => 'Bpk. Dimas Prasetyo, S.Kom',
                    'role_badge' => 'Administrasi & Data',
                    'badge_color' => '#00CFDD',
                    'deskripsi' => 'Mengelola persuratan warga, pendataan kependudukan terpadu, arsip dokumen, dan notulensi musyawarah warga.',
                    'icon' => 'fa-file-signature',
                    'kontak' => '+62 812-3456-7891',
                    'foto' => null,
                ],
                [
                    'jabatan' => 'Bendahara ' . $rwName,
                    'nama' => $bendaharaRwName,
                    'role_badge' => 'Keuangan RW',
                    'badge_color' => '#28C76F',
                    'deskripsi' => 'Mengelola pencatatan iuran terpadu, alokasi belanja operasional lingkungan, dan transparansi laporan kas berkala.',
                    'icon' => 'fa-calculator',
                    'kontak' => $bendaharaRwUser?->no_hp ?: '+62 812-3456-7892',
                    'foto' => null,
                ],
                [
                    'jabatan' => 'Sie Keamanan & Ronda ' . $rwName,
                    'nama' => 'Bpk. Agus Santoso',
                    'role_badge' => 'Keamanan & Ketertiban',
                    'badge_color' => '#FF9F43',
                    'deskripsi' => 'Mengkoordinasikan pos keamanan terpadu, jadwal siskamling ronda lintas RT, dan kesiapsiagaan ketertiban lingkungan.',
                    'icon' => 'fa-shield-halved',
                    'kontak' => '+62 813-4567-8901',
                    'foto' => null,
                ],
                [
                    'jabatan' => 'Sie Sosial & Posyandu ' . $rwName,
                    'nama' => 'Ibu Hj. Ratna Sari',
                    'role_badge' => 'Kesehatan & Warga',
                    'badge_color' => '#EA5455',
                    'deskripsi' => 'Mengkoordinasikan kegiatan posyandu balita & lansia, bakti sosial kemasyarakatan, dan kepedulian warga.',
                    'icon' => 'fa-hand-holding-heart',
                    'kontak' => '+62 813-4567-8902',
                    'foto' => null,
                ],
            ];
        }

        // Fallback names per RT
        $defaultKetua = [
            'RT 01' => 'Bpk. Bambang Pamungkas',
            'RT 02' => 'Bpk. Ir. Joko Susanto',
            'RT 03' => 'Bpk. Hendro Kartiko',
            'RT 04' => 'Bpk. Supriyadi, S.E.',
        ];
        $defaultBendahara = [
            'RT 01' => 'Ibu Siti Aminah',
            'RT 02' => 'Ibu Dewi Lestari',
            'RT 03' => 'Ibu Nurhayati',
            'RT 04' => 'Ibu Sri Wahyuni',
        ];
        $defaultSekretaris = [
            'RT 01' => 'Bpk. Farhan Ali',
            'RT 02' => 'Bpk. Eko Prasetyo',
            'RT 03' => 'Bpk. Arif Gunawan',
            'RT 04' => 'Bpk. Dedi Supriyadi',
        ];
        $defaultKeamanan = [
            'RT 01' => 'Bpk. Herman Jaya',
            'RT 02' => 'Bpk. Slamet Riyadi',
            'RT 03' => 'Bpk. Wahyu Hidayat',
            'RT 04' => 'Bpk. Anto Nugroho',
        ];

        // Pengurus per RT
        $pengurusPerRt = [];
        foreach ($activeRts as $rtKey) {
            $dbRtPengurus = $hasPengurusTable
                ? Pengurus::active()->where('tingkat', 'RT')->where('wilayah', $rtKey)->get()
                : collect();

            if ($dbRtPengurus->isNotEmpty()) {
                $mappedList = $dbRtPengurus->map(function ($p) use ($roleMetaMap) {
                    $meta = $roleMetaMap[$p->role_key] ?? $roleMetaMap['lainnya'];
                    return [
                        'role_key' => $p->role_key,
                        'badge' => $meta['badge'],
                        'jabatan' => $p->jabatan,
                        'nama' => $p->nama,
                        'kontak' => $p->kontak ?: '-',
                        'deskripsi' => $p->deskripsi ?: 'Pengurus aktif lingkungan.',
                        'icon' => $meta['icon'],
                        'color' => $meta['color'],
                        'foto' => $p->foto,
                    ];
                });

                $ketuaRow = $mappedList->firstWhere('role_key', 'ketua') ?? $mappedList->first();
                $bendaharaRow = $mappedList->firstWhere('role_key', 'bendahara');

                $pengurusPerRt[$rtKey] = [
                    'rt' => $rtKey,
                    'rw' => $rwName,
                    'ketua' => $ketuaRow,
                    'bendahara' => $bendaharaRow,
                    'list' => $mappedList->values()->all(),
                ];
                continue;
            }

            $adminRtUser = User::whereHas('role', fn($q) => $q->where('name', 'admin'))
                ->where(function($q) use ($rtKey) {
                    $q->where('rt', $rtKey)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtKey));
                })->first();

            $bendaharaRtUser = User::whereHas('role', fn($q) => $q->where('name', 'bendahara_rt'))
                ->where(function($q) use ($rtKey) {
                    $q->where('rt', $rtKey)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtKey));
                })->first();

            $suffix = substr($rtKey, -2);

            $ketuaDefault = [
                'role_key' => 'ketua',
                'badge' => 'Ketua RT',
                'jabatan' => 'Ketua ' . $rtKey,
                'nama' => $adminRtUser?->fullname ?: ($defaultKetua[$rtKey] ?? 'Ketua ' . $rtKey),
                'kontak' => $adminRtUser?->no_hp ?: '+62 812-9900-' . $suffix . '01',
                'deskripsi' => 'Memimpin tata kelola lingkungan ' . $rtKey . ', memfasilitasi kebutuhan warga, dan koordinasi bersama Pengurus ' . $rwName . '.',
                'icon' => 'fa-user-tie',
                'color' => '#7367F0',
                'foto' => null,
            ];
            $sekretarisDefault = [
                'role_key' => 'sekretaris',
                'badge' => 'Sekretaris',
                'jabatan' => 'Sekretaris ' . $rtKey,
                'nama' => $defaultSekretaris[$rtKey] ?? 'Sekretaris ' . $rtKey,
                'kontak' => '+62 812-9900-' . $suffix . '02',
                'deskripsi' => 'Pengurusan surat pengantar warga, dokumentasi kegiatan lingkungan, dan administrasi kependudukan di ' . $rtKey . '.',
                'icon' => 'fa-file-signature',
                'color' => '#00CFDD',
                'foto' => null,
            ];
            $bendaharaDefault = [
                'role_key' => 'bendahara',
                'badge' => 'Bendahara',
                'jabatan' => 'Bendahara ' . $rtKey,
                'nama' => $bendaharaRtUser?->fullname ?: ($defaultBendahara[$rtKey] ?? 'Bendahara ' . $rtKey),
                'kontak' => $bendaharaRtUser?->no_hp ?: '+62 812-9900-' . $suffix . '03',
                'deskripsi' => 'Pencatatan iuran rutin warga, transparansi kas operasional lingkungan ' . $rtKey . ', dan pelaporan rutin.',
                'icon' => 'fa-calculator',
                'color' => '#28C76F',
                'foto' => null,
            ];
            $keamananDefault = [
                'role_key' => 'keamanan',
                'badge' => 'Keamanan',
                'jabatan' => 'Sie Keamanan & Ronda ' . $rtKey,
                'nama' => $defaultKeamanan[$rtKey] ?? 'Sie Keamanan ' . $rtKey,
                'kontak' => '+62 812-9900-' . $suffix . '04',
                'deskripsi' => 'Pengawasan pos ronda lingkungan, ketertiban pemukiman warga ' . $rtKey . ', dan jadwal siskamling.',
                'icon' => 'fa-shield-halved',
                'color' => '#FF9F43',
                'foto' => null,
            ];

            $pengurusPerRt[$rtKey] = [
                'rt' => $rtKey,
                'rw' => $rwName,
                'ketua' => $ketuaDefault,
                'sekretaris' => $sekretarisDefault,
                'bendahara' => $bendaharaDefault,
                'keamanan' => $keamananDefault,
                'list' => [$ketuaDefault, $sekretarisDefault, $bendaharaDefault, $keamananDefault],
            ];
        }

        return [
            'rw' => $pengurusRw,
            'perRt' => $pengurusPerRt,
        ];
    }

    /**
     * Data transparansi kas terpadu RW dan kas masing-masing RT.
     */
    public function getTransparansiKasData(?string $selectedRt = null): array
    {
        $rwName = $this->rwName;
        $activeRts = $this->activeRts;

        // Total Kas RW
        $totalPemasukanRw = (float) Pembayaran::where('status', 'disetujui')->sum('jumlah');
        $totalPengeluaranRw = (float) Pengeluaran::sum('jumlah');
        $saldoKasRw = $totalPemasukanRw - $totalPengeluaranRw;

        // Kas per masing-masing RT
        $kasPerRt = [];
        foreach ($activeRts as $rtKey) {
            $pemRt = (float) Pembayaran::where('status', 'disetujui')
                ->whereHas('user', function ($q) use ($rtKey) {
                    $q->where('rt', $rtKey)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtKey));
                })->sum('jumlah');

            $pengRt = (float) Pengeluaran::where(function ($q) use ($rtKey) {
                $q->whereHas('user', function ($u) use ($rtKey) {
                    $u->where('rt', $rtKey)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtKey));
                })->orWhere('deskripsi', 'like', '%' . $rtKey . '%');
            })->sum('jumlah');

            $saldoRt = $pemRt - $pengRt;

            $kasPerRt[$rtKey] = [
                'rt' => $rtKey,
                'pemasukan' => $pemRt,
                'pengeluaran' => $pengRt,
                'saldo' => $saldoRt,
            ];
        }

        // Komparasi Kas Antar RT untuk Chart
        $chartKasRt = [
            'labels' => array_keys($kasPerRt),
            'pemasukan' => array_column(array_values($kasPerRt), 'pemasukan'),
            'pengeluaran' => array_column(array_values($kasPerRt), 'pengeluaran'),
            'saldo' => array_column(array_values($kasPerRt), 'saldo'),
        ];

        // Status filter wilayah aktif (RW atau RT tertentu)
        $isRt = $selectedRt && in_array($selectedRt, $activeRts);
        $currentScopeName = $isRt ? $selectedRt : 'Seluruh ' . $rwName;
        $currentPemasukan = $isRt ? ($kasPerRt[$selectedRt]['pemasukan'] ?? 0) : $totalPemasukanRw;
        $currentPengeluaran = $isRt ? ($kasPerRt[$selectedRt]['pengeluaran'] ?? 0) : $totalPengeluaranRw;
        $currentSaldo = $currentPemasukan - $currentPengeluaran;

        // Trend Kas 12 Bulan Terakhir (Disesuaikan dengan wilayah terpilih)
        $kasLabels = [];
        $pemasukanData = [];
        $pengeluaranData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $kasLabels[] = $month->translatedFormat('M Y');

            $pemQuery = Pembayaran::where('status', 'disetujui')
                ->whereYear('tanggal_pembayaran', $month->year)
                ->whereMonth('tanggal_pembayaran', $month->month);

            $pengQuery = Pengeluaran::whereYear('tanggal', $month->year)
                ->whereMonth('tanggal', $month->month);

            if ($isRt) {
                $pemQuery->whereHas('user', function ($q) use ($selectedRt) {
                    $q->where('rt', $selectedRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $selectedRt));
                });
                $pengQuery->where(function ($q) use ($selectedRt) {
                    $q->whereHas('user', function ($u) use ($selectedRt) {
                        $u->where('rt', $selectedRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $selectedRt));
                    })->orWhere('deskripsi', 'like', '%' . $selectedRt . '%');
                });
            }

            $pemasukanData[] = (float) $pemQuery->sum('jumlah');
            $pengeluaranData[] = (float) $pengQuery->sum('jumlah');
        }

        $kasTrend = [
            'labels' => $kasLabels,
            'pemasukan' => $pemasukanData,
            'pengeluaran' => $pengeluaranData,
        ];

        // Daftar Transaksi Terpaginasi
        $pemasukanListQuery = Pembayaran::with(['user.wargaDetail', 'tagihan.jenisIuran'])
            ->where('status', 'disetujui');

        $pengeluaranListQuery = Pengeluaran::with('user.wargaDetail');

        if ($isRt) {
            $pemasukanListQuery->whereHas('user', function ($q) use ($selectedRt) {
                $q->where('rt', $selectedRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $selectedRt));
            });
            $pengeluaranListQuery->where(function ($q) use ($selectedRt) {
                $q->whereHas('user', function ($u) use ($selectedRt) {
                    $u->where('rt', $selectedRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $selectedRt));
                })->orWhere('deskripsi', 'like', '%' . $selectedRt . '%');
            });
        }

        $pemasukanList = $pemasukanListQuery->latest('tanggal_pembayaran')->paginate(10, ['*'], 'pemasukan_page');
        $pengeluaranList = $pengeluaranListQuery->latest('tanggal')->paginate(10, ['*'], 'pengeluaran_page');

        return compact(
            'rwName',
            'activeRts',
            'selectedRt',
            'isRt',
            'currentScopeName',
            'totalPemasukanRw',
            'totalPengeluaranRw',
            'saldoKasRw',
            'kasPerRt',
            'chartKasRt',
            'currentPemasukan',
            'currentPengeluaran',
            'currentSaldo',
            'kasTrend',
            'pemasukanList',
            'pengeluaranList'
        );
    }

    /**
     * Base query WargaDetail yang difilter ke satu RT.
     */
    public function rtQuery(string $rt)
    {
        return WargaDetail::where(function ($q) use ($rt) {
            $q->whereHas('kartuKeluarga', fn($k) => $k->where('kartu_keluargas.rt', $rt))
                ->orWhere(function ($fallback) use ($rt) {
                    $fallback->whereDoesntHave('kartuKeluarga')
                        ->where(function ($inner) use ($rt) {
                            $inner->where('warga_details.rt', $rt)
                                ->orWhereHas('user', fn($u) => $u->where('users.rt', $rt));
                        });
                });
        });
    }

    /**
     * Pastikan kategori master Bank Sampah terisi jika masih kosong.
     */
    public function ensureDefaultBankSampahCategories(): void
    {
        try {
            if (BankSampahKategori::count() === 0) {
                $defaults = [
                    ['nama_kategori' => 'Kardus & Kertas Bekas', 'harga_per_kg' => 2000],
                    ['nama_kategori' => 'Botol Plastik PET', 'harga_per_kg' => 3500],
                    ['nama_kategori' => 'Kaleng & Logam Aluminium', 'harga_per_kg' => 12000],
                    ['nama_kategori' => 'Besi & Logam Tua', 'harga_per_kg' => 4500],
                    ['nama_kategori' => 'Minyak Jelantah', 'harga_per_kg' => 6000],
                    ['nama_kategori' => 'Kaca & Botol Beling', 'harga_per_kg' => 1000],
                    ['nama_kategori' => 'Elektronik / E-Waste', 'harga_per_kg' => 15000],
                ];

                foreach ($defaults as $item) {
                    BankSampahKategori::create($item);
                }
            }
        } catch (\Throwable $e) {
            // Ignore error if database migration isn't ready
        }
    }

    /**
     * Data Laporan Kegiatan Bank Sampah untuk Seluruh RW dan Masing-Masing RT.
     */
    public function getBankSampahData(?string $selectedRt = null): array
    {
        $this->ensureDefaultBankSampahCategories();

        $rwName = $this->rwName;
        $activeRts = $this->activeRts;
        $isRt = $selectedRt && in_array($selectedRt, $activeRts);
        $currentScopeName = $isRt ? $selectedRt : 'Seluruh ' . $rwName;

        // Helper filter query untuk RT
        $applyRtFilter = function ($query, ?string $rt) {
            if ($rt) {
                $query->whereHas('user', function ($q) use ($rt) {
                    $q->where('rt', $rt)
                        ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rt));
                });
            }
        };

        // 1. Agregat Tingkat RW
        $totalBeratRw = (float) BankSampah::where('status', 'disetujui')->sum('berat');
        $totalNilaiRw = (float) BankSampah::where('status', 'disetujui')->sum('nilai_uang');
        $totalTransaksiRw = BankSampah::where('status', 'disetujui')->count();
        $totalNasabahRw = BankSampah::where('status', 'disetujui')->distinct('user_id')->count('user_id');
        $totalPendingRw = BankSampah::where('status', 'pending')->count();
        $totalPenarikanRw = (float) PenarikanBankSampah::where('status', 'disetujui')->sum('nominal');
        $saldoMengendapRw = max(0, $totalNilaiRw - $totalPenarikanRw);

        // 2. Data Komparasi Bank Sampah per RT
        $bankSampahPerRt = [];
        foreach ($activeRts as $rtKey) {
            $rtQuery = BankSampah::where('status', 'disetujui');
            $applyRtFilter($rtQuery, $rtKey);

            $beratRt = (float) (clone $rtQuery)->sum('berat');
            $nilaiRt = (float) (clone $rtQuery)->sum('nilai_uang');
            $transaksiRt = (clone $rtQuery)->count();
            $nasabahRt = (clone $rtQuery)->distinct('user_id')->count('user_id');

            $penarikanQuery = PenarikanBankSampah::where('status', 'disetujui');
            $penarikanQuery->whereHas('user', function ($q) use ($rtKey) {
                $q->where('rt', $rtKey)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtKey));
            });
            $penarikanRt = (float) $penarikanQuery->sum('nominal');
            $saldoRt = max(0, $nilaiRt - $penarikanRt);

            // Kategori paling banyak disetor di RT ini
            $topKategoriRt = (clone $rtQuery)
                ->selectRaw('COALESCE(jenis_sampah, "Lainnya") as nama, SUM(berat) as total_berat')
                ->groupBy('nama')
                ->orderByDesc('total_berat')
                ->value('nama') ?? '-';

            $bankSampahPerRt[$rtKey] = [
                'rt' => $rtKey,
                'total_berat' => $beratRt,
                'total_nilai' => $nilaiRt,
                'total_transaksi' => $transaksiRt,
                'total_nasabah' => $nasabahRt,
                'total_penarikan' => $penarikanRt,
                'saldo_mengendap' => $saldoRt,
                'top_kategori' => $topKategoriRt,
                'rata_berat_per_transaksi' => $transaksiRt > 0 ? round($beratRt / $transaksiRt, 1) : 0,
            ];
        }

        // 3. Status Wilayah Terpilih (RW vs RT Tertentu)
        $currentBerat = $isRt ? ($bankSampahPerRt[$selectedRt]['total_berat'] ?? 0) : $totalBeratRw;
        $currentNilai = $isRt ? ($bankSampahPerRt[$selectedRt]['total_nilai'] ?? 0) : $totalNilaiRw;
        $currentTransaksi = $isRt ? ($bankSampahPerRt[$selectedRt]['total_transaksi'] ?? 0) : $totalTransaksiRw;
        $currentNasabah = $isRt ? ($bankSampahPerRt[$selectedRt]['total_nasabah'] ?? 0) : $totalNasabahRw;
        $currentSaldo = $isRt ? ($bankSampahPerRt[$selectedRt]['saldo_mengendap'] ?? 0) : $saldoMengendapRw;

        // 4. Dataset Komparasi Antar RT untuk Grafik
        $chartKomparasiRt = [
            'labels' => array_keys($bankSampahPerRt),
            'berat' => array_column(array_values($bankSampahPerRt), 'total_berat'),
            'nilai' => array_column(array_values($bankSampahPerRt), 'total_nilai'),
            'transaksi' => array_column(array_values($bankSampahPerRt), 'total_transaksi'),
        ];

        // 5. Komposisi Kategori Sampah
        $kategoris = BankSampahKategori::all();
        $kategoriBreakdown = [];
        $chartKategoriLabels = [];
        $chartKategoriData = [];
        $chartKategoriColors = [
            '#28C76F', '#7367F0', '#FF9F43', '#00CFDD', '#EA5455', '#4B465C', '#1E1E2D', '#7987A1'
        ];

        foreach ($kategoris as $idx => $kat) {
            $katQuery = BankSampah::where('status', 'disetujui')
                ->where(function ($q) use ($kat) {
                    $q->where('kategori_id', $kat->id)
                      ->orWhere('jenis_sampah', $kat->nama_kategori);
                });
            if ($isRt) {
                $applyRtFilter($katQuery, $selectedRt);
            }

            $beratKat = (float) (clone $katQuery)->sum('berat');
            $nilaiKat = (float) (clone $katQuery)->sum('nilai_uang');
            $transaksiKat = (clone $katQuery)->count();
            $persen = $currentBerat > 0 ? round(($beratKat / $currentBerat) * 100, 1) : 0;

            $kategoriBreakdown[] = [
                'id' => $kat->id,
                'nama' => $kat->nama_kategori,
                'harga_per_kg' => (float) $kat->harga_per_kg,
                'total_berat' => $beratKat,
                'total_nilai' => $nilaiKat,
                'total_transaksi' => $transaksiKat,
                'persentase' => $persen,
                'color' => $chartKategoriColors[$idx % count($chartKategoriColors)],
            ];

            if ($beratKat > 0 || !$isRt) {
                $chartKategoriLabels[] = $kat->nama_kategori;
                $chartKategoriData[] = $beratKat;
            }
        }

        // 6. Tren Setoran Bulanan 12 Bulan Terakhir
        $monthlyLabels = [];
        $monthlyBerat = [];
        $monthlyNilai = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $monthlyLabels[] = $month->translatedFormat('M Y');

            $monthQuery = BankSampah::where('status', 'disetujui')
                ->whereYear('tanggal', $month->year)
                ->whereMonth('tanggal', $month->month);

            if ($isRt) {
                $applyRtFilter($monthQuery, $selectedRt);
            }

            $monthlyBerat[] = (float) (clone $monthQuery)->sum('berat');
            $monthlyNilai[] = (float) (clone $monthQuery)->sum('nilai_uang');
        }

        $trenBulanan = [
            'labels' => $monthlyLabels,
            'berat' => $monthlyBerat,
            'nilai' => $monthlyNilai,
        ];

        // 7. Top 5 Warga Pelopor Daur Ulang (Eco-Warriors)
        $topNasabahQuery = BankSampah::with(['user.wargaDetail'])
            ->where('status', 'disetujui');
        if ($isRt) {
            $applyRtFilter($topNasabahQuery, $selectedRt);
        }
        $topNasabah = $topNasabahQuery
            ->selectRaw('user_id, SUM(berat) as total_berat, SUM(nilai_uang) as total_nilai, COUNT(*) as frekuensi')
            ->groupBy('user_id')
            ->orderByDesc('total_berat')
            ->limit(5)
            ->get();

        // 8. Log Riwayat Kegiatan / Setoran Sampah Terpaginasi
        $riwayatQuery = BankSampah::with(['user.wargaDetail', 'kategori'])
            ->latest('tanggal')
            ->latest('id');
        if ($isRt) {
            $applyRtFilter($riwayatQuery, $selectedRt);
        }
        $riwayatSetoran = $riwayatQuery->paginate(10, ['*'], 'setoran_page');

        return compact(
            'rwName',
            'activeRts',
            'selectedRt',
            'isRt',
            'currentScopeName',
            'totalBeratRw',
            'totalNilaiRw',
            'totalTransaksiRw',
            'totalNasabahRw',
            'totalPendingRw',
            'totalPenarikanRw',
            'saldoMengendapRw',
            'bankSampahPerRt',
            'currentBerat',
            'currentNilai',
            'currentTransaksi',
            'currentNasabah',
            'currentSaldo',
            'chartKomparasiRt',
            'kategoriBreakdown',
            'chartKategoriLabels',
            'chartKategoriData',
            'trenBulanan',
            'topNasabah',
            'riwayatSetoran'
        );
    }
}
