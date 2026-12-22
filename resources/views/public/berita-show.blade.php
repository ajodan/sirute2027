<x-public-layout>
    <div class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
            <a href="{{ route('public.home') }}" class="hover:text-[#7367F0] transition-colors">Beranda</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <a href="{{ route('public.berita') }}" class="hover:text-[#7367F0] transition-colors">Berita Warga</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <span class="text-[#4B465C] font-semibold line-clamp-1">{{ $berita->judul }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Konten Utama Artikel -->
            <article class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-vuexy-sm overflow-hidden">
                @if($berita->gambar)
                    <div class="w-full max-h-[420px] overflow-hidden bg-slate-100">
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}"
                             class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full bg-[#7367F0]/10 text-[#7367F0] text-[11px] font-bold">
                            {{ $berita->kategori }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ empty($berita->rt_target) || $berita->rt_target === 'Semua RT' ? 'bg-slate-100 text-slate-600' : 'bg-[#FF9F43]/10 text-[#FF9F43]' }}">
                            <i class="fa-solid fa-location-dot mr-1"></i>{{ empty($berita->rt_target) || $berita->rt_target === 'Semua RT' ? 'Seluruh ' . ($rwName ?? 'RW 13') : $berita->rt_target }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#4B465C] leading-tight mb-4">
                        {{ $berita->judul }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-4 pb-5 mb-6 border-b border-slate-100 text-xs text-slate-400">
                        <span class="flex items-center gap-1.5">
                            <i class="fa-regular fa-user text-[#7367F0]"></i>
                            <span>{{ $berita->user->fullname ?? $berita->user->username ?? 'Pengurus ' . ($rwName ?? 'RW 13') }}</span>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i class="fa-regular fa-calendar-days text-[#7367F0]"></i>
                            <span>{{ $berita->tanggal_publish ? $berita->tanggal_publish->translatedFormat('d F Y') : $berita->created_at->translatedFormat('d F Y') }}</span>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i class="fa-regular fa-eye text-[#7367F0]"></i>
                            <span>{{ number_format($berita->views) }} kali dibaca</span>
                        </span>
                    </div>

                    @if($berita->ringkasan)
                        <div class="mb-6 p-4 rounded-xl bg-[#F8F7FA] border-l-4 border-[#7367F0] text-xs sm:text-sm text-slate-600 italic leading-relaxed">
                            {{ $berita->ringkasan }}
                        </div>
                    @endif

                    <div class="prose max-w-none text-sm text-[#4B465C] leading-relaxed space-y-4">
                        {!! nl2br(e($berita->konten)) !!}
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('public.berita') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition-colors">
                            <i class="fa-solid fa-arrow-left"></i>
                            <span>Semua Berita</span>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Sidebar Berita Terkait -->
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                    <h3 class="text-sm font-bold text-[#4B465C] pb-3 border-b border-slate-100 mb-4 flex items-center gap-2">
                        <i class="fa-regular fa-newspaper text-[#7367F0]"></i>
                        <span>Berita Lainnya</span>
                    </h3>

                    <div class="space-y-4">
                        @forelse($beritaTerkait as $item)
                            <a href="{{ route('public.berita.show', $item->slug) }}" class="flex gap-3 group">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                         class="w-16 h-16 rounded-xl object-cover shrink-0 border border-slate-100">
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center shrink-0">
                                        <i class="fa-regular fa-newspaper text-lg"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold text-[#7367F0] uppercase">{{ $item->kategori }}</span>
                                    <h4 class="text-xs font-bold text-[#4B465C] group-hover:text-[#7367F0] transition-colors line-clamp-2 leading-snug">
                                        {{ $item->judul }}
                                    </h4>
                                    <span class="text-[10px] text-slate-400 mt-1 block">
                                        {{ $item->tanggal_publish ? $item->tanggal_publish->translatedFormat('d M Y') : $item->created_at->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-4">Belum ada berita lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-public-layout>
