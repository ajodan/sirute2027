<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $periodes = \App\Models\Periode::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        
        $queryTagihan = \App\Models\Tagihan::with(['user.wargaDetail', 'periode', 'jenisIuran'])->latest();
        $queryWarga = \App\Models\User::whereHas('role', function($q) {
            $q->whereIn('name', ['warga', 'bendahara', 'admin', 'bendahara_rt']);
        })->whereHas('wargaDetail', function($q) {
            $q->where('status_warga', 'aktif');
        })->where('status_aktif', 'aktif')->orderBy('fullname');

        if (in_array(auth()->user()->role_id, [3, 5]) && $userRt) {
            $queryTagihan->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $queryWarga->where(function($q) use ($userRt) {
                $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $queryTagihan->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
            $queryWarga->where(function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        $tagihans = $queryTagihan->paginate(20);
        $wargas = $queryWarga->get();
        $jenisIurans = \App\Models\JenisIuran::all();

        return view('bendahara.tagihan.index', compact('periodes', 'tagihans', 'wargas', 'jenisIurans', 'rtFilter', 'userRt'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'periode_id' => 'required|exists:periodes,id',
            'user_id' => 'required',
            'jenis_iuran_id' => 'required',
        ]);

        $periode = \App\Models\Periode::find($request->periode_id);
        
        if ($periode->status != 'aktif') {
            return back()->with('error', 'Periode ini sudah ditutup, tidak dapat membuat tagihan baru.');
        }

        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;

        if ($request->user_id == 'all') {
            $query = \App\Models\User::whereHas('role', function($q) {
                $q->whereIn('name', ['warga', 'bendahara', 'admin', 'bendahara_rt']);
            })->whereHas('wargaDetail', function($q) {
                $q->where('status_warga', 'aktif');
            })->where('status_aktif', 'aktif');

            if (in_array(auth()->user()->role_id, [3, 5]) && $userRt) {
                $query->where(function($q) use ($userRt) {
                    $q->where('rt', $userRt)->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
                });
            }

            $wargaUsers = $query->get();
        } else {
            $wargaUsers = \App\Models\User::where('id', $request->user_id)->get();
        }

        if ($request->jenis_iuran_id == 'all') {
            $jenisIurans = \App\Models\JenisIuran::all();
        } else {
            $jenisIurans = \App\Models\JenisIuran::where('id', $request->jenis_iuran_id)->get();
        }
        
        $count = 0;

        foreach ($wargaUsers as $warga) {
            foreach ($jenisIurans as $iuran) {
                $exists = \App\Models\Tagihan::where('user_id', $warga->id)
                    ->where('periode_id', $periode->id)
                    ->where('jenis_iuran_id', $iuran->id)
                    ->exists();

                if (!$exists) {
                    \App\Models\Tagihan::create([
                        'user_id' => $warga->id,
                        'periode_id' => $periode->id,
                        'jenis_iuran_id' => $iuran->id,
                        'nominal' => $iuran->nominal,
                        'status' => 'belum_dibayar',
                    ]);

                    \App\Models\Notifikasi::send(
                        $warga->id,
                        'Tagihan Baru Diterbitkan',
                        "Tagihan {$iuran->nama_iuran} untuk periode " . date('F', mktime(0, 0, 0, $periode->bulan, 10)) . " {$periode->tahun} sebesar Rp " . number_format($iuran->nominal, 0, ',', '.') . " telah diterbitkan."
                    );

                    $count++;
                }
            }
        }

        return back()->with('success', "Berhasil membuat $count tagihan baru untuk periode ini.");
    }
}
