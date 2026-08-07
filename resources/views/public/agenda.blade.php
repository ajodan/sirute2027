<x-public-layout>
    <div class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 text-center max-w-2xl mx-auto">
            <span class="text-[11px] font-bold text-[#FF9F43] uppercase tracking-wider">Kegiatan Kemasyarakatan</span>
            <h1 class="text-3xl font-bold text-[#4B465C] mt-1">Agenda & Kegiatan RT</h1>
            <p class="text-xs text-slate-400 mt-2">Jadwal gotong royong, posyandu, siskamling ronda, dan kegiatan kebersamaan warga.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Section 1: Agenda Kegiatan RT -->
            <div>
                <div class="flex items-center gap-2 mb-4 pb-2 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h2 class="text-lg font-bold text-[#4B465C]">Agenda Resmi RT</h2>
                </div>

                <div class="space-y-4">
                    @forelse($agendaList as $agenda)
                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all flex gap-4 items-start">
                            <div class="bg-[#7367F0]/10 text-[#7367F0] rounded-xl p-3 text-center min-w-[60px] shrink-0 border border-[#7367F0]/20">
                                <span class="block text-xl font-bold leading-none">{{ date('d', strtotime($agenda->tanggal_mulai)) }}</span>
                                <span class="text-[10px] uppercase font-bold mt-1 block">{{ date('M Y', strtotime($agenda->tanggal_mulai)) }}</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-[#4B465C] text-sm">{{ $agenda->judul }}</h3>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">{!! nl2br(e($agenda->deskripsi)) !!}</p>
                                @if($agenda->lokasi)
                                    <div class="flex items-center text-slate-400 text-xs mt-2 gap-1.5">
                                        <i class="fa-solid fa-location-dot text-[#7367F0]"></i>
                                        <span>{{ $agenda->lokasi }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl p-8 text-center text-xs text-slate-400 border border-slate-200">
                            Belum ada agenda resmi yang terdaftar.
                        </div>
                    @endforelse
                </div>

                <div class="mt-4">
                    {{ $agendaList->links() }}
                </div>
            </div>

            <!-- Section 2: Kegiatan & Program Warga -->
            <div>
                <div class="flex items-center gap-2 mb-4 pb-2 border-b border-slate-200">
                    <div class="w-8 h-8 rounded-lg bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-[#28C76F] fa-users"></i>
                    </div>
                    <h2 class="text-lg font-bold text-[#4B465C]">Program & Kegiatan Kebersamaan</h2>
                </div>

                <div class="space-y-4">
                    @forelse($kegiatanList as $kegiatan)
                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all flex gap-4 items-start">
                            <div class="bg-[#28C76F]/10 text-[#28C76F] rounded-xl p-3 text-center min-w-[60px] shrink-0 border border-[#28C76F]/20">
                                <span class="block text-xl font-bold leading-none">{{ date('d', strtotime($kegiatan->tanggal ?? now())) }}</span>
                                <span class="text-[10px] uppercase font-bold mt-1 block">{{ date('M Y', strtotime($kegiatan->tanggal ?? now())) }}</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-[#4B465C] text-sm">{{ $kegiatan->nama_kegiatan ?? $kegiatan->nama }}</h3>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">{!! nl2br(e($kegiatan->deskripsi)) !!}</p>
                                <div class="flex items-center gap-3 text-slate-400 text-xs mt-2">
                                    @if(isset($kegiatan->lokasi))
                                        <span><i class="fa-solid fa-location-dot text-[#28C76F] mr-1"></i>{{ $kegiatan->lokasi }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl p-8 text-center text-xs text-slate-400 border border-slate-200">
                            Belum ada program kegiatan lain yang terdaftar.
                        </div>
                    @endforelse
                </div>

                <div class="mt-4">
                    {{ $kegiatanList->links() }}
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
