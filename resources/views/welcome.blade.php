<x-public-layout>

    <!-- HERO SECTION -->
    <section class="py-12 lg:py-20 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="bg-gradient-to-br from-[#7367F0]/10 via-white to-[#28C76F]/5 rounded-3xl border border-slate-200/80 p-8 sm:p-14 shadow-vuexy relative overflow-hidden">
            <!-- Background Decorative Accents -->
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#7367F0]/15 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-[#28C76F]/15 blur-3xl pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#7367F0]/10 text-[#7367F0] text-xs font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-bullhorn text-xs"></i>
                        Portal Resmi Rukun Tetangga (RT)
                    </span>
                    
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4B465C] leading-tight tracking-tight">
                        Transparansi & Layanan Warga <span class="text-[#7367F0]">Masa Kini</span>
                    </h1>
                    
                    <p class="text-sm sm:text-base text-slate-500 max-w-2xl leading-relaxed">
                        Selamat datang di portal informasi publik **ManageRT**. Kami menghadirkan keterbukaan informasi pengumuman, transparansi kas RT, jadwal kegiatan sosial, serta direktori UMKM warga demi lingkungan yang guyub, harmonis, dan modern.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                        <a href="{{ route('public.pengumuman') }}" class="bg-[#7367F0] hover:bg-[#675DD8] text-white font-semibold py-3 px-6 rounded-xl shadow-md shadow-[#7367F0]/30 transition-all text-xs flex items-center gap-2">
                            <i class="fa-solid fa-[#7367F0] fa-newspaper"></i>
                            <span>Pengumuman Publik</span>
                        </a>
                        <a href="{{ route('public.transparansi') }}" class="bg-white hover:bg-slate-50 text-[#4B465C] font-semibold py-3 px-6 rounded-xl border border-slate-200 shadow-vuexy-sm transition-all text-xs flex items-center gap-2">
                            <i class="fa-solid fa-chart-line text-[#28C76F]"></i>
                            <span>Transparansi Kas RT</span>
                        </a>
                    </div>
                </div>

                <!-- Live Quick Stats Card -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="text-xs font-bold text-[#4B465C] uppercase tracking-wider">Statistik Lingkungan RT</h3>
                            <span class="w-2 h-2 rounded-full bg-[#28C76F] animate-pulse"></span>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Stat 1 -->
                            <div class="bg-[#F8F7FA] rounded-xl p-4 border border-slate-100">
                                <div class="w-9 h-9 rounded-lg bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-sm mb-2">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <span class="text-[11px] text-slate-400 font-semibold uppercase">Total Warga</span>
                                <h4 class="text-xl font-bold text-[#4B465C] mt-0.5">{{ number_format($totalWarga, 0, ',', '.') }}</h4>
                            </div>

                            <!-- Stat 2 -->
                            <div class="bg-[#F8F7FA] rounded-xl p-4 border border-slate-100">
                                <div class="w-9 h-9 rounded-lg bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-sm mb-2">
                                    <i class="fa-solid fa-wallet"></i>
                                </div>
                                <span class="text-[11px] text-slate-400 font-semibold uppercase">Saldo Kas RT</span>
                                <h4 class="text-lg font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($saldoKas, 0, ',', '.') }}</h4>
                            </div>

                            <!-- Stat 3 -->
                            <div class="bg-[#F8F7FA] rounded-xl p-4 border border-slate-100">
                                <div class="w-9 h-9 rounded-lg bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-sm mb-2">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </div>
                                <span class="text-[11px] text-slate-400 font-semibold uppercase">Pengumuman</span>
                                <h4 class="text-xl font-bold text-[#4B465C] mt-0.5">{{ count($pengumumanList) }}</h4>
                            </div>

                            <!-- Stat 4 -->
                            <div class="bg-[#F8F7FA] rounded-xl p-4 border border-slate-100">
                                <div class="w-9 h-9 rounded-lg bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-sm mb-2">
                                    <i class="fa-solid fa-store"></i>
                                </div>
                                <span class="text-[11px] text-slate-400 font-semibold uppercase">UMKM Warga</span>
                                <h4 class="text-xl font-bold text-[#4B465C] mt-0.5">{{ count($umkmList) }}</h4>
                            </div>
                        </div>

                        <div class="pt-2 text-center border-t border-slate-100">
                            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8] flex items-center justify-center gap-1">
                                <span>Masuk ke Portal Warga / Pengurus</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MENU QUICK ACCESS SECTION -->
    <section class="py-6 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-[#4B465C]">Menu & Fitur Publik Utama</h2>
            <p class="text-xs text-slate-400 mt-1">Akses cepat seluruh informasi publik dan layanan lingkungan RT</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Menu 1 -->
            <a href="{{ route('public.pengumuman') }}" class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-xl mb-4 group-hover:bg-[#7367F0] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#7367F0] transition-colors">Pengumuman Publik</h3>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">Informasi edaran resmi, jadwal kegiatan, serta imbauan penting pengurus RT.</p>
            </a>

            <!-- Menu 2 -->
            <a href="{{ route('public.agenda') }}" class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-xl mb-4 group-hover:bg-[#FF9F43] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#FF9F43] transition-colors">Agenda & Kegiatan</h3>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">Jadwal gotong royong, posyandu balita & lansia, serta siskamling ronda malam.</p>
            </a>

            <!-- Menu 3 -->
            <a href="{{ route('public.transparansi') }}" class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-xl mb-4 group-hover:bg-[#28C76F] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#28C76F] transition-colors">Transparansi Kas RT</h3>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">Laporan penerimaan iuran, alokasi pengeluaran, dan grafik arus kas publik.</p>
            </a>

            <!-- Menu 4 -->
            <a href="{{ route('public.umkm') }}" class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-xl mb-4 group-hover:bg-[#00CFDD] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-shop"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#00CFDD] transition-colors">Katalog UMKM Warga</h3>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">Dukungan produk lokal, kuliner, dan jasa kreatif karya warga di lingkungan RT.</p>
            </a>
        </div>
    </section>

    <!-- PROFIL RT SECTION -->
    <section id="profil" class="py-12 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-8 shadow-vuexy">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-[11px] font-bold text-[#7367F0] uppercase tracking-wider">Mengenal Lingkungan</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#4B465C] mt-1">Profil & Struktur Pengurus RT</h2>
                <p class="text-xs text-slate-400 mt-2">Komitmen bersama dalam melayani warga dengan ikhlas, terbuka, dan penuh tanggung jawab.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card Pengurus 1 -->
                <div class="bg-[#F8F7FA] rounded-xl p-5 border border-slate-200/60 text-center flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-2xl font-bold mb-3 border-2 border-[#7367F0]/20">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <h4 class="text-sm font-bold text-[#4B465C]">Bpk. H. Riky Ridwan</h4>
                    <span class="badge-vuexy-primary text-[10px] mt-1">Ketua RT 05</span>
                    <p class="text-xs text-slate-400 mt-3 leading-relaxed">Bertanggung jawab atas tata kelola lingkungan, koordinasi pengurus, serta hubungan kemasyarakatan.</p>
                </div>

                <!-- Card Pengurus 2 -->
                <div class="bg-[#F8F7FA] rounded-xl p-5 border border-slate-200/60 text-center flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-2xl font-bold mb-3 border-2 border-[#28C76F]/20">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <h4 class="text-sm font-bold text-[#4B465C]">Ibu Syafiqa Ahmad</h4>
                    <span class="badge-vuexy-success text-[10px] mt-1">Bendahara RT</span>
                    <p class="text-xs text-slate-400 mt-3 leading-relaxed">Mengelola pencatatan iuran warga, alokasi belanja operasional, dan laporan keuangan rutin.</p>
                </div>

                <!-- Card Pengurus 3 -->
                <div class="bg-[#F8F7FA] rounded-xl p-5 border border-slate-200/60 text-center flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-2xl font-bold mb-3 border-2 border-[#FF9F43]/20">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h4 class="text-sm font-bold text-[#4B465C]">Bpk. Agus Santoso</h4>
                    <span class="badge-vuexy-warning text-[10px] mt-1">Sie Keamanan & Ronda</span>
                    <p class="text-xs text-slate-400 mt-3 leading-relaxed">Mengkoordinasikan jadwal siskamling warga, pos keamanan, dan ketertiban lingkungan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PENGUMUMAN PUBLIK SECTION -->
    <section class="py-10 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#4B465C]">Pengumuman Publik Terbaru</h2>
                <p class="text-xs text-slate-400 mt-1">Informasi resmi terkini yang wajib diketahui seluruh warga</p>
            </div>
            <a href="{{ route('public.pengumuman') }}" class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8] flex items-center gap-1">
                <span>Lihat Semua Pengumuman</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($pengumumanList as $item)
                <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm flex flex-col justify-between hover:shadow-vuexy transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full
                                {{ $item->prioritas == 'tinggi' ? 'bg-[#EA5455]/10 text-[#EA5455]' : ($item->prioritas == 'sedang' ? 'bg-[#FF9F43]/10 text-[#FF9F43]' : 'bg-[#7367F0]/10 text-[#7367F0]') }}">
                                Prioritas {{ $item->prioritas }}
                            </span>
                            <span class="text-[11px] text-slate-400"><i class="fa-regular fa-clock mr-1"></i>{{ date('d M Y', strtotime($item->tanggal_publish)) }}</span>
                        </div>
                        <h3 class="font-bold text-[#4B465C] text-sm leading-snug mb-2 line-clamp-2">{{ $item->judul }}</h3>
                        <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">{!! nl2br(e($item->konten)) !!}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl p-8 text-center text-xs text-slate-400 border border-slate-200">
                    Belum ada pengumuman publik yang diterbitkan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- AGENDA & TRANSPARANSI KAS SECTION -->
    <section class="py-10 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Agenda Mendatang -->
            <div class="lg:col-span-6 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-[#4B465C]">Agenda Kegiatan Mendatang</h3>
                        <p class="text-xs text-slate-400">Jadwal acara & kebersamaan warga</p>
                    </div>
                    <a href="{{ route('public.agenda') }}" class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8]">Semua →</a>
                </div>

                <div class="space-y-4">
                    @forelse($agendaList as $agenda)
                        <div class="flex gap-4 items-start border-b border-slate-100 pb-3.5 last:border-0 last:pb-0">
                            <div class="bg-[#7367F0]/10 text-[#7367F0] rounded-xl p-2.5 text-center min-w-[54px] shrink-0 border border-[#7367F0]/20">
                                <span class="block text-lg font-bold leading-none">{{ date('d', strtotime($agenda->tanggal_mulai)) }}</span>
                                <span class="text-[10px] uppercase font-bold mt-1 block">{{ date('M', strtotime($agenda->tanggal_mulai)) }}</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-[#4B465C] text-sm">{{ $agenda->judul }}</h4>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{!! nl2br(e($agenda->deskripsi)) !!}</p>
                                @if($agenda->lokasi)
                                    <div class="flex items-center text-slate-400 text-[11px] mt-1.5 gap-1">
                                        <i class="fa-solid fa-location-dot text-[#7367F0]"></i>
                                        <span>{{ $agenda->lokasi }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada agenda mendatang yang terdaftar.</p>
                    @endforelse
                </div>
            </div>

            <!-- Transparansi Ringkasan Kas -->
            <div class="lg:col-span-6 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-[#4B465C]">Grafik Arus Kas RT (6 Bulan)</h3>
                            <p class="text-xs text-slate-400">Penerimaan & pengeluaran publik</p>
                        </div>
                        <a href="{{ route('public.transparansi') }}" class="text-xs font-semibold text-[#28C76F] hover:underline">Laporan Detail →</a>
                    </div>

                    <div class="relative h-56 mb-4">
                        <canvas id="publicKasChart"></canvas>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-3 text-center">
                    <div class="bg-[#28C76F]/10 rounded-xl p-2.5">
                        <span class="text-[10px] text-[#28C76F] font-bold uppercase">Total Pemasukan</span>
                        <p class="text-sm font-bold text-[#4B465C]">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-[#EA5455]/10 rounded-xl p-2.5">
                        <span class="text-[10px] text-[#EA5455] font-bold uppercase">Total Pengeluaran</span>
                        <p class="text-sm font-bold text-[#4B465C]">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KATALOG UMKM WARGA SECTION -->
    <section class="py-10 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#4B465C]">Katalog UMKM Warga RT</h2>
                <p class="text-xs text-slate-400 mt-1">Dukung usaha lokal & produk kreatif warga di lingkungan kita</p>
            </div>
            <a href="{{ route('public.umkm') }}" class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8] flex items-center gap-1">
                <span>Lihat Seluruh Katalog</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($umkmList as $umkm)
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-vuexy-sm overflow-hidden hover:shadow-vuexy transition-all group">
                    <div class="h-36 bg-gradient-to-tr from-[#7367F0]/20 to-[#00CFDD]/20 flex items-center justify-center relative">
                        @if($umkm->foto)
                            <img src="{{ asset('storage/' . $umkm->foto) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
                        @else
                            <i class="fa-solid fa-store text-4xl text-[#7367F0]/40"></i>
                        @endif
                        <span class="absolute top-3 right-3 badge-vuexy-primary text-[10px] capitalize">{{ $umkm->kategori ?? 'Usaha Warga' }}</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-[#4B465C] text-sm group-hover:text-[#7367F0] transition-colors">{{ $umkm->nama_usaha }}</h3>
                        <p class="text-xs text-slate-400 mt-1 line-clamp-2">{!! nl2br(e($umkm->deskripsi)) !!}</p>
                        
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium"><i class="fa-solid fa-user text-slate-400 mr-1"></i>{{ $umkm->pemilik ?? 'Warga RT' }}</span>
                            @if($umkm->kontak)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->kontak) }}" target="_blank" class="bg-[#28C76F] hover:bg-[#21b262] text-white px-3 py-1 rounded-lg text-[11px] font-bold flex items-center gap-1 transition-colors">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <span>Hubungi</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl p-8 text-center text-xs text-slate-400 border border-slate-200">
                    Belum ada UMKM warga yang terdaftar dalam katalog publik.
                </div>
            @endforelse
        </div>
    </section>

    <!-- KONTAK & BALAI RT SECTION -->
    <section id="kontak" class="py-12 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="bg-gradient-to-tr from-[#7367F0] to-[#8F85F3] rounded-3xl p-8 sm:p-12 text-white shadow-vuexy-lg relative overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-1">Sekretariat Balai RT</h3>
                    <p class="text-xs text-white/80 leading-relaxed">Balai Warga RT 05 / RW 02, Komplek Melati Indah, Kelurahan Asri.</p>
                </div>

                <div>
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-1">Kontak Pengurus RT</h3>
                    <p class="text-xs text-white/80 leading-relaxed">+62 812-3456-7890 (WhatsApp Ketua RT)<br>Pelayanan jam 08:00 - 20:00 WIB</p>
                </div>

                <div>
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-user-lock"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-1">Portal Khusus Warga</h3>
                    <p class="text-xs text-white/80 leading-relaxed mb-3">Untuk pengajuan surat pengantar dan upload bukti iuran, silakan masuk ke portal.</p>
                    <a href="{{ route('login') }}" class="inline-block bg-white text-[#7367F0] font-bold py-2 px-5 rounded-xl text-xs shadow-md hover:bg-slate-100 transition-colors">
                        Masuk Akun Warga
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Chart Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kasData = @json($kasTrend);
            const ctx = document.getElementById('publicKasChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: kasData.labels,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: kasData.pemasukan,
                            backgroundColor: '#28C76F',
                            borderRadius: 6,
                        },
                        {
                            label: 'Pengeluaran',
                            data: kasData.pengeluaran,
                            backgroundColor: '#EA5455',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { color: '#808390', font: { size: 10 } } },
                        x: { grid: { display: false }, ticks: { color: '#808390', font: { size: 10 } } }
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#808390', font: { family: 'Public Sans', size: 11 } } }
                    }
                }
            });
        });
    </script>
</x-public-layout>
