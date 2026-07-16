<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Ketua RT Dashboard</h2>
        <p class="text-slate-500">Selamat datang, {{ auth()->user()->fullname }}. Kelola data warga, pengumuman, dan agenda kegiatan RT di sini.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-soft-primary backdrop-blur-xl border border-transparent rounded-2xl shadow-glow hover:shadow-neumorph transition-all duration-300 p-6 flex items-center">
            <div class="p-3 bg-white/60 text-indigo-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black" style="color: #000000 !important;">Total Warga</p>
                <p class="text-2xl font-black text-black" style="color: #000000 !important;">{{ $wargaCount }}</p>
            </div>
        </div>
        <div class="bg-soft-primary backdrop-blur-xl border border-transparent rounded-2xl shadow-glow hover:shadow-neumorph transition-all duration-300 p-6 flex items-center">
            <div class="p-3 bg-white/60 text-emerald-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black" style="color: #000000 !important;">Warga Aktif</p>
                <p class="text-2xl font-black text-black" style="color: #000000 !important;">{{ $aktifCount }}</p>
            </div>
        </div>
        <div class="bg-soft-primary backdrop-blur-xl border border-transparent rounded-2xl shadow-glow hover:shadow-neumorph transition-all duration-300 p-6 flex items-center">
            <div class="p-3 bg-white/60 text-sky-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black" style="color: #000000 !important;">Pengumuman</p>
                <p class="text-2xl font-black text-black" style="color: #000000 !important;">{{ $pengumumanCount }}</p>
            </div>
        </div>
        <div class="bg-soft-primary backdrop-blur-xl border border-transparent rounded-2xl shadow-glow hover:shadow-neumorph transition-all duration-300 p-6 flex items-center">
            <div class="p-3 bg-white/60 text-amber-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black" style="color: #000000 !important;">Agenda Kegiatan</p>
                <p class="text-2xl font-black text-black" style="color: #000000 !important;">{{ $agendaCount }}</p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Chart 1: Demografi Status Warga -->
        <div class="bg-white/60 backdrop-blur-xl rounded-xl shadow-glass border border-white/50 p-6 hover:shadow-neumorph transition-all duration-300">
            <h3 class="font-bold text-slate-800 text-lg mb-4">Demografi Warga</h3>
            <div class="relative h-64">
                <canvas id="demografiChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Trend Pengajuan Surat -->
        <div class="bg-white/60 backdrop-blur-xl rounded-xl shadow-glass border border-white/50 p-6 hover:shadow-neumorph transition-all duration-300">
            <h3 class="font-bold text-slate-800 text-lg mb-4">Trend Pengajuan Surat (6 Bulan)</h3>
            <div class="relative h-64">
                <canvas id="suratTrendChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Latest Pengumuman -->
        <div class="bg-white/60 backdrop-blur-xl border border-white/50 rounded-2xl shadow-glass hover:shadow-neumorph transition-all duration-300 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-slate-800 text-lg">Pengumuman Terbaru</h3>
                <a href="{{ route('admin.pengumuman.index') }}" class="text-indigo-600 hover:underline text-sm font-medium">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @foreach($latestPengumuman as $item)
                <div class="border-b border-gray-50 pb-3 last:border-0 last:pb-0">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 text-xxs font-semibold rounded-full uppercase
                            {{ $item->prioritas == 'tinggi' ? 'bg-red-100 text-red-800' : ($item->prioritas == 'sedang' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ $item->prioritas }}
                        </span>
                        <span class="text-xs text-gray-400">{{ date('d M Y', strtotime($item->tanggal_publish)) }}</span>
                    </div>
                    <h4 class="font-semibold text-slate-800 text-sm">{{ $item->judul }}</h4>
                    <p class="text-xs text-slate-500 mt-1">{!! nl2br(e($item->konten)) !!}</p>
                </div>
                @endforeach
                @if($latestPengumuman->isEmpty())
                <p class="text-sm text-slate-400 text-center py-4">Belum ada pengumuman.</p>
                @endif
            </div>
        </div>

        <!-- Upcoming Agenda -->
        <div class="bg-white/60 backdrop-blur-xl border border-white/50 rounded-2xl shadow-glass hover:shadow-neumorph transition-all duration-300 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-slate-800 text-lg">Agenda Mendatang</h3>
                <a href="{{ route('admin.agenda.index') }}" class="text-indigo-600 hover:underline text-sm font-medium">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @foreach($upcomingAgenda as $item)
                <div class="flex gap-4 items-start border-b border-gray-50 pb-3 last:border-0 last:pb-0">
                    <div class="bg-indigo-50 text-indigo-700 rounded-lg p-2.5 text-center min-w-[50px]">
                        <span class="block text-lg font-bold leading-none">{{ date('d', strtotime($item->tanggal_mulai)) }}</span>
                        <span class="text-xxs uppercase font-semibold mt-1 block">{{ date('M', strtotime($item->tanggal_mulai)) }}</span>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-slate-800 text-sm">{{ $item->judul }}</h4>
                        <p class="text-xs text-slate-500 mt-0.5">{!! nl2br(e($item->deskripsi)) !!}</p>
                        @if($item->lokasi)
                        <div class="flex items-center text-gray-400 text-xxs mt-1">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            {{ $item->lokasi }}
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
                @if($upcomingAgenda->isEmpty())
                <p class="text-sm text-slate-400 text-center py-4">Belum ada agenda terdekat.</p>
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
                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#64748b'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#64748b' } }
                    },
                    cutout: '70%'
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
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79, 70, 229, 0.1)',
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
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { color: '#64748b', stepSize: 1 } },
                        x: { grid: { display: false }, ticks: { color: '#64748b' } }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
    </script>
</x-app-layout>
