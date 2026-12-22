<x-public-layout>
    <div class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 text-center max-w-2xl mx-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#7367F0]/10 text-[#7367F0] text-[11px] font-bold uppercase tracking-wider">
                <i class="fa-regular fa-newspaper"></i>
                Kabar & Liputan {{ $rwName ?? 'RW 13' }}
            </span>
            <h1 class="text-3xl font-bold text-[#4B465C] mt-2">Berita & Informasi Warga</h1>
            <p class="text-xs text-slate-400 mt-2">
                Liputan kegiatan warga, informasi lingkungan, serta kabar terbaru dari tingkat RW dan masing-masing RT.
            </p>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-vuexy-sm mb-8">
            <form action="{{ route('public.berita') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-5 relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul atau topik berita..."
                           class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs text-[#4B465C] focus:outline-none focus:border-[#7367F0]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                </div>
                <div class="sm:col-span-3">
                    <select name="rt" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs text-[#7367F0] font-semibold focus:outline-none focus:border-[#7367F0]">
                        <option value="">Wilayah: Semua RT ({{ $rwName ?? 'RW 13' }})</option>
                        @foreach ($activeRts ?? ['RT 01', 'RT 02', 'RT 03', 'RT 04'] as $rtOption)
                            <option value="{{ $rtOption }}" {{ (request('rt') ?? ($selectedRt ?? '')) == $rtOption ? 'selected' : '' }}>
                                {{ $rtOption }} / {{ $rwName ?? 'RW 13' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <select name="kategori" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs text-[#4B465C] focus:outline-none focus:border-[#7367F0]">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-1">
                    <button type="submit"
                            class="w-full bg-[#7367F0] hover:bg-[#675DD8] text-white py-2.5 rounded-xl text-xs font-semibold shadow-sm transition-all flex items-center justify-center"
                            title="Terapkan Filter">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($beritaList as $item)
                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all overflow-hidden flex flex-col justify-between group">
                    <div>
                        <a href="{{ route('public.berita.show', $item->slug) }}" class="block relative h-48 bg-slate-100 overflow-hidden">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[#7367F0]/15 via-[#9E95F5]/10 to-[#00CFDD]/15 flex items-center justify-center text-[#7367F0]">
                                    <i class="fa-regular fa-newspaper text-4xl opacity-60"></i>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 backdrop-blur-sm text-[10px] font-bold text-[#7367F0] shadow-sm">
                                {{ $item->kategori }}
                            </span>
                        </a>

                        <div class="p-5">
                            <div class="flex items-center justify-between text-[11px] text-slate-400 mb-2">
                                <span>
                                    <i class="fa-regular fa-calendar-days mr-1 text-[#7367F0]"></i>
                                    {{ $item->tanggal_publish ? $item->tanggal_publish->translatedFormat('d M Y') : $item->created_at->translatedFormat('d M Y') }}
                                </span>
                                <span>
                                    <i class="fa-regular fa-eye mr-1"></i>{{ number_format($item->views) }}
                                </span>
                            </div>

                            <a href="{{ route('public.berita.show', $item->slug) }}">
                                <h3 class="font-bold text-[#4B465C] text-base leading-snug mb-2 group-hover:text-[#7367F0] transition-colors line-clamp-2">
                                    {{ $item->judul }}
                                </h3>
                            </a>
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
                                {{ $item->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($item->konten), 140) }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="px-2 py-0.5 rounded-md font-semibold {{ empty($item->rt_target) || $item->rt_target === 'Semua RT' ? 'bg-[#7367F0]/10 text-[#7367F0]' : 'bg-[#FF9F43]/10 text-[#FF9F43]' }}">
                            <i class="fa-solid fa-location-dot mr-1"></i>{{ empty($item->rt_target) || $item->rt_target === 'Semua RT' ? 'Seluruh ' . ($rwName ?? 'RW 13') : $item->rt_target }}
                        </span>
                        <a href="{{ route('public.berita.show', $item->slug) }}"
                           class="font-bold text-[#7367F0] hover:underline flex items-center gap-1">
                            <span>Baca Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-12 text-center text-xs text-slate-400 border border-slate-200">
                    <i class="fa-regular fa-newspaper text-3xl mb-3 text-slate-300 block"></i>
                    <p>Belum ada berita yang sesuai dengan filter atau kata kunci pencarian Anda.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $beritaList->withQueryString()->links() }}
        </div>
    </div>
</x-public-layout>
