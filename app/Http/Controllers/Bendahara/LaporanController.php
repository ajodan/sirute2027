<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        $rtFilter = $request->input('rt_filter');

        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;

        $query = \App\Models\Transaksi::with('user.wargaDetail')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        if (in_array(auth()->user()->role_id, [3, 5]) && $userRt) {
            $query->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $query->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        $transaksi = $query->orderBy('tanggal', 'desc')->get();
            
        $totalPemasukan = $transaksi->where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $transaksi->where('jenis', 'pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        return view('bendahara.laporan.index', compact('transaksi', 'totalPemasukan', 'totalPengeluaran', 'saldo', 'bulan', 'tahun', 'rtFilter', 'userRt'));
    }

    public function exportPdf(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        $rtFilter = $request->input('rt_filter');

        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;

        $query = \App\Models\Transaksi::with('user.wargaDetail')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        if (in_array(auth()->user()->role_id, [3, 5]) && $userRt) {
            $query->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $query->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        $transaksi = $query->orderBy('tanggal', 'asc')->get();
            
        $totalPemasukan = $transaksi->where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $transaksi->where('jenis', 'pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        $namaBulan = date('F', mktime(0, 0, 0, $bulan, 10));
        
        $pdf = Pdf::loadView('bendahara.laporan.pdf', compact('transaksi', 'totalPemasukan', 'totalPengeluaran', 'saldo', 'namaBulan', 'tahun', 'rtFilter', 'userRt'));
        
        return $pdf->download("Laporan_Keuangan_" . ($rtFilter ?? 'RW13') . "_{$namaBulan}_{$tahun}.pdf");
    }
}
