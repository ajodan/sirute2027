<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
            <div>
                <h2 class="font-bold text-xl text-[#4B465C] leading-tight">
                    {{ __('Kelola Berita & Kabar Warga') }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Publikasikan berita, liputan kegiatan, dan informasi lingkungan untuk halaman publik.
                </p>
            </div>
            <a href="{{ route('admin.berita.create') }}"
               class="inline-flex items-center gap-2 bg-[#7367F0] hover:bg-[#675DD8] text-white font-semibold py-2.5 px-5 rounded-xl text-xs shadow-md shadow-[#7367F0]/25 transition-all shrink-0">
                <i class="fa-solid fa-plus"></i>
                <span>+ Tambah Berita</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Bar -->
        <div class="bg-white rounded-xl p-4 border border-slate-200/70 shadow-vuexy-sm">
            <form action="{{ route('admin.berita.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-4 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul atau isi berita..."
                           class="w-full pl-9 pr-4 py-2 rounded-lg border-slate-200 text-xs focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                </div>
                <div class="sm:col-span-3">
                    <select name="kategori" class="w-full rounded-lg border-slate-200 text-xs focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="status" class="w-full rounded-lg border-slate-200 text-xs focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                @if(auth()->user()->role_id == 1)
                    <div class="sm:col-span-2">
                        <select name="rt_target" class="w-full rounded-lg border-slate-200 text-xs focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                            <option value="">Semua Wilayah</option>
                            @foreach($rtOptions as $rtOpt)
                                <option value="{{ $rtOpt }}" {{ request('rt_target') === $rtOpt ? 'selected' : '' }}>{{ $rtOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="sm:col-span-1 flex gap-2">
                    <button type="submit"
                            class="w-full bg-[#7367F0] hover:bg-[#675DD8] text-white py-2 px-3 rounded-lg text-xs font-semibold transition-colors">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Berita -->
        <div class="bg-white rounded-xl border border-slate-200/70 shadow-vuexy-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-[#F8F7FA]">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Berita</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kategori & Wilayah</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tanggal Publish</th>
                            <th class="px-5 py-3.5 text-center text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-center text-[11px] font-bold text-slate-500 uppercase tracking-wider">Dibaca</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($beritas as $item)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3.5 max-w-md">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                                 class="w-16 h-12 rounded-lg object-cover border border-slate-200 shrink-0">
                                        @else
                                            <div class="w-16 h-12 rounded-lg bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center shrink-0">
                                                <i class="fa-regular fa-newspaper text-lg"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <h4 class="text-sm font-bold text-[#4B465C] truncate">{{ $item->judul }}</h4>
                                            <p class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">{{ $item->ringkasan }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#7367F0]/10 text-[#7367F0] inline-block">
                                        {{ $item->kategori }}
                                    </span>
                                    <span class="block text-[11px] text-slate-400 mt-1">
                                        <i class="fa-solid fa-location-dot mr-1"></i>{{ $item->rt_target ?? 'Semua RT' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-600">
                                    {{ $item->tanggal_publish ? $item->tanggal_publish->format('d M Y') : '-' }}
                                    <span class="block text-[10px] text-slate-400">
                                        Oleh: {{ $item->user->fullname ?? $item->user->username ?? 'Admin' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-center">
                                    @if($item->status === 'published')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#28C76F]/10 text-[#28C76F] uppercase">
                                            Published
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#FF9F43]/10 text-[#FF9F43] uppercase">
                                            Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-center text-xs font-semibold text-slate-600 tabular-nums">
                                    {{ number_format($item->views) }}x
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right text-xs font-semibold">
                                    @if($item->status === 'published')
                                        <a href="{{ route('public.berita.show', $item->slug) }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-[#00CFDD]/10 text-[#00CFDD] hover:bg-[#00CFDD] hover:text-white transition-colors mr-1"
                                           title="Lihat di Frontend">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.berita.edit', $item->id) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#7367F0]/10 text-[#7367F0] hover:bg-[#7367F0] hover:text-white transition-colors mr-1">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#EA5455]/10 text-[#EA5455] hover:bg-[#EA5455] hover:text-white transition-colors">
                                            <i class="fa-solid fa-trash-can"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-400">
                                    <i class="fa-regular fa-newspaper text-3xl text-slate-300 mb-2 block"></i>
                                    Belum ada berita yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($beritas->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $beritas->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
