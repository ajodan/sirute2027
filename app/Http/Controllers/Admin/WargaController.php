<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Barryvdh\DomPDF\Facade\Pdf;

class WargaController extends Controller
{
    public function exportPdf(Request $request)
    {
        $warga = \App\Models\User::whereHas('role', function($q) {
            $q->where('name', 'warga');
        })->with(['wargaDetail', 'tagihans'])->get();

        // Demographic stats
        $totalWarga = $warga->count();
        $aktif = $warga->filter(fn($w) => ($w->wargaDetail->status_warga ?? 'aktif') === 'aktif')->count();
        $pindah = $warga->filter(fn($w) => ($w->wargaDetail->status_warga ?? '') === 'pindah')->count();
        $menunggak = $warga->filter(fn($w) => $w->payment_status === 'menunggak')->count();

        $pdf = Pdf::loadView('admin.warga.pdf', compact('warga', 'totalWarga', 'aktif', 'pindah', 'menunggak'));
        return $pdf->download('Laporan_Data_Warga_RT.pdf');
    }
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusWarga = $request->input('status_warga');
        $statusIuran = $request->input('status_iuran');

        $query = \App\Models\User::whereHas('role', function($q) {
            $q->where('name', 'warga');
        })->with(['wargaDetail', 'tagihans'])->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($statusWarga) {
            $query->whereHas('wargaDetail', function($q) use ($statusWarga) {
                $q->where('status_warga', $statusWarga);
            });
        }

        if ($statusIuran) {
            if ($statusIuran === 'menunggak') {
                $query->whereHas('tagihans', function($q) {
                    $q->whereIn('status', ['menunggak', 'belum_dibayar']);
                });
            } else if ($statusIuran === 'lunas') {
                $query->whereHas('tagihans')->whereDoesntHave('tagihans', function($q) {
                    $q->whereIn('status', ['menunggak', 'belum_dibayar']);
                });
            } else if ($statusIuran === 'belum_ada') {
                $query->whereDoesntHave('tagihans');
            }
        }

        $warga = $query->paginate(20);
        return view('admin.warga.index', compact('warga', 'search', 'statusWarga', 'statusIuran'));
    }

    public function create()
    {
        return view('admin.warga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.\App\Models\User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'no_kk' => ['required', 'string', 'max:30'],
            'blok_rumah' => ['nullable', 'string', 'max:30'],
            'status_warga' => ['required', 'in:aktif,pindah'],
        ]);

        $roleWarga = \App\Models\Role::where('name', 'warga')->first();

        $user = \App\Models\User::create([
            'fullname' => $request->fullname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $roleWarga->id,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_aktif' => 'aktif',
        ]);

        \App\Models\WargaDetail::create([
            'user_id' => $user->id,
            'no_kk' => $request->no_kk,
            'blok_rumah' => $request->blok_rumah,
            'status_warga' => $request->status_warga,
        ]);

        return redirect()->route('admin.warga.index')->with('success', 'Data Warga berhasil ditambahkan');
    }

    public function edit(\App\Models\User $warga)
    {
        $warga->load('wargaDetail');
        return view('admin.warga.edit', compact('warga'));
    }

    public function update(Request $request, \App\Models\User $warga)
    {
        $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.\App\Models\User::class.',email,'.$warga->id],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'no_kk' => ['required', 'string', 'max:30'],
            'blok_rumah' => ['nullable', 'string', 'max:30'],
            'status_warga' => ['required', 'in:aktif,pindah'],
        ]);

        $warga->update([
            'fullname' => $request->fullname,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        $warga->wargaDetail()->updateOrCreate(
            ['user_id' => $warga->id],
            [
                'no_kk' => $request->no_kk,
                'blok_rumah' => $request->blok_rumah,
                'status_warga' => $request->status_warga,
            ]
        );

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $warga->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.warga.index')->with('success', 'Data Warga berhasil diupdate');
    }

    public function destroy(\App\Models\User $warga)
    {
        $warga->delete();
        return redirect()->route('admin.warga.index')->with('success', 'Data Warga berhasil dihapus');
    }
    public function verifikasi(\App\Models\User $warga)
    {
        $warga->update(['status_aktif' => 'aktif']);
        return redirect()->route('admin.warga.index')->with('success', 'Akun Warga berhasil diverifikasi dan diaktifkan.');
    }
}
