<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use App\Models\User;
use App\Services\StatistikRwService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PengurusController extends Controller
{
    protected array $roleKeys = [
        'ketua' => 'Ketua',
        'sekretaris' => 'Sekretaris',
        'bendahara' => 'Bendahara',
        'keamanan' => 'Sie Keamanan & Ronda',
        'sosial' => 'Sie Sosial & Posyandu',
        'lainnya' => 'Lainnya',
    ];

    public function index(Request $request, StatistikRwService $statistikService)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? null;
        $rwName = $statistikService->getRwName();
        $activeRts = $statistikService->getActiveRts();

        $query = Pengurus::with('user')->orderBy('tingkat', 'desc')->orderBy('wilayah')->orderBy('urutan')->orderBy('id');

        if ($user->role_id == 3 && $userRt) {
            $query->where('tingkat', 'RT')->where('wilayah', $userRt);
        } else {
            if ($request->filled('tingkat')) {
                $query->where('tingkat', $request->tingkat);
            }
            if ($request->filled('wilayah')) {
                $query->where('wilayah', $request->wilayah);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('wilayah', 'like', "%{$search}%");
            });
        }

        $penguruses = $query->paginate(12)->withQueryString();

        return view('admin.pengurus.index', compact('penguruses', 'rwName', 'activeRts', 'userRt'));
    }

    public function create(StatistikRwService $statistikService)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'RT 01';
        $rwName = $statistikService->getRwName();
        $activeRts = $statistikService->getActiveRts();
        $roleKeys = $this->roleKeys;
        $wargas = $this->getWargaOptions($user, $userRt);

        return view('admin.pengurus.create', compact('rwName', 'activeRts', 'roleKeys', 'userRt', 'wargas'));
    }

    public function store(Request $request, StatistikRwService $statistikService)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'RT 01';
        $rwName = $statistikService->getRwName();

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tingkat' => 'required|in:RW,RT',
            'wilayah' => 'required|string|max:50',
            'role_key' => 'required|string|max:50',
            'jabatan' => 'required|string|max:120',
            'nama' => 'nullable|string|max:150',
            'kontak' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $warga = User::findOrFail($validated['user_id']);
        $namaPengurus = !empty($validated['nama']) ? $validated['nama'] : ($warga->fullname ?? $warga->username);
        $kontakPengurus = !empty($validated['kontak']) ? $validated['kontak'] : $warga->no_hp;

        if ($user->role_id == 3) {
            $validated['tingkat'] = 'RT';
            $validated['wilayah'] = $userRt;
        } elseif ($validated['tingkat'] === 'RW') {
            $validated['wilayah'] = $rwName;
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengurus', 'public');
        }

        $payload = [
            'tingkat' => $validated['tingkat'],
            'wilayah' => $validated['wilayah'],
            'role_key' => $validated['role_key'],
            'jabatan' => $validated['jabatan'],
            'nama' => $namaPengurus,
            'kontak' => $kontakPengurus,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $fotoPath,
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ];

        if (Schema::hasColumn('penguruses', 'user_id')) {
            $payload['user_id'] = $warga->id;
        }

        Pengurus::create($payload);

        return redirect()->route('admin.pengurus.index')->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    public function show(Pengurus $pengurus)
    {
        return redirect()->route('admin.pengurus.edit', $pengurus);
    }

    public function edit(Pengurus $pengurus, StatistikRwService $statistikService)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'RT 01';

        if ($user->role_id == 3 && ($pengurus->tingkat !== 'RT' || $pengurus->wilayah !== $userRt)) {
            abort(403, 'Anda hanya dapat mengelola pengurus di wilayah RT Anda.');
        }

        $rwName = $statistikService->getRwName();
        $activeRts = $statistikService->getActiveRts();
        $roleKeys = $this->roleKeys;
        $wargas = $this->getWargaOptions($user, $userRt);

        return view('admin.pengurus.edit', compact('pengurus', 'rwName', 'activeRts', 'roleKeys', 'userRt', 'wargas'));
    }

    public function update(Request $request, Pengurus $pengurus, StatistikRwService $statistikService)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'RT 01';
        $rwName = $statistikService->getRwName();

        if ($user->role_id == 3 && ($pengurus->tingkat !== 'RT' || $pengurus->wilayah !== $userRt)) {
            abort(403, 'Anda hanya dapat mengelola pengurus di wilayah RT Anda.');
        }

        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'tingkat' => 'required|in:RW,RT',
            'wilayah' => 'required|string|max:50',
            'role_key' => 'required|string|max:50',
            'jabatan' => 'required|string|max:120',
            'nama' => 'nullable|string|max:150',
            'kontak' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $warga = !empty($validated['user_id']) ? User::find($validated['user_id']) : null;
        $namaPengurus = !empty($validated['nama'])
            ? $validated['nama']
            : ($warga?->fullname ?? $pengurus->nama);
        $kontakPengurus = !empty($validated['kontak'])
            ? $validated['kontak']
            : ($warga?->no_hp ?? $pengurus->kontak);

        if ($user->role_id == 3) {
            $validated['tingkat'] = 'RT';
            $validated['wilayah'] = $userRt;
        } elseif ($validated['tingkat'] === 'RW') {
            $validated['wilayah'] = $rwName;
        }

        $fotoPath = $pengurus->foto;
        if ($request->hasFile('foto')) {
            if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
                Storage::disk('public')->delete($pengurus->foto);
            }
            $fotoPath = $request->file('foto')->store('pengurus', 'public');
        }

        $payload = [
            'tingkat' => $validated['tingkat'],
            'wilayah' => $validated['wilayah'],
            'role_key' => $validated['role_key'],
            'jabatan' => $validated['jabatan'],
            'nama' => $namaPengurus,
            'kontak' => $kontakPengurus,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $fotoPath,
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if (Schema::hasColumn('penguruses', 'user_id')) {
            $payload['user_id'] = $warga?->id ?? $pengurus->user_id;
        }

        $pengurus->update($payload);

        return redirect()->route('admin.pengurus.index')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(Pengurus $pengurus)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'RT 01';

        if ($user->role_id == 3 && ($pengurus->tingkat !== 'RT' || $pengurus->wilayah !== $userRt)) {
            abort(403, 'Anda hanya dapat menghapus pengurus di wilayah RT Anda.');
        }

        if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
            Storage::disk('public')->delete($pengurus->foto);
        }

        $pengurus->delete();

        return redirect()->route('admin.pengurus.index')->with('success', 'Data pengurus berhasil dihapus.');
    }

    /**
     * Ambil daftar warga terelasi untuk dropdown pemilihan pengurus.
     */
    protected function getWargaOptions($user, ?string $userRt): array
    {
        $query = User::with('wargaDetail')
            ->where(function ($q) {
                $q->where('role_id', 4)->orWhereHas('wargaDetail');
            })
            ->orderBy('fullname');

        if ($user->role_id == 3 && $userRt) {
            $query->where(function ($q) use ($userRt) {
                $q->where('rt', $userRt)
                    ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
        }

        return $query->get()->map(function ($w) {
            return [
                'id' => $w->id,
                'fullname' => $w->fullname ?: $w->username,
                'rt' => $w->rt ?? $w->wargaDetail?->rt ?? '-',
                'nik' => $w->wargaDetail?->nik ?? '-',
                'no_hp' => $w->no_hp ?? '',
            ];
        })->values()->all();
    }
}
