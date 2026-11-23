<x-public-layout>
    <div class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 text-center max-w-2xl mx-auto">
            <span class="text-[11px] font-bold text-[#7367F0] uppercase tracking-wider">Informasi Lingkungan {{ $rwName ?? 'RW 13' }}</span>
            <h1 class="text-3xl font-bold text-[#4B465C] mt-1">Pengumuman Publik</h1>
            <p class="text-xs text-slate-400 mt-2">Seluruh informasi resmi dan edaran pengurus untuk tingkat RW maupun khusus RT.</p>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-vuexy-sm mb-8">
            <form action="{{ route('public.pengumuman') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-5 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau isi pengumuman..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs text-[#4B465C] focus:outline-none focus:border-[#7367F0]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                </div>
                <div class="sm:col-span-3">
                    <select name="rt" onchange="this.form.submit()" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs text-[#7367F0] font-semibold focus:outline-none focus:border-[#7367F0]">
                        <option value="">Wilayah: Semua RT ({{ $rwName ?? 'RW 13' }})</option>
                        @foreach ($activeRts ?? ['RT 01', 'RT 02', 'RT 03', 'RT 04'] as $rtOption)
                            <option value="{{ $rtOption }}" {{ (request('rt') ?? ($selectedRt ?? '')) == $rtOption ? 'selected' : '' }}>
                                {{ $rtOption }} / {{ $rwName ?? 'RW 13' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <select name="prioritas" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs text-[#4B465C] focus:outline-none focus:border-[#7367F0]">
                        <option value="">Semua Prioritas</option>
                        <option value="tinggi" {{ request('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                        <option value="sedang" {{ request('prioritas') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="rendah" {{ request('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                    </select>
                </div>
                <div class="sm:col-span-1">
                    <button type="submit" class="w-full bg-[#7367F0] hover:bg-[#675DD8] text-white py-2.5 rounded-xl text-xs font-semibold shadow-sm transition-all flex items-center justify-center" title="Terapkan Filter">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Announcement Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($pengumumanList as $item)
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full
                                {{ $item->prioritas == 'tinggi' ? 'bg-[#EA5455]/10 text-[#EA5455]' : ($item->prioritas == 'sedang' ? 'bg-[#FF9F43]/10 text-[#FF9F43]' : 'bg-[#7367F0]/10 text-[#7367F0]') }}">
                                Prioritas {{ $item->prioritas }}
                            </span>
                            <span class="text-[11px] text-slate-400"><i class="fa-regular fa-calendar-days mr-1"></i>{{ date('d M Y', strtotime($item->tanggal_publish)) }}</span>
                        </div>
                        <h3 class="font-bold text-[#4B465C] text-base mb-2 leading-snug">{{ $item->judul }}</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">{!! nl2br(e($item->konten)) !!}</p>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="px-2 py-0.5 rounded-md font-semibold {{ empty($item->rt_target) || $item->rt_target === 'Semua RT' ? 'bg-[#7367F0]/10 text-[#7367F0]' : 'bg-[#FF9F43]/10 text-[#FF9F43]' }}">
                            <i class="fa-solid fa-location-dot mr-1"></i>{{ empty($item->rt_target) || $item->rt_target === 'Semua RT' ? 'Seluruh ' . ($rwName ?? 'RW 13') : $item->rt_target }}
                        </span>
                        <span class="text-slate-400">Pengurus RT/RW</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-12 text-center text-xs text-slate-400 border border-slate-200">
                    <i class="fa-solid fa-bullhorn text-3xl mb-3 text-slate-300"></i>
                    <p>Tidak ada pengumuman yang sesuai dengan filter wilayah atau kata kunci pencarian Anda.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $pengumumanList->withQueryString()->links() }}
        </div>
    </div>
</x-public-layout>
