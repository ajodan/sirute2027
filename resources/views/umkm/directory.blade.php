<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-[#4B465C]">Direktori UMKM Warga</h2>
                @if($rtFilter)
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $rtFilter }} / RW 13</span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-1">Daftar produk & jasa unggulan milik warga terdaftar di lingkungan RT/RW.</p>
        </div>

        <form action="{{ route('umkm-directory.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama usaha..." class="rounded-xl border-slate-200 text-xs px-3.5 py-2 text-[#4B465C] focus:border-[#7367F0] focus:ring-[#7367F0]/20">
            <select name="rt_filter" onchange="this.form.submit()" class="rounded-xl border-slate-200 text-xs font-semibold text-[#7367F0] px-3.5 py-2 focus:border-[#7367F0]">
                <option value="">Semua Wilayah RT</option>
                <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
            </select>
            <button type="submit" class="bg-[#7367F0] text-white px-4 py-2 rounded-xl text-xs font-semibold hover:bg-[#675DD8] transition-colors">Cari</button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($umkms as $umkm)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-vuexy-sm overflow-hidden flex flex-col justify-between hover:shadow-vuexy transition-all group">
                <div>
                    @if($umkm->foto)
                        <img src="{{ asset('storage/' . $umkm->foto) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-44 object-cover">
                    @else
                        <div class="w-full h-44 bg-gradient-to-tr from-[#7367F0]/10 via-slate-50 to-[#00CFDD]/10 flex flex-col items-center justify-center text-slate-300">
                            <i class="fa-solid fa-shop text-4xl mb-2 text-[#7367F0]/40"></i>
                            <span class="text-[10px] uppercase font-bold text-slate-400">{{ $umkm->nama_usaha }}</span>
                        </div>
                    @endif
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <h3 class="text-base font-bold text-[#4B465C] group-hover:text-[#7367F0] transition-colors">{{ $umkm->nama_usaha }}</h3>
                            <span class="badge-vuexy-primary text-[9px] shrink-0">
                                {{ $umkm->user->rt ?? $umkm->user->wargaDetail->rt ?? 'RT 01' }} / RW 13
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">{{ $umkm->deskripsi }}</p>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <div class="pt-3 border-t border-slate-100 flex flex-col gap-2.5">
                        <p class="text-xs text-slate-500 font-medium"><i class="fa-solid fa-user text-slate-400 mr-1"></i>Oleh: {{ $umkm->user->fullname ?? $umkm->user->name }}</p>
                        @if($umkm->no_wa)
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $umkm->no_wa)) }}" target="_blank" class="w-full inline-flex justify-center items-center gap-1.5 px-3.5 py-2 bg-[#28C76F] hover:bg-[#21b262] text-white text-xs font-bold rounded-xl transition-colors shadow-sm">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                <span>Hubungi via WA</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl p-12 text-center text-xs text-slate-400 border border-slate-200">
                <i class="fa-solid fa-store text-3xl mb-3 text-slate-300"></i>
                <p>Belum ada UMKM yang terdaftar di wilayah RT ini.</p>
            </div>
        @endforelse
    </div>
    
    <div class="mt-8">
        {{ $umkms->withQueryString()->links() }}
    </div>
</x-app-layout>
