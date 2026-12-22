<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Aspirasi;
use App\Models\Tagihan;
use App\Models\Pengumuman;
use App\Models\Agenda;
use App\Models\SuratPengajuan;
use App\Models\WargaDetail;
use App\Models\HubunganKeluarga;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role->name ?? '';

        return match ($role) {
            'superadmin' => $this->superadminDashboard(),
            'bendahara', 'bendahara_rt' => $this->bendaharaDashboard(),
            'admin' => $this->adminDashboard(),
            'warga' => $this->wargaDashboard(),
            default => abort(403, 'Unauthorized action.'),
        };
    }

    private function getDemographicStats($userRt = null)
    {
        $query = \App\Models\WargaDetail::query();
        
        if ($userRt && $userRt !== 'Semua RT') {
            $query->where(function($q) use ($userRt) {
                $q->whereHas('kartuKeluarga', fn($k) => $k->where('kartu_keluargas.rt', $userRt))
                  ->orWhere(function($fallback) use ($userRt) {
                      $fallback->whereDoesntHave('kartuKeluarga')
                          ->where(function($inner) use ($userRt) {
                              $inner->where('warga_details.rt', $userRt)
                                    ->orWhereHas('user', fn($u) => $u->where('users.rt', $userRt));
                          });
                  });
            });
        }

        $jenisKelaminStats = (clone $query)->selectRaw('jenis_kelamin, count(id) as count')
            ->whereNotNull('jenis_kelamin')
            ->groupBy('jenis_kelamin')
            ->pluck('count', 'jenis_kelamin')->toArray();

        $pendidikanStats = (clone $query)->join('pendidikans', 'warga_details.pendidikan_id', '=', 'pendidikans.id')
            ->selectRaw('pendidikans.nama, count(warga_details.id) as count')
            ->groupBy('pendidikans.nama')
            ->pluck('count', 'nama')->toArray();

        $pekerjaanStats = (clone $query)->join('pekerjaans', 'warga_details.pekerjaan_id', '=', 'pekerjaans.id')
            ->selectRaw('pekerjaans.nama, count(warga_details.id) as count')
            ->groupBy('pekerjaans.nama')
            ->pluck('count', 'nama')->toArray();

        $statusPerkawinanStats = (clone $query)->join('status_perkawinans', 'warga_details.status_perkawinan_id', '=', 'status_perkawinans.id')
            ->selectRaw('status_perkawinans.nama, count(warga_details.id) as count')
            ->groupBy('status_perkawinans.nama')
            ->pluck('count', 'nama')->toArray();

        $usiaStats = ['Balita (0-5)' => 0, 'Anak (6-17)' => 0, 'Dewasa (18-59)' => 0, 'Lansia (60+)' => 0];
        $wargaDetails = (clone $query)->whereNotNull('tanggal_lahir')->get(['tanggal_lahir']);
        foreach ($wargaDetails as $warga) {
            $age = \Carbon\Carbon::parse($warga->tanggal_lahir)->age;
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

        $hubunganKeluargaStats = (clone $query)->join('hubungan_keluargas', 'warga_details.hubungan_keluarga_id', '=', 'hubungan_keluargas.id')
            ->selectRaw('hubungan_keluargas.nama, count(warga_details.id) as count')
            ->groupBy('hubungan_keluargas.nama')
            ->pluck('count', 'nama')->toArray();

        $statusPendudukStats = (clone $query)->join('status_penduduks', 'warga_details.status_penduduk_id', '=', 'status_penduduks.id')
            ->selectRaw('status_penduduks.nama, count(warga_details.id) as count')
            ->groupBy('status_penduduks.nama')
            ->pluck('count', 'nama')->toArray();

        $agamaStats = (clone $query)->join('agamas', 'warga_details.agama_id', '=', 'agamas.id')
            ->selectRaw('agamas.nama, count(warga_details.id) as count')
            ->groupBy('agamas.nama')
            ->pluck('count', 'nama')->toArray();

        return compact('jenisKelaminStats', 'pendidikanStats', 'pekerjaanStats', 'statusPerkawinanStats', 'usiaStats', 'hubunganKeluargaStats', 'statusPendudukStats', 'agamaStats');
    }

    private function superadminDashboard()
    {
        // Total Warga RW 13
        $totalWarga = User::whereHas('role', function($q) {
            $q->where('name', 'warga');
        })->count();

        $totalPemasukan = Pembayaran::where('status', 'disetujui')->sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $totalKas = $totalPemasukan - $totalPengeluaran;

        $aspirasiBaru = Aspirasi::where('status', 'menunggu')->count();
        $tunggakan = Tagihan::whereIn('status', ['belum_dibayar', 'menunggak'])->count();

        // Chart 1: Distribusi RT Warga (diambil dari relasi warga_details -> kartu_keluargas)
        $roleDistribution = \App\Models\WargaDetail::leftJoin('kartu_keluargas', 'warga_details.kartu_keluarga_id', '=', 'kartu_keluargas.id')
            ->selectRaw("COALESCE(NULLIF(kartu_keluargas.rt, ''), warga_details.rt) as rt_name, count(warga_details.id) as count")
            ->groupBy('rt_name')
            ->pluck('count', 'rt_name')->toArray();

        if (empty($roleDistribution)) {
            $roleDistribution = ['RT 01' => 0, 'RT 02' => 0, 'RT 03' => 0, 'RT 04' => 0];
        }

        // Chart 2: Trend Kas RW 13
        $kasLabels = [];
        $pemasukanData = [];
        $pengeluaranData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $kasLabels[] = $month->translatedFormat('M Y');
            
            $pemasukanData[] = Pembayaran::where('status', 'disetujui')
                ->whereYear('tanggal_pembayaran', $month->year)
                ->whereMonth('tanggal_pembayaran', $month->month)
                ->sum('jumlah');
                
            $pengeluaranData[] = Pengeluaran::whereYear('tanggal', $month->year)
                ->whereMonth('tanggal', $month->month)
                ->sum('jumlah');
        }
        
        $kasTrend = [
            'labels' => $kasLabels,
            'pemasukan' => $pemasukanData,
            'pengeluaran' => $pengeluaranData,
        ];

        $demografi = $this->getDemographicStats();

        return view('superadmin.dashboard', array_merge(compact('totalWarga', 'totalKas', 'aspirasiBaru', 'tunggakan', 'roleDistribution', 'kasTrend'), $demografi));
    }

    private function adminDashboard()
    {
        // Scope to logged in Admin RT's assigned RT
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? 'RT 01';

        // Filter citizens belonging to this RT
        $wargaQuery = User::whereHas('role', fn($q) => $q->where('name', 'warga'))
            ->where(function($q) use ($userRt) {
                $q->where('rt', $userRt)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });

        $wargaCount = (clone $wargaQuery)->count();

        $aktifCount = (clone $wargaQuery)->whereHas('wargaDetail', function($q) {
            $q->where('status_warga', 'aktif');
        })->count();

        // Status Penempatan: breakdown jumlah warga berdasarkan status_warga
        $statusPenempatanCounts = \App\Models\WargaDetail::where(function($q) use ($userRt) {
                $q->where('rt', $userRt)
                  ->orWhereHas('user', fn($u) => $u->where('rt', $userRt));
            })
            ->selectRaw('status_warga, count(id) as count')
            ->groupBy('status_warga')
            ->pluck('count', 'status_warga')
            ->toArray();

        // Jumlah Kartu Keluarga di RT ini
        // Konsisten dengan KartuKeluargaController: hitung berdasarkan Kepala Keluarga,
        // fallback ke no_kk unik bila data hubungan keluarga belum lengkap.
        $kkBaseQuery = WargaDetail::where(function($q) use ($userRt) {
            $q->where('rt', $userRt)
              ->orWhereHas('user', fn($u) => $u->where('rt', $userRt));
        });

        $kkHeaderId = HubunganKeluarga::where('nama', 'like', '%Kepala Keluarga%')->value('id');

        $countByKepala = $kkHeaderId
            ? (clone $kkBaseQuery)->where('hubungan_keluarga_id', $kkHeaderId)->count()
            : 0;

        $countByNoKk = (clone $kkBaseQuery)
            ->whereNotNull('no_kk')
            ->where('no_kk', '!=', '')
            ->pluck('no_kk')
            ->unique()
            ->count();

        $kkCount = max($countByKepala, $countByNoKk);

        // Scope Pengumuman to Semua RT or specific RT
        $pengumumanQuery = Pengumuman::where(function($q) use ($userRt) {
            $q->whereNull('rt_target')
              ->orWhere('rt_target', 'Semua RT')
              ->orWhere('rt_target', $userRt);
        });

        $latestPengumuman = (clone $pengumumanQuery)->latest()->limit(3)->get();

        // Scope Agenda
        $agendaQuery = Agenda::where(function($q) use ($userRt) {
            $q->whereNull('rt_target')
              ->orWhere('rt_target', 'Semua RT')
              ->orWhere('rt_target', $userRt);
        });

        $agendaCount = (clone $agendaQuery)->count();
        $upcomingAgenda = (clone $agendaQuery)->where('tanggal_mulai', '>=', date('Y-m-d'))
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(3)
            ->get();

        // Chart 1: Demografi Status Warga RT ini
        $demografiWarga = \App\Models\WargaDetail::where(function($q) use ($userRt) {
                $q->where('rt', $userRt)
                  ->orWhereHas('user', fn($u) => $u->where('rt', $userRt));
            })
            ->selectRaw('status_warga, count(id) as count')
            ->groupBy('status_warga')
            ->pluck('count', 'status_warga')->toArray();

        if (empty($demografiWarga)) {
            $demografiWarga = ['aktif' => $wargaCount];
        }

        // Chart 2: Trend Pengajuan Surat Warga RT ini (6 Bulan)
        $suratLabels = [];
        $suratData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $suratLabels[] = $month->translatedFormat('M Y');
            
            $suratData[] = SuratPengajuan::whereHas('user', function($q) use ($userRt) {
                    $q->where('rt', $userRt)
                      ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
                })
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        $trendSurat = [
            'labels' => $suratLabels,
            'data' => $suratData,
        ];

        $demografiDetail = $this->getDemographicStats($userRt);

        return view('admin.dashboard', array_merge(compact(
            'wargaCount',
            'aktifCount',
            'kkCount',
            'agendaCount',
            'latestPengumuman',
            'upcomingAgenda',
            'demografiWarga',
            'trendSurat',
            'userRt',
            'statusPenempatanCounts'
        ), $demografiDetail));
    }

    private function wargaDashboard()
    {
        $userId = auth()->id();
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? 'RT 01';
        
        $belumBayarCount = Tagihan::where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->count();
            
        $totalTagihanNominal = Tagihan::where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->sum('nominal');

        // Pengumuman & Agenda filtered by Warga RT
        $latestPengumuman = Pengumuman::where(function($q) use ($userRt) {
                $q->whereNull('rt_target')
                  ->orWhere('rt_target', 'Semua RT')
                  ->orWhere('rt_target', $userRt);
            })
            ->latest()
            ->limit(3)
            ->get();

        $upcomingAgenda = Agenda::where(function($q) use ($userRt) {
                $q->whereNull('rt_target')
                  ->orWhere('rt_target', 'Semua RT')
                  ->orWhere('rt_target', $userRt);
            })
            ->where('tanggal_mulai', '>=', date('Y-m-d'))
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(3)
            ->get();

        $unpaidTagihans = Tagihan::where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->with(['jenisIuran', 'periode', 'pembayarans' => function($q) {
                $q->where('status', 'pending');
            }])
            ->limit(5)
            ->get();

        // Chart 1: Status Tagihan Pribadi
        $tagihanStatus = Tagihan::where('user_id', $userId)
            ->selectRaw('status, count(id) as count')
            ->groupBy('status')
            ->pluck('count', 'status')->toArray();

        // Chart 2: Transparansi Kas RT (6 bulan terakhir)
        $kasLabels = [];
        $pemasukanData = [];
        $pengeluaranData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $kasLabels[] = $month->translatedFormat('M Y');
            
            $pemasukanData[] = Pembayaran::where('status', 'disetujui')
                ->whereHas('user', function($q) use ($userRt) {
                    $q->where('rt', $userRt)
                      ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
                })
                ->whereYear('tanggal_pembayaran', $month->year)
                ->whereMonth('tanggal_pembayaran', $month->month)
                ->sum('jumlah');
                
            $pengeluaranData[] = Pengeluaran::whereHas('user', function($q) use ($userRt) {
                    $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
                })
                ->whereYear('tanggal', $month->year)
                ->whereMonth('tanggal', $month->month)
                ->sum('jumlah');
        }
        
        $kasTrend = [
            'labels' => $kasLabels,
            'pemasukan' => $pemasukanData,
            'pengeluaran' => $pengeluaranData,
        ];

        return view('warga.dashboard', compact('belumBayarCount', 'totalTagihanNominal', 'latestPengumuman', 'upcomingAgenda', 'unpaidTagihans', 'tagihanStatus', 'kasTrend', 'userRt'));
    }

    private function bendaharaDashboard()
    {
        $currentMonth = date('m');
        $currentYear = date('Y');
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;

        $pemasukanQuery = Pembayaran::where('status', 'disetujui');
        $tunggakanQuery = Tagihan::whereIn('status', ['belum_dibayar', 'menunggak']);
        $recentPembayaranQuery = Pembayaran::with(['user', 'tagihan.jenisIuran'])->where('status', 'disetujui');
        $pengeluaranQuery = Pengeluaran::query();

        if ($userRt) {
            $pemasukanQuery->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $tunggakanQuery->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $recentPembayaranQuery->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $pengeluaranQuery->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
        }

        $pemasukanBulanIni = (clone $pemasukanQuery)
            ->whereMonth('tanggal_pembayaran', $currentMonth)
            ->whereYear('tanggal_pembayaran', $currentYear)
            ->sum('jumlah');

        $pengeluaranBulanIni = (clone $pengeluaranQuery)
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->sum('jumlah');

        $totalTunggakan = $tunggakanQuery->sum('nominal');

        $totalPemasukan = (clone $pemasukanQuery)->sum('jumlah');
        $totalPengeluaran = (clone $pengeluaranQuery)->sum('jumlah');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $recentPembayaran = $recentPembayaranQuery->latest('tanggal_pembayaran')->limit(5)->get();
        $recentPengeluaran = (clone $pengeluaranQuery)->latest('tanggal')->limit(5)->get();

        // Chart 1: Proporsi Status Tagihan
        $tagihanStatusQuery = Tagihan::query();
        if ($userRt) {
            $tagihanStatusQuery->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
        }

        $tagihanStatus = $tagihanStatusQuery->selectRaw('status, count(id) as count')
            ->groupBy('status')
            ->pluck('count', 'status')->toArray();

        // Chart 2: Trend Kas 6 Bulan Terakhir
        $kasLabels = [];
        $pemasukanData = [];
        $pengeluaranData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $kasLabels[] = $month->translatedFormat('M Y');
            
            $pemQuery = Pembayaran::where('status', 'disetujui')
                ->whereYear('tanggal_pembayaran', $month->year)
                ->whereMonth('tanggal_pembayaran', $month->month);

            $pengQuery = Pengeluaran::whereYear('tanggal', $month->year)
                ->whereMonth('tanggal', $month->month);

            if ($userRt) {
                $pemQuery->whereHas('user', function($q) use ($userRt) {
                    $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
                });
                $pengQuery->whereHas('user', function($q) use ($userRt) {
                    $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
                });
            }

            $pemasukanData[] = $pemQuery->sum('jumlah');
            $pengeluaranData[] = $pengQuery->sum('jumlah');
        }
        
        $kasTrend = [
            'labels' => $kasLabels,
            'pemasukan' => $pemasukanData,
            'pengeluaran' => $pengeluaranData,
        ];

        return view('bendahara.dashboard', compact(
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'totalTunggakan',
            'saldoKas',
            'recentPembayaran',
            'recentPengeluaran',
            'tagihanStatus',
            'kasTrend',
            'userRt'
        ));
    }
}
