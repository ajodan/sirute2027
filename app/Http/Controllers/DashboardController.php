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
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role->name ?? '';

        return match ($role) {
            'superadmin' => $this->superadminDashboard(),
            'bendahara' => $this->bendaharaDashboard(),
            'admin' => $this->adminDashboard(),
            'warga' => $this->wargaDashboard(),
            default => abort(403, 'Unauthorized action.'),
        };
    }

    private function superadminDashboard()
    {
        $totalWarga = User::whereHas('role', function($q) {
            $q->where('name', 'warga');
        })->count();

        $totalPemasukan = Pembayaran::where('status', 'disetujui')->sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $totalKas = $totalPemasukan - $totalPengeluaran;

        $aspirasiBaru = Aspirasi::where('status', 'menunggu')->count();
        $tunggakan = Tagihan::whereIn('status', ['belum_dibayar', 'menunggak'])->count();

        // Chart 1: Distribusi Role
        $roleDistribution = User::join('roles', 'users.role_id', '=', 'roles.id')
            ->selectRaw('roles.name, count(users.id) as count')
            ->groupBy('roles.name')
            ->pluck('count', 'name')->toArray();

        // Chart 2: Trend Kas 6 Bulan Terakhir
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

        return view('superadmin.dashboard', compact('totalWarga', 'totalKas', 'aspirasiBaru', 'tunggakan', 'roleDistribution', 'kasTrend'));
    }

    private function adminDashboard()
    {
        $wargaCount = User::whereHas('role', function($q) {
            $q->where('name', 'warga');
        })->count();

        $aktifCount = User::whereHas('role', function($q) {
            $q->where('name', 'warga');
        })->whereHas('wargaDetail', function($q) {
            $q->where('status_warga', 'aktif');
        })->count();

        $pengumumanCount = Pengumuman::count();
        $agendaCount = Agenda::count();

        $latestPengumuman = Pengumuman::latest()->limit(3)->get();
        $upcomingAgenda = Agenda::where('tanggal_mulai', '>=', date('Y-m-d'))->orderBy('tanggal_mulai', 'asc')->limit(3)->get();

        // Chart 1: Demografi Status Warga
        $demografiWarga = \App\Models\WargaDetail::selectRaw('status_warga, count(id) as count')
            ->groupBy('status_warga')
            ->pluck('count', 'status_warga')->toArray();
        if (empty($demografiWarga)) $demografiWarga = ['aktif' => $wargaCount]; // Fallback

        // Chart 2: Trend Pengajuan Surat 6 Bulan Terakhir
        $suratLabels = [];
        $suratData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $suratLabels[] = $month->translatedFormat('M Y');
            $suratData[] = SuratPengajuan::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }
        $trendSurat = [
            'labels' => $suratLabels,
            'data' => $suratData,
        ];

        return view('admin.dashboard', compact('wargaCount', 'aktifCount', 'pengumumanCount', 'agendaCount', 'latestPengumuman', 'upcomingAgenda', 'demografiWarga', 'trendSurat'));
    }

    private function wargaDashboard()
    {
        $userId = auth()->id();
        
        $belumBayarCount = Tagihan::where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->count();
            
        $totalTagihanNominal = Tagihan::where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->sum('nominal');

        $latestPengumuman = Pengumuman::latest()->limit(3)->get();
        $upcomingAgenda = Agenda::where('tanggal_mulai', '>=', date('Y-m-d'))->orderBy('tanggal_mulai', 'asc')->limit(3)->get();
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

        return view('warga.dashboard', compact('belumBayarCount', 'totalTagihanNominal', 'latestPengumuman', 'upcomingAgenda', 'unpaidTagihans', 'tagihanStatus', 'kasTrend'));
    }

    private function bendaharaDashboard()
    {
        $currentMonth = date('m');
        $currentYear = date('Y');

        $pemasukanBulanIni = Pembayaran::whereMonth('tanggal_pembayaran', $currentMonth)
            ->whereYear('tanggal_pembayaran', $currentYear)
            ->where('status', 'disetujui')
            ->sum('jumlah');

        $pengeluaranBulanIni = Pengeluaran::whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->sum('jumlah');

        $totalTunggakan = Tagihan::whereIn('status', ['belum_dibayar', 'menunggak'])
            ->sum('nominal');

        $totalPemasukan = Pembayaran::where('status', 'disetujui')->sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $recentPembayaran = Pembayaran::with(['user', 'tagihan.jenisIuran'])
            ->where('status', 'disetujui')
            ->latest('tanggal_pembayaran')
            ->limit(5)
            ->get();

        $recentPengeluaran = Pengeluaran::latest('tanggal')
            ->limit(5)
            ->get();

        // Chart 1: Proporsi Status Tagihan Global
        $tagihanStatus = Tagihan::selectRaw('status, count(id) as count')
            ->groupBy('status')
            ->pluck('count', 'status')->toArray();

        // Chart 2: Trend Kas 6 Bulan Terakhir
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

        return view('bendahara.dashboard', compact(
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'totalTunggakan',
            'saldoKas',
            'recentPembayaran',
            'recentPengeluaran',
            'tagihanStatus',
            'kasTrend'
        ));
    }
}
