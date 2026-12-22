<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WargaDetail;
use App\Models\HubunganKeluarga;
use Barryvdh\DomPDF\Facade\Pdf;

class KartuKeluargaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $rtFilter = $request->input('rt_filter');
        $statusIuran = $request->input('status_iuran');
        $statusPendudukFilter = $request->input('status_penduduk_id');

        $user = auth()->user();
        $roleId = $user->role_id;
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? null;
        $userNoKk = $user->wargaDetail->no_kk ?? null;

        // Query Kepala Keluarga (citizens with Hubungan Keluarga = 'Kepala Keluarga' or grouped unique no_kk)
        $kkHeaderId = HubunganKeluarga::where('nama', 'like', '%Kepala Keluarga%')->value('id');

        $query = WargaDetail::with([
            'user.tagihans',
            'kartuKeluarga',
            'hubunganKeluarga',
            'agama',
            'statusPerkawinan',
            'pekerjaan',
            'statusPenduduk'
        ]);

        if ($kkHeaderId) {
            $query->where('warga_details.hubungan_keluarga_id', $kkHeaderId);
        }

        // Scope per role
        if ($roleId == 4) {
            // Warga: hanya No KK sendiri
            if ($userNoKk) {
                $query->where('warga_details.no_kk', $userNoKk);
            } else {
                $query->where('warga_details.user_id', $user->id);
            }
        } elseif (in_array($roleId, [3, 5]) && $userRt) {
            // Pengurus RT: hanya RT setempat (prioritaskan relasi kartu_keluargas)
            $query->where(function($q) use ($userRt) {
                $q->whereHas('kartuKeluarga', fn($k) => $k->where('rt', $userRt))
                  ->orWhere(function($fallback) use ($userRt) {
                      $fallback->whereDoesntHave('kartuKeluarga')
                          ->where(function($inner) use ($userRt) {
                              $inner->where('warga_details.rt', $userRt)
                                    ->orWhereHas('user', fn($u) => $u->where('rt', $userRt));
                          });
                  });
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            // Superadmin/RW: Filter RT (prioritaskan relasi kartu_keluargas)
            $query->where(function($q) use ($rtFilter) {
                $q->whereHas('kartuKeluarga', fn($k) => $k->where('rt', $rtFilter))
                  ->orWhere(function($fallback) use ($rtFilter) {
                      $fallback->whereDoesntHave('kartuKeluarga')
                          ->where(function($inner) use ($rtFilter) {
                              $inner->where('warga_details.rt', $rtFilter)
                                    ->orWhereHas('user', fn($u) => $u->where('rt', $rtFilter));
                          });
                  });
            });
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('warga_details.no_kk', 'like', "%{$search}%")
                  ->orWhere('warga_details.nik', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('fullname', 'like', "%{$search}%"))
                  ->orWhereHas('kartuKeluarga', fn($k) => $k->where('no_rumah', 'like', "%{$search}%"));
            });
        }

        if ($statusPendudukFilter) {
            $query->where('warga_details.status_penduduk_id', $statusPendudukFilter);
        }

        if ($statusIuran) {
            if ($statusIuran === 'menunggak') {
                $query->whereHas('user.tagihans', function($q) {
                    $q->whereIn('status', ['menunggak', 'belum_dibayar']);
                });
            } else if ($statusIuran === 'lunas') {
                $query->whereHas('user.tagihans')->whereDoesntHave('user.tagihans', function($q) {
                    $q->whereIn('status', ['menunggak', 'belum_dibayar']);
                });
            } else if ($statusIuran === 'belum_ada') {
                $query->whereDoesntHave('user.tagihans');
            }
        }

        // Ambil satu ID perwakilan per no_kk agar tidak terjadi tampilan ganda
        $uniqueIds = (clone $query)
            ->whereNotNull('warga_details.no_kk')
            ->where('warga_details.no_kk', '!=', '')
            ->selectRaw('MIN(warga_details.id) as id')
            ->groupBy('warga_details.no_kk')
            ->pluck('id');

        // Subquery kartu_keluargas unik per no_kk untuk sorting no_rumah tanpa duplikasi baris
        $kkSortSub = \App\Models\KartuKeluarga::selectRaw('no_kk, MAX(no_rumah) as no_rumah')
            ->groupBy('no_kk');

        // Sort by no_rumah
        $kartuKeluargas = WargaDetail::with([
                'user.tagihans',
                'kartuKeluarga',
                'hubunganKeluarga',
                'agama',
                'statusPerkawinan',
                'pekerjaan',
                'statusPenduduk'
            ])
            ->whereIn('warga_details.id', $uniqueIds)
            ->leftJoinSub($kkSortSub, 'kk_sort', function ($join) {
                $join->on('warga_details.no_kk', '=', 'kk_sort.no_kk');
            })
            ->select('warga_details.*')
            ->orderByRaw('LENGTH(kk_sort.no_rumah) ASC')
            ->orderBy('kk_sort.no_rumah', 'ASC')
            ->paginate(15);
        $statusPenduduks = \App\Models\StatusPenduduk::all();

        // Preload counts of family members for each KK
        $noKkList = $kartuKeluargas->pluck('no_kk')->filter();
        $memberCounts = WargaDetail::whereIn('no_kk', $noKkList)
            ->selectRaw('no_kk, count(id) as total')
            ->groupBy('no_kk')
            ->pluck('total', 'no_kk')
            ->toArray();

        return view('admin.kartu-keluarga.index', compact(
            'kartuKeluargas',
            'memberCounts',
            'search',
            'rtFilter',
            'statusIuran',
            'statusPendudukFilter',
            'statusPenduduks',
            'userRt',
            'roleId'
        ));
    }

    public function show($no_kk)
    {
        $user = auth()->user();
        $roleId = $user->role_id;
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? null;

        // Fetch all family members belonging to this No KK
        $members = WargaDetail::where('no_kk', $no_kk)
            ->with([
                'user',
                'kartuKeluarga',
                'hubunganKeluarga',
                'agama',
                'statusPerkawinan',
                'pekerjaan',
                'statusPenduduk'
            ])
            ->get();

        if ($members->isEmpty()) {
            abort(404, 'Data Kartu Keluarga tidak ditemukan.');
        }

        // Security check for Warga role
        if ($roleId == 4 && $user->wargaDetail->no_kk !== $no_kk) {
            abort(403, 'Anda hanya berhak melihat Kartu Keluarga Anda sendiri.');
        }

        // Find Kepala Keluarga among members
        $kepalaKeluarga = $members->first(function($m) {
            return str_contains(strtolower($m->hubunganKeluarga->nama ?? ''), 'kepala keluarga');
        }) ?? $members->first();

        // Fetch KartuKeluarga and associated DokumenWarga
        $kartuKeluarga = \App\Models\KartuKeluarga::where('no_kk', $no_kk)->with(['dokumenWargas.jenisDokumen'])->first();
        if (!$kartuKeluarga && $kepalaKeluarga) {
            $kartuKeluarga = \App\Models\KartuKeluarga::firstOrCreate(
                ['no_kk' => $no_kk],
                [
                    'rt' => $kepalaKeluarga->rt ?? 'RT 01',
                    'rw' => 'RW 13',
                    'kepala_keluarga_user_id' => $kepalaKeluarga->user_id,
                ]
            );
        }

        $dokumenWargas = $kartuKeluarga ? $kartuKeluarga->dokumenWargas : collect();
        $jenisDokumens = \App\Models\JenisDokumen::all();

        return view('admin.kartu-keluarga.show', compact('members', 'kepalaKeluarga', 'no_kk', 'kartuKeluarga', 'dokumenWargas', 'jenisDokumens'));
    }

    public function cetak($no_kk)
    {
        $user = auth()->user();
        $roleId = $user->role_id;

        $members = WargaDetail::where('no_kk', $no_kk)
            ->with([
                'user',
                'kartuKeluarga',
                'hubunganKeluarga',
                'agama',
                'statusPerkawinan',
                'pekerjaan',
                'statusPenduduk'
            ])
            ->get();

        if ($members->isEmpty()) {
            abort(404, 'Data Kartu Keluarga tidak ditemukan.');
        }

        if ($roleId == 4 && $user->wargaDetail->no_kk !== $no_kk) {
            abort(403, 'Anda hanya berhak mencetak Kartu Keluarga Anda sendiri.');
        }

        $kepalaKeluarga = $members->first(function($m) {
            return str_contains(strtolower($m->hubunganKeluarga->nama ?? ''), 'kepala keluarga');
        }) ?? $members->first();

        $pdf = Pdf::loadView('admin.kartu-keluarga.pdf', compact('members', 'kepalaKeluarga', 'no_kk'));
        return $pdf->download('Kartu_Keluarga_' . $no_kk . '.pdf');
    }

    public function checkKk($no_kk)
    {
        $kk = \App\Models\KartuKeluarga::where('no_kk', $no_kk)->first();
        if ($kk) {
            return response()->json([
                'exists' => true,
                'no_rumah' => $kk->no_rumah,
                'alamat_domisili' => $kk->alamat_domisili,
                'alamat_ktp' => $kk->alamat_ktp,
                'rt' => $kk->rt,
            ]);
        }
        return response()->json(['exists' => false]);
    }

    public function uploadDokumen(Request $request, $no_kk)
    {
        $request->validate([
            'jenis_dokumen_id' => 'required|exists:jenis_dokumens,id',
            'nama_dokumen' => 'required|string|max:255',
            'file_dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'keterangan' => 'nullable|string',
        ], [
            'file_dokumen.max' => 'Ukuran file dokumen melebihi batas maksimum 1 MB (1024 KB). Silakan kecilkan atau kompres ukuran berkas Anda.',
            'file_dokumen.mimes' => 'Format file dokumen harus berupa PDF, JPG, JPEG, atau PNG.',
            'file_dokumen.required' => 'Berkas dokumen wajib diunggah.',
        ]);

        $kartuKeluarga = \App\Models\KartuKeluarga::firstOrCreate(
            ['no_kk' => $no_kk],
            ['rw' => 'RW 13']
        );

        $filePath = null;
        if ($request->hasFile('file_dokumen')) {
            $file = $request->file('file_dokumen');
            $filename = 'dokumen_' . $no_kk . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/dokumen_wargas'), $filename);
            $filePath = 'uploads/dokumen_wargas/' . $filename;
        }

        \App\Models\DokumenWarga::create([
            'kartu_keluarga_id' => $kartuKeluarga->id,
            'jenis_dokumen_id' => $request->jenis_dokumen_id,
            'nama_dokumen' => $request->nama_dokumen,
            'file_dokumen' => $filePath,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Dokumen / Berkas Warga berhasil diunggah.');
    }

    public function downloadDokumen($id)
    {
        $dokumen = \App\Models\DokumenWarga::findOrFail($id);
        $fullPath = public_path($dokumen->file_dokumen);
        if (!file_exists($fullPath)) {
            return back()->with('error', 'Berkas dokumen tidak ditemukan di server.');
        }

        return response()->download($fullPath, $dokumen->nama_dokumen . '.' . pathinfo($fullPath, PATHINFO_EXTENSION));
    }

    public function destroyDokumen($id)
    {
        $dokumen = \App\Models\DokumenWarga::findOrFail($id);
        if ($dokumen->file_dokumen && file_exists(public_path($dokumen->file_dokumen))) {
            @unlink(public_path($dokumen->file_dokumen));
        }
        $dokumen->delete();

        return back()->with('success', 'Dokumen warga berhasil dihapus.');
    }
}
