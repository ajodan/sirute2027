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
use App\Models\Berita;
use App\Models\Banner;
use App\Services\StatistikRwService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    protected StatistikRwService $statistikService;

    public function __construct(StatistikRwService $statistikService)
    {
        $this->statistikService = $statistikService;
    }

    public function index()
    {
        // Statistik Wilayah RW & RT
        $rwStats = $this->statistikService->getFullStatistics();
        $totalWarga = $rwStats['totalWargaRw'];
        $totalKk = $rwStats['totalKkRw'];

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

        // Data Profil Struktur Pengurus RW & Rincian per RT
        $pengurusData = $this->statistikService->getPengurusProfileData();

        // Berita Terbaru untuk Homepage
        $beritaList = Schema::hasTable('beritas')
            ? Berita::with('user')->published()->latest('tanggal_publish')->latest('id')->limit(3)->get()
            : collect();

        // Banner Aktif untuk Hero Homepage
        $banners = Schema::hasTable('banners')
            ? Banner::active()->get()
            : collect();

        return view('welcome', array_merge($rwStats, compact(
            'totalWarga',
            'totalKk',
            'saldoKas',
            'totalPemasukan',
            'totalPengeluaran',
            'pengumumanList',
            'agendaList',
            'umkmList',
            'kasTrend',
            'recentPemasukan',
            'recentPengeluaran',
            'pengurusData',
            'beritaList',
            'banners'
        )));
    }

    /**
     * Halaman Publik Data Statistik Kependudukan RW & RT.
     */
    public function statistik(Request $request)
    {
        $fullStats = $this->statistikService->getFullStatistics();
        $activeRts = $fullStats['activeRts'];

        $selectedRt = $request->query('rt');
        if ($selectedRt && !in_array($selectedRt, $activeRts)) {
            $selectedRt = null;
        }

        return view('public.statistik', array_merge($fullStats, [
            'selectedRt' => $selectedRt,
        ]));
    }

    public function pengumuman(Request $request)
    {
        $query = Pengumuman::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        $activeRts = $this->statistikService->getActiveRts();
        $selectedRt = $request->input('rt');
        if ($selectedRt && in_array($selectedRt, $activeRts)) {
            $query->where(function($q) use ($selectedRt) {
                $q->where('rt_target', $selectedRt)
                  ->orWhere('rt_target', 'Semua RT')
                  ->orWhereNull('rt_target');
            });
        }

        $pengumumanList = $query->latest()->paginate(9);
        $rwName = $this->statistikService->getRwName();

        return view('public.pengumuman', compact('pengumumanList', 'activeRts', 'selectedRt', 'rwName'));
    }

    public function agenda(Request $request)
    {
        $agendaQuery = Agenda::query();
        $activeRts = $this->statistikService->getActiveRts();
        $selectedRt = $request->input('rt');

        if ($selectedRt && in_array($selectedRt, $activeRts)) {
            $agendaQuery->where(function($q) use ($selectedRt) {
                $q->where('rt_target', $selectedRt)
                  ->orWhere('rt_target', 'Semua RT')
                  ->orWhereNull('rt_target');
            });
        }

        $agendaList = $agendaQuery->orderBy('tanggal_mulai', 'desc')->paginate(8);
        $kegiatanList = Kegiatan::orderBy('tanggal', 'desc')->paginate(8);
        $rwName = $this->statistikService->getRwName();

        return view('public.agenda', compact('agendaList', 'kegiatanList', 'activeRts', 'selectedRt', 'rwName'));
    }

    public function transparansi(Request $request)
    {
        $selectedRt = $request->input('rt');
        $data = $this->statistikService->getTransparansiKasData($selectedRt);

        return view('public.transparansi', $data);
    }

    /**
     * Halaman Publik Laporan Kegiatan Bank Sampah RW & Masing-Masing RT.
     */
    public function bankSampah(Request $request)
    {
        $selectedRt = $request->input('rt');
        $data = $this->statistikService->getBankSampahData($selectedRt);

        return view('public.bank-sampah', $data);
    }

    /**
     * Halaman Publik Daftar Berita & Kabar Warga RW & RT.
     */
    public function berita(Request $request)
    {
        $activeRts = $this->statistikService->getActiveRts();
        $rwName = $this->statistikService->getRwName();
        $selectedRt = $request->input('rt');

        $kategoris = ['Umum', 'Kegiatan', 'Lingkungan', 'Keamanan', 'Sosial', 'Kesehatan', 'Ekonomi'];

        if (!Schema::hasTable('beritas')) {
            $beritaList = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
            return view('public.berita', compact('beritaList', 'activeRts', 'selectedRt', 'rwName', 'kategoris'));
        }

        $query = Berita::with('user')->published();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkasan', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($selectedRt && in_array($selectedRt, $activeRts)) {
            $query->where(function ($q) use ($selectedRt) {
                $q->where('rt_target', $selectedRt)
                    ->orWhere('rt_target', 'Semua RT')
                    ->orWhereNull('rt_target');
            });
        }

        $beritaList = $query->latest('tanggal_publish')->latest('id')->paginate(9)->withQueryString();

        return view('public.berita', compact('beritaList', 'activeRts', 'selectedRt', 'rwName', 'kategoris'));
    }

    /**
     * Halaman Publik Detail Berita.
     */
    public function beritaShow(string $slug)
    {
        if (!Schema::hasTable('beritas')) {
            abort(404);
        }

        $berita = Berita::with('user')->published()->where('slug', $slug)->firstOrFail();
        $berita->increment('views');

        $rwName = $this->statistikService->getRwName();
        $beritaTerkait = Berita::published()
            ->where('id', '!=', $berita->id)
            ->latest('tanggal_publish')
            ->latest('id')
            ->limit(4)
            ->get();

        return view('public.berita-show', compact('berita', 'beritaTerkait', 'rwName'));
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
