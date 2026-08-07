<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-xl font-bold text-[#4B465C]">Dashboard Ketua {{ $userRt ?? 'RT 01' }}</h2>
                <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Selamat datang, <span class="font-semibold text-[#7367F0]">{{ auth()->user()->fullname }}</span>. Kelola data warga, pengumuman, dan agenda kegiatan di {{ $userRt ?? 'RT 01' }}.</p>
        </div>
    </div>


    <!-- Stats Vuexy Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 flex items-center justify-center text-[#7367F0] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Warga</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ number_format($wargaCount, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 flex items-center justify-center text-[#28C76F] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Warga Aktif</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ number_format($aktifCount, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#00CFDD]/10 flex items-center justify-center text-[#00CFDD] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pengumuman</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ number_format($pengumumanCount, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#FF9F43]/10 flex items-center justify-center text-[#FF9F43] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Agenda Kegiatan</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ number_format($agendaCount, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Chart 1: Demografi Status Warga -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="font-semibold text-[#4B465C] text-base mb-4">Demografi Status Warga</h3>
            <div class="relative h-64">
                <canvas id="demografiChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Trend Pengajuan Surat -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="font-semibold text-[#4B465C] text-base mb-4">Trend Pengajuan Surat (6 Bulan)</h3>
            <div class="relative h-64">
                <canvas id="suratTrendChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Latest Pengumuman -->
        <div class="bg-white border border-slate-200/60 rounded-xl shadow-vuexy-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-[#4B465C] text-base">Pengumuman Terbaru</h3>
                <a href="{{ route('admin.pengumuman.index') }}" class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8]">Lihat Semua →</a>
            </div>
            <div class="space-y-4">
                @foreach($latestPengumuman as $item)
                <div class="border-b border-slate-100 pb-3.5 last:border-0 last:pb-0">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full
                            {{ $item->prioritas == 'tinggi' ? 'bg-[#EA5455]/10 text-[#EA5455]' : ($item->prioritas == 'sedang' ? 'bg-[#FF9F43]/10 text-[#FF9F43]' : 'bg-[#7367F0]/10 text-[#7367F0]') }}">
                            {{ $item->prioritas }}
                        </span>
                        <span class="text-[11px] text-slate-400">{{ date('d M Y', strtotime($item->tanggal_publish)) }}</span>
                    </div>
                    <h4 class="font-semibold text-[#4B465C] text-sm">{{ $item->judul }}</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{!! nl2br(e($item->konten)) !!}</p>
                </div>
                @endforeach
                @if($latestPengumuman->isEmpty())
                <p class="text-xs text-slate-400 text-center py-6">Belum ada pengumuman.</p>
                @endif
            </div>
        </div>

        <!-- Upcoming Agenda -->
        <div class="bg-white border border-slate-200/60 rounded-xl shadow-vuexy-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-[#4B465C] text-base">Agenda Mendatang</h3>
                <a href="{{ route('admin.agenda.index') }}" class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8]">Lihat Semua →</a>
            </div>
            <div class="space-y-4">
                @foreach($upcomingAgenda as $item)
                <div class="flex gap-3.5 items-start border-b border-slate-100 pb-3.5 last:border-0 last:pb-0">
                    <div class="bg-[#7367F0]/10 text-[#7367F0] rounded-xl p-2.5 text-center min-w-[54px] shrink-0">
                        <span class="block text-lg font-bold leading-none">{{ date('d', strtotime($item->tanggal_mulai)) }}</span>
                        <span class="text-[10px] uppercase font-bold mt-1 block">{{ date('M', strtotime($item->tanggal_mulai)) }}</span>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-[#4B465C] text-sm">{{ $item->judul }}</h4>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{!! nl2br(e($item->deskripsi)) !!}</p>
                        @if($item->lokasi)
                        <div class="flex items-center text-slate-400 text-[11px] mt-1.5 gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $item->lokasi }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
                @if($upcomingAgenda->isEmpty())
                <p class="text-xs text-slate-400 text-center py-6">Belum ada agenda terdekat.</p>
                @endif
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart 1: Demografi
            const demografiData = @json($demografiWarga);
            const demografiCtx = document.getElementById('demografiChart').getContext('2d');
            new Chart(demografiCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(demografiData).map(l => l.charAt(0).toUpperCase() + l.slice(1)),
                    datasets: [{
                        data: Object.values(demografiData),
                        backgroundColor: ['#28C76F', '#FF9F43', '#EA5455', '#808390'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#808390', font: { family: 'Public Sans' } } }
                    },
                    cutout: '72%'
                }
            });

            // Chart 2: Trend Surat
            const suratData = @json($trendSurat);
            const suratCtx = document.getElementById('suratTrendChart').getContext('2d');
            new Chart(suratCtx, {
                type: 'line',
                data: {
                    labels: suratData.labels,
                    datasets: [
                        {
                            label: 'Jumlah Pengajuan',
                            data: suratData.data,
                            borderColor: '#7367F0',
                            backgroundColor: 'rgba(115, 103, 240, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { color: '#808390', stepSize: 1 } },
                        x: { grid: { display: false }, ticks: { color: '#808390' } }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
    </script>
</x-app-layout>

