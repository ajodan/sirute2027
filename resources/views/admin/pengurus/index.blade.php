<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
            <div>
                <h2 class="font-bold text-xl text-[#4B465C] leading-tight">
                    {{ __('Kelola Pengurus RW & RT') }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Atur susunan pengurus tingkat {{ $rwName }} dan masing-masing RT beserta foto profil untuk halaman depan.
                </p>
            </div>
            <a href="{{ route('admin.pengurus.create') }}"
               class="inline-flex items-center gap-2 bg-[#7367F0] hover:bg-[#675DD8] text-white font-semibold py-2.5 px-5 rounded-xl text-xs shadow-md shadow-[#7367F0]/25 transition-all shrink-0">
                <i class="fa-solid fa-user-plus"></i>
                <span>+ Tambah Pengurus</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Bar -->
        <div class="bg-white rounded-xl p-4 border border-slate-200/70 shadow-vuexy-sm">
            <form action="{{ route('admin.pengurus.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-5 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama pengurus atau jabatan..."
                           class="w-full pl-9 pr-4 py-2 rounded-lg border-slate-200 text-xs focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                </div>
                @if(auth()->user()->role_id == 1)
                    <div class="sm:col-span-3">
                        <select name="tingkat" class="w-full rounded-lg border-slate-200 text-xs focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                            <option value="">Semua Tingkat (RW & RT)</option>
                            <option value="RW" {{ request('tingkat') === 'RW' ? 'selected' : '' }}>Pengurus {{ $rwName }}</option>
                            <option value="RT" {{ request('tingkat') === 'RT' ? 'selected' : '' }}>Pengurus RT</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <select name="wilayah" class="w-full rounded-lg border-slate-200 text-xs focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                            <option value="">Semua Wilayah</option>
                            <option value="{{ $rwName }}" {{ request('wilayah') === $rwName ? 'selected' : '' }}>{{ $rwName }}</option>
                            @foreach($activeRts as $rt)
                                <option value="{{ $rt }}" {{ request('wilayah') === $rt ? 'selected' : '' }}>{{ $rt }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="sm:col-span-1">
                    <button type="submit"
                            class="w-full bg-[#7367F0] hover:bg-[#675DD8] text-white py-2 px-3 rounded-lg text-xs font-semibold transition-colors">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Pengurus -->
        <div class="bg-white rounded-xl border border-slate-200/70 shadow-vuexy-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-[#F8F7FA]">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pengurus</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tingkat & Wilayah</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Jabatan</th>
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kontak</th>
                            <th class="px-5 py-3.5 text-center text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($penguruses as $item)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        @if($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}"
                                                 class="w-11 h-11 rounded-xl object-cover border border-slate-200 shrink-0">
                                        @else
                                            <div class="w-11 h-11 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center font-bold text-sm shrink-0">
                                                <i class="fa-solid fa-user-tie"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-bold text-[#4B465C]">{{ $item->nama }}</div>
                                            <div class="text-[11px] text-slate-400">Urutan #{{ $item->urutan }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $item->tingkat === 'RW' ? 'bg-[#7367F0]/10 text-[#7367F0]' : 'bg-[#28C76F]/10 text-[#28C76F]' }}">
                                        {{ $item->tingkat }} &bull; {{ $item->wilayah }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-xs font-bold text-[#4B465C]">{{ $item->jabatan }}</div>
                                    @if($item->deskripsi)
                                        <div class="text-[11px] text-slate-400 line-clamp-1 max-w-xs">{{ $item->deskripsi }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-600">
                                    {{ $item->kontak ?: '-' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-center">
                                    @if($item->is_active)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#28C76F]/10 text-[#28C76F] uppercase">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 uppercase">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right text-xs font-semibold">
                                    <a href="{{ route('admin.pengurus.edit', $item->id) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#7367F0]/10 text-[#7367F0] hover:bg-[#7367F0] hover:text-white transition-colors mr-1">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.pengurus.destroy', $item->id) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Yakin ingin menghapus data pengurus ini?')">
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
                                    <i class="fa-solid fa-users-gear text-3xl text-slate-300 mb-2 block"></i>
                                    Belum ada data pengurus yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($penguruses->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $penguruses->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
