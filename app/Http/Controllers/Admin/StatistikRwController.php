<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatistikRwService;

class StatistikRwController extends Controller
{
    protected StatistikRwService $statistikService;

    public function __construct(StatistikRwService $statistikService)
    {
        $this->statistikService = $statistikService;
    }

    /**
     * Arahkan ke tampilan RW (semua RT) atau RT (satu RT) berdasarkan role.
     */
    public function index()
    {
        $user = auth()->user();
        $roleName = $user->role->name ?? '';
        $userRt = $user->wargaDetail?->kartuKeluarga?->rt ?? $user->rt ?? $user->wargaDetail?->rt ?? null;

        // Role-role yang punya scope RW (Superadmin & Bendahara RW):
        $isRwScope = in_array($roleName, ['superadmin', 'bendahara']);

        if ($isRwScope) {
            return $this->rwView();
        }

        // Role RT: admin (ketua RT), warga, bendahara_rt
        return $this->rtView($userRt);
    }

    private function rwView()
    {
        $fullStats = $this->statistikService->getFullStatistics();

        return view('admin.statistik-rw.index', $fullStats);
    }

    private function rtView(?string $userRt)
    {
        $activeRts = $this->statistikService->getActiveRts();
        if (!$userRt || !in_array($userRt, $activeRts)) {
            $userRt = $activeRts[0];
        }

        $rwName = $this->statistikService->getRwName();
        $currentRt = $userRt;

        $summary = $this->statistikService->buildRtSummary($currentRt);
        $rtDemografi = $this->statistikService->getDemografiStats($currentRt);
        $detail = $this->statistikService->buildRtDetail($currentRt);

        return view('admin.statistik-rw.rt', compact(
            'rwName',
            'currentRt',
            'summary',
            'rtDemografi',
            'detail'
        ));
    }

    public function getRtDetail(string $rt)
    {
        $user = auth()->user();
        $roleName = $user->role->name ?? '';
        $activeRts = $this->statistikService->getActiveRts();

        if (!in_array($roleName, ['superadmin', 'bendahara'])) {
            $userRt = $user->wargaDetail?->kartuKeluarga?->rt ?? $user->rt ?? $user->wargaDetail?->rt ?? null;
            $rt = $userRt ?? $activeRts[0];
        }

        $rt = strtoupper(trim($rt));
        if (preg_match('/^RT(\d+)$/', $rt, $m)) {
            $rt = 'RT ' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
        }

        if (!in_array($rt, $activeRts)) {
            return response()->json(['error' => 'RT tidak ditemukan'], 404);
        }

        return response()->json($this->statistikService->buildRtDetail($rt));
    }
}

