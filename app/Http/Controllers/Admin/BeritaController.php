<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    protected array $kategoris = [
        'Umum',
        'Kegiatan',
        'Lingkungan',
        'Keamanan',
        'Sosial',
        'Kesehatan',
        'Ekonomi',
    ];

    protected array $rtOptions = [
        'Semua RT',
        'RT 01',
        'RT 02',
        'RT 03',
        'RT 04',
    ];

    public function index(Request $request)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? null;

        $query = Berita::with('user')->latest('tanggal_publish')->latest('id');

        if ($user->role_id == 3 && $userRt) {
            $query->where(function ($q) use ($userRt) {
                $q->whereNull('rt_target')
                    ->orWhere('rt_target', 'Semua RT')
                    ->orWhere('rt_target', $userRt);
            });
        } elseif ($request->filled('rt_target')) {
            $query->where('rt_target', $request->rt_target);
        }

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $beritas = $query->paginate(10)->withQueryString();
        $kategoris = $this->kategoris;
        $rtOptions = $this->rtOptions;

        return view('admin.berita.index', compact('beritas', 'kategoris', 'rtOptions', 'userRt'));
    }

    public function create()
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'Semua RT';
        $kategoris = $this->kategoris;
        $rtOptions = $this->rtOptions;

        return view('admin.berita.create', compact('kategoris', 'rtOptions', 'userRt'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'Semua RT';

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'ringkasan' => 'nullable|string|max:500',
            'konten' => 'required|string',
            'tanggal_publish' => 'required|date',
            'status' => 'required|in:draft,published',
            'rt_target' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $slug = $this->generateUniqueSlug($validated['judul']);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('berita', 'public');
        }

        $ringkasan = $validated['ringkasan'] ?: Str::limit(strip_tags($validated['konten']), 160);

        Berita::create([
            'user_id' => $user->id,
            'judul' => $validated['judul'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'ringkasan' => $ringkasan,
            'konten' => $validated['konten'],
            'gambar' => $gambarPath,
            'rt_target' => $user->role_id == 3 ? $userRt : ($validated['rt_target'] ?? 'Semua RT'),
            'status' => $validated['status'],
            'tanggal_publish' => $validated['tanggal_publish'],
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(Berita $beritum)
    {
        return redirect()->route('admin.berita.edit', $beritum);
    }

    public function edit(Berita $beritum)
    {
        $berita = $beritum;
        $user = auth()->user();
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? 'Semua RT';
        $kategoris = $this->kategoris;
        $rtOptions = $this->rtOptions;

        return view('admin.berita.edit', compact('berita', 'kategoris', 'rtOptions', 'userRt'));
    }

    public function update(Request $request, Berita $beritum)
    {
        $berita = $beritum;
        $user = auth()->user();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'ringkasan' => 'nullable|string|max:500',
            'konten' => 'required|string',
            'tanggal_publish' => 'required|date',
            'status' => 'required|in:draft,published',
            'rt_target' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $slug = $berita->judul !== $validated['judul']
            ? $this->generateUniqueSlug($validated['judul'], $berita->id)
            : $berita->slug;

        $gambarPath = $berita->gambar;
        if ($request->hasFile('gambar')) {
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $gambarPath = $request->file('gambar')->store('berita', 'public');
        }

        $ringkasan = $validated['ringkasan'] ?: Str::limit(strip_tags($validated['konten']), 160);

        $berita->update([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'ringkasan' => $ringkasan,
            'konten' => $validated['konten'],
            'gambar' => $gambarPath,
            'rt_target' => $user->role_id == 3 ? ($berita->rt_target ?? 'Semua RT') : ($validated['rt_target'] ?? $berita->rt_target),
            'status' => $validated['status'],
            'tanggal_publish' => $validated['tanggal_publish'],
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $beritum)
    {
        $berita = $beritum;

        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    protected function generateUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($judul) ?: 'berita';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Berita::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
