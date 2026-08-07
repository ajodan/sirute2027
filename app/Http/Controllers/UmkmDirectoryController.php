<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Umkm;

class UmkmDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->check() ? (auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null) : null;
        $rtFilter = $request->input('rt_filter', $userRt);

        $query = Umkm::with(['user.wargaDetail'])->whereIn('status', ['aktif', 'disetujui']);

        // Scope to logged in user's RT if set, or filter by user selected RT
        if ($rtFilter) {
            $query->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_usaha', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $umkms = $query->latest()->paginate(12);

        return view('umkm.directory', compact('umkms', 'rtFilter', 'userRt'));
    }
}
