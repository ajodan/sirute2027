<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umkm;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $userRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null;
        $rtFilter = $request->input('rt_filter');

        $query = Umkm::with(['user.wargaDetail'])->latest();

        // Scope to logged in Admin RT or Warga's RT automatically
        if (in_array(auth()->user()->role_id, [3, 4]) && $userRt) {
            $query->whereHas('user', function($q) use ($userRt) {
                $q->where('rt', $userRt)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $query->whereHas('user', function($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)
                  ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        $umkms = $query->get();
        return view('admin.umkm.index', compact('umkms', 'rtFilter', 'userRt'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $request->validate([
            'status' => 'required|in:pending,aktif,nonaktif,disetujui'
        ]);

        $umkm->update(['status' => $request->status]);

        return back()->with('success', 'Status UMKM berhasil diperbarui.');
    }
}
