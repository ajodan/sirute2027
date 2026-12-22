<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WargaDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Barryvdh\DomPDF\Facade\Pdf;

class DptController extends Controller
{
    /** Role yang memiliki scope seluruh RW (bisa lihat semua RT). */
    private const RW_ROLES = ['superadmin', 'bendahara'];

    /** Daftar RT aktif. */
    private const ACTIVE_RTS = ['RT 01', 'RT 02', 'RT 03', 'RT 04'];

    // ─────────────────────────────────────────────────────────────────────────
    // Halaman DPT Berdasarkan NIK
    // ─────────────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $user = auth()->user();
        $roleName = $user->role->name ?? '';
        $userRt = $user->rt ?? $user->wargaDetail?->rt ?? null;
        $isRwScope = in_array($roleName, self::RW_ROLES);

        // ── Tanggal Hari-H Pemilihan ─────────────────────────────────────────
        $tanggalHariH = $request->input('tanggal_hari_h')
            ? Carbon::parse($request->input('tanggal_hari_h'))
            : Carbon::today();

        // ── Filter RT ────────────────────────────────────────────────────────
        $rtFilter = $isRwScope
            ? ($request->input('rt_filter') ?: null)
            : $userRt;

        // ── Search & Filter JK ───────────────────────────────────────────────
        $search = $request->input('search');
        $filterJK = $request->input('jenis_kelamin');

        // ── Build Query DPT ──────────────────────────────────────────────────
        $query = $this->buildDptQuery($rtFilter, $tanggalHariH, $search, $filterJK);

        // Stat counts (before pagination)
        $totalDpt = (clone $query)->count();
        $totalLaki = (clone $query)->where('warga_details.jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = (clone $query)->where('warga_details.jenis_kelamin', 'Perempuan')->count();
        $totalKk = (clone $query)->whereNotNull('warga_details.no_kk')->where('warga_details.no_kk', '!=', '')->distinct('warga_details.no_kk')->count('warga_details.no_kk');

        // Paginate per NIK (Urut Abjad Nama A-Z)
        $dptList = $query->with([
            'user',
            'kartuKeluarga',
            'statusPerkawinan',
            'pekerjaan',
            'statusPenduduk',
        ])
        ->leftJoin('users', 'warga_details.user_id', '=', 'users.id')
        ->select('warga_details.*')
        ->orderBy('users.fullname', 'asc')
        ->paginate(25)
        ->withQueryString();

        return view('admin.dpt.index', compact(
            'dptList',
            'totalKk',
            'totalDpt',
            'totalLaki',
            'totalPerempuan',
            'tanggalHariH',
            'rtFilter',
            'search',
            'filterJK',
            'isRwScope',
            'userRt'
        ));
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Halaman DPT Berdasarkan Kartu Keluarga (KK)
    // ─────────────────────────────────────────────────────────────────────────

    public function indexKk(Request $request)
    {
        $user = auth()->user();
        $roleName = $user->role->name ?? '';
        $userRt = $user->rt ?? $user->wargaDetail?->rt ?? null;
        $isRwScope = in_array($roleName, self::RW_ROLES);

        $tanggalHariH = $request->input('tanggal_hari_h')
            ? Carbon::parse($request->input('tanggal_hari_h'))
            : Carbon::today();

        $rtFilter = $isRwScope
            ? ($request->input('rt_filter') ?: null)
            : $userRt;

        $search = $request->input('search');
        $filterJK = $request->input('jenis_kelamin');

        $query = $this->buildDptQuery($rtFilter, $tanggalHariH, $search, $filterJK);

        // Overall DPT statistics
        $totalDpt = (clone $query)->count();
        $totalLaki = (clone $query)->where('warga_details.jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = (clone $query)->where('warga_details.jenis_kelamin', 'Perempuan')->count();

        // Get list of distinct no_kk that have DPT voters, ordered by no_rumah
        $allNoKks = (clone $query)
            ->whereNotNull('warga_details.no_kk')
            ->where('warga_details.no_kk', '!=', '')
            ->leftJoin('kartu_keluargas', 'warga_details.kartu_keluarga_id', '=', 'kartu_keluargas.id')
            ->select('warga_details.no_kk', 'kartu_keluargas.no_rumah')
            ->distinct()
            ->orderByRaw('LENGTH(kartu_keluargas.no_rumah) ASC')
            ->orderBy('kartu_keluargas.no_rumah', 'ASC')
            ->orderBy('warga_details.no_kk', 'ASC')
            ->pluck('warga_details.no_kk');

        $totalKk = $allNoKks->count();

        // Paginate KK list
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentPageKks = $allNoKks->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginatedKks = new LengthAwarePaginator(
            $currentPageKks,
            $totalKk,
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        // Fetch DPT members for the current page's KKs ordered by no_rumah
        $dptMembers = (clone $query)
            ->with(['user', 'kartuKeluarga.kepalaKeluargaUser', 'hubunganKeluarga', 'statusPerkawinan', 'pekerjaan'])
            ->leftJoin('users', 'warga_details.user_id', '=', 'users.id')
            ->leftJoin('kartu_keluargas', 'warga_details.kartu_keluarga_id', '=', 'kartu_keluargas.id')
            ->select('warga_details.*')
            ->whereIn('warga_details.no_kk', $currentPageKks)
            ->orderByRaw('LENGTH(kartu_keluargas.no_rumah) ASC')
            ->orderBy('kartu_keluargas.no_rumah', 'ASC')
            ->orderBy('warga_details.no_kk')
            ->orderBy('users.fullname')
            ->get();

        $dptGrouped = collect();
        foreach ($currentPageKks as $noKkItem) {
            $members = $dptMembers->where('no_kk', $noKkItem);
            if ($members->isNotEmpty()) {
                $dptGrouped->put($noKkItem, $members->values());
            }
        }

        return view('admin.dpt.index_kk', compact(
            'paginatedKks',
            'dptGrouped',
            'totalKk',
            'totalDpt',
            'totalLaki',
            'totalPerempuan',
            'tanggalHariH',
            'rtFilter',
            'search',
            'filterJK',
            'isRwScope',
            'userRt'
        ));
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Export PDF (Per NIK)
    // ─────────────────────────────────────────────────────────────────────────

    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $roleName = $user->role->name ?? '';
        $userRt = $user->rt ?? $user->wargaDetail?->rt ?? null;
        $isRwScope = in_array($roleName, self::RW_ROLES);

        $tanggalHariH = $request->input('tanggal_hari_h')
            ? Carbon::parse($request->input('tanggal_hari_h'))
            : Carbon::today();

        $rtFilter = $isRwScope
            ? ($request->input('rt_filter') ?: null)
            : $userRt;

        $search = $request->input('search');
        $filterJK = $request->input('jenis_kelamin');

        $dptList = $this->buildDptQuery($rtFilter, $tanggalHariH, $search, $filterJK)
            ->with(['user', 'kartuKeluarga', 'statusPerkawinan', 'pekerjaan'])
            ->leftJoin('users', 'warga_details.user_id', '=', 'users.id')
            ->select('warga_details.*')
            ->orderBy('users.fullname', 'asc')
            ->get();

        $totalDpt = $dptList->count();
        $totalLaki = $dptList->where('jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = $dptList->where('jenis_kelamin', 'Perempuan')->count();

        $rtLabel = $rtFilter ?? 'Semua RT';

        $pdf = Pdf::loadView('admin.dpt.pdf', compact(
            'dptList',
            'tanggalHariH',
            'rtLabel',
            'totalDpt',
            'totalLaki',
            'totalPerempuan'
        ))->setPaper('a4', 'landscape');

        $filename = 'DPT_NIK_' . str_replace(' ', '_', $rtLabel) . '_RW13_' . $tanggalHariH->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Export PDF (Per Kartu Keluarga)
    // ─────────────────────────────────────────────────────────────────────────

    public function exportKkPdf(Request $request)
    {
        $user = auth()->user();
        $roleName = $user->role->name ?? '';
        $userRt = $user->rt ?? $user->wargaDetail?->rt ?? null;
        $isRwScope = in_array($roleName, self::RW_ROLES);

        $tanggalHariH = $request->input('tanggal_hari_h')
            ? Carbon::parse($request->input('tanggal_hari_h'))
            : Carbon::today();

        $rtFilter = $isRwScope
            ? ($request->input('rt_filter') ?: null)
            : $userRt;

        $search = $request->input('search');
        $filterJK = $request->input('jenis_kelamin');

        $allMembers = $this->buildDptQuery($rtFilter, $tanggalHariH, $search, $filterJK)
            ->with(['user', 'kartuKeluarga.kepalaKeluargaUser', 'hubunganKeluarga', 'statusPerkawinan', 'pekerjaan'])
            ->leftJoin('users', 'warga_details.user_id', '=', 'users.id')
            ->leftJoin('kartu_keluargas', 'warga_details.kartu_keluarga_id', '=', 'kartu_keluargas.id')
            ->select('warga_details.*')
            ->orderByRaw('LENGTH(kartu_keluargas.no_rumah) ASC')
            ->orderBy('kartu_keluargas.no_rumah', 'ASC')
            ->orderBy('warga_details.no_kk')
            ->orderBy('users.fullname')
            ->get();

        $totalDpt = $allMembers->count();
        $totalLaki = $allMembers->where('jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = $allMembers->where('jenis_kelamin', 'Perempuan')->count();

        $dptGrouped = $allMembers->groupBy('no_kk');
        $totalKk = $dptGrouped->count();

        $rtLabel = $rtFilter ?? 'Semua RT';

        $pdf = Pdf::loadView('admin.dpt.pdf_kk', compact(
            'dptGrouped',
            'tanggalHariH',
            'rtLabel',
            'totalKk',
            'totalDpt',
            'totalLaki',
            'totalPerempuan'
        ))->setPaper('a4', 'landscape');

        $filename = 'DPT_KK_' . str_replace(' ', '_', $rtLabel) . '_RW13_' . $tanggalHariH->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Query Builder DPT (Syarat UU 7/2017)
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Membangun query WargaDetail yang memenuhi syarat pemilih berdasarkan:
     *  - UU No. 7 Tahun 2017 tentang Pemilihan Umum, Pasal 198-200
     *  - PKPU tentang Pemutakhiran Data Pemilih
     *
     * Syarat:
     *  1. WNI (semua warga yang terdaftar)
     *  2. Usia >= 17 thn pada tanggal hari-H  ATAU  sudah/pernah menikah
     *  3. Bukan anggota TNI / Polri aktif (Pasal 200 UU 7/2017)
     *  4. Status warga = aktif (bukan pindah/meninggal)
     *  5. Hanya Status Penduduk = Tetap
     *  6. Memiliki NIK
     */
    private function buildDptQuery(?string $rtFilter, Carbon $tanggalHariH, ?string $search = null, ?string $filterJK = null)
    {
        // Tanggal batas usia: lahir <= tanggal ini → usia >= 17 thn pada hari-H
        $batasUsia17 = $tanggalHariH->copy()->subYears(17);

        $query = WargaDetail::query()
            // ── Syarat 6: Harus punya NIK ──────────────────────────────────
            ->whereNotNull('warga_details.nik')
            ->where('warga_details.nik', '!=', '')

            // ── Syarat 4: Status warga aktif ───────────────────────────────
            ->where('warga_details.status_warga', 'aktif')

            // ── Syarat 2: Usia >= 17 ATAU sudah/pernah menikah ─────────────
            ->where(function ($q) use ($batasUsia17) {
                // Usia >= 17 pada hari H (tanggal_lahir <= batasUsia17)
                $q->where('warga_details.tanggal_lahir', '<=', $batasUsia17->toDateString())
                    // ATAU status perkawinan bukan "Belum Kawin" (sudah/pernah menikah)
                    ->orWhereHas('statusPerkawinan', function ($sp) {
                        $sp->whereIn('nama', ['Kawin', 'Cerai Hidup', 'Cerai Mati']);
                    });
            })

            // ── Syarat 3: Bukan TNI / Polri aktif ──────────────────────────
            ->where(function ($q) {
                $q->whereNull('warga_details.pekerjaan_id')
                    ->orWhereHas('pekerjaan', function ($p) {
                        $p->where('nama', '!=', 'TNI / Polri');
                    });
            })

            // ── Syarat 5: Hanya Status Penduduk = Tetap ────────────────────
            ->whereHas('statusPenduduk', function ($sp) {
                $sp->where('nama', 'Tetap');
            });

        // ── Filter Wilayah RT (prioritaskan relasi kartu_keluargas) ───────
        if ($rtFilter) {
            $query->where(function ($q) use ($rtFilter) {
                $q->whereHas('kartuKeluarga', fn($k) => $k->where('kartu_keluargas.rt', $rtFilter))
                    ->orWhere(function ($fallback) use ($rtFilter) {
                        $fallback->whereDoesntHave('kartuKeluarga')
                            ->where(function ($inner) use ($rtFilter) {
                                $inner->where('warga_details.rt', $rtFilter)
                                    ->orWhereHas('user', fn($u) => $u->where('users.rt', $rtFilter));
                            });
                    });
            });
        }

        // ── Filter Pencarian ──────────────────────────────────────────────
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('fullname', 'like', "%{$search}%"))
                    ->orWhere('warga_details.nik', 'like', "%{$search}%")
                    ->orWhereHas('kartuKeluarga', fn($kk) => $kk->where('no_kk', 'like', "%{$search}%"));
            });
        }

        // ── Filter Jenis Kelamin ──────────────────────────────────────────
        if ($filterJK) {
            $query->where('warga_details.jenis_kelamin', $filterJK);
        }

        return $query;
    }
}
