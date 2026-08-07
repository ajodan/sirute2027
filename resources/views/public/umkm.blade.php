<x-public-layout>
    <div class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 text-center max-w-2xl mx-auto">
            <span class="text-[11px] font-bold text-[#00CFDD] uppercase tracking-wider">Ekonomi Lokal RW 13</span>
            <h1 class="text-3xl font-bold text-[#4B465C] mt-1">Katalog UMKM Warga</h1>
            <p class="text-xs text-slate-400 mt-2">Dukungan penuh bagi usaha kuliner, produk kreatif, dan jasa lokal warga terdaftar di RT 01, RT 02, RT 03, dan RT 04 (RW 13).</p>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-vuexy-sm mb-8">
            <form action="{{ route('public.umkm') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama usaha, kuliner, atau jasa warga..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs text-[#4B465C] focus:outline-none focus:border-[#00CFDD]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                </div>
                <select name="rt_filter" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-[#7367F0] focus:outline-none focus:border-[#7367F0]">
                    <option value="">Wilayah RT (Semua RT)</option>
                    <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                    <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                    <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                    <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
                </select>
                <button type="submit" class="bg-[#00CFDD] hover:bg-[#00b9c6] text-white px-5 py-2.5 rounded-xl text-xs font-semibold shadow-sm transition-all flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-search"></i>
                    <span>Cari</span>
                </button>
            </form>
        </div>

        <!-- UMKM Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($umkmList as $umkm)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-vuexy-sm overflow-hidden hover:shadow-vuexy transition-all flex flex-col justify-between group">
                    <div>
                        <div class="h-44 bg-gradient-to-tr from-[#7367F0]/20 via-slate-100 to-[#00CFDD]/20 flex items-center justify-center relative">
                            @if($umkm->foto)
                                <img src="{{ asset('storage/' . $umkm->foto) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center p-4">
                                    <i class="fa-solid fa-shop text-5xl text-[#7367F0]/30 mb-2"></i>
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $umkm->nama_usaha }}</span>
                                </div>
                            @endif
                            <span class="absolute top-3 right-3 badge-vuexy-primary text-[10px]">
                                {{ $umkm->user->rt ?? $umkm->user->wargaDetail->rt ?? 'RT 01' }} / RW 13
                            </span>
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-[#4B465C] text-base group-hover:text-[#7367F0] transition-colors mb-2">{{ $umkm->nama_usaha }}</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">{!! nl2br(e($umkm->deskripsi)) !!}</p>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium"><i class="fa-solid fa-user-circle text-slate-400 mr-1.5"></i>{{ $umkm->user->fullname ?? $umkm->pemilik ?? 'Warga RT' }}</span>
                            @php $waNum = $umkm->no_wa ?? $umkm->kontak; @endphp
                            @if($waNum)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNum) }}" target="_blank" class="bg-[#28C76F] hover:bg-[#21b262] text-white px-3.5 py-1.5 rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-sm transition-colors">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                    <span>Pesan via WA</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-12 text-center text-xs text-slate-400 border border-slate-200">
                    <i class="fa-solid fa-store text-3xl mb-3 text-slate-300"></i>
                    <p>Tidak ada UMKM warga yang ditemukan untuk kriteria filter ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $umkmList->withQueryString()->links() }}
        </div>
    </div>
</x-public-layout>
