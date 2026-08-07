<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pengumuman;
use App\Models\Agenda;
use App\Models\Kegiatan;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Umkm;
use App\Models\RtProfile;
use App\Models\Aset;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        // Stats
        $totalWarga = User::whereHas('role', function($q) {
            $q->where('name', 'warga');
        })->count();

        $totalPemasukan = Pembayaran::where('status', 'disetujui')->sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $pengumumanList = Pengumuman::latest()->limit(4)->get();
        $agendaList = Agenda::where('tanggal_mulai', '>=', date('Y-m-d'))
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(4)
            ->get();
        
        $umkmList = Umkm::where('status', 'disetujui')
            ->latest()
            ->limit(6)
            ->get();

        // Trend Kas 6 Bulan Terakhir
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

        $recentPemasukan = Pembayaran::with(['user', 'tagihan.jenisIuran'])
            ->where('status', 'disetujui')
            ->latest('tanggal_pembayaran')
            ->limit(4)
            ->get();

        $recentPengeluaran = Pengeluaran::latest('tanggal')
            ->limit(4)
            ->get();

        return view('welcome', compact(
            'totalWarga',
            'saldoKas',
            'totalPemasukan',
            'totalPengeluaran',
            'pengumumanList',
            'agendaList',
            'umkmList',
            'kasTrend',
            'recentPemasukan',
            'recentPengeluaran'
        ));
    }

    public function pengumuman(Request $request)
    {
        $query = Pengumuman::query();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        $pengumumanList = $query->latest()->paginate(9);

        return view('public.pengumuman', compact('pengumumanList'));
    }

    public function agenda(Request $request)
    {
        $agendaList = Agenda::orderBy('tanggal_mulai', 'desc')->paginate(8);
        $kegiatanList = Kegiatan::orderBy('tanggal', 'desc')->paginate(8);

        return view('public.agenda', compact('agendaList', 'kegiatanList'));
    }

    public function transparansi()
    {
        $totalPemasukan = Pembayaran::where('status', 'disetujui')->sum('jumlah');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $pemasukanList = Pembayaran::with(['user', 'tagihan.jenisIuran'])
            ->where('status', 'disetujui')
            ->latest('tanggal_pembayaran')
            ->paginate(10, ['*'], 'pemasukan_page');

        $pengeluaranList = Pengeluaran::latest('tanggal')
            ->paginate(10, ['*'], 'pengeluaran_page');

        // Trend 12 Bulan
        $kasLabels = [];
        $pemasukanData = [];
        $pengeluaranData = [];
        for ($i = 11; $i >= 0; $i--) {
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

        return view('public.transparansi', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'pemasukanList',
            'pengeluaranList',
            'kasTrend'
        ));
    }

    public function umkm(Request $request)
    {
        $userRt = auth()->check() ? (auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null) : null;
        $rtFilter = $request->input('rt_filter', $userRt);

        $query = Umkm::whereIn('status', ['aktif', 'disetujui']);

        if ($rtFilter) {
            $query->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_usaha', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%')
                  ->orWhere('kategori', 'like', '%' . $request->search . '%');
            });
        }

        $umkmList = $query->latest()->paginate(12);

        return view('public.umkm', compact('umkmList', 'rtFilter', 'userRt'));
    }

}
