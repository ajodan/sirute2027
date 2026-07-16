<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Bendahara Dashboard</h2>
            <p class="text-slate-500">Ringkasan keuangan dan perputaran kas RT.</p>
        </div>
    </div>

    <!-- Financial Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Saldo Kas -->
        <div class="bg-soft-primary backdrop-blur-xl rounded-xl shadow-glow border border-transparent p-6 flex items-center hover:shadow-neumorph transition-all duration-300">
            <div class="p-3 bg-white/60 text-emerald-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black drop-shadow-sm" style="color: #000000 !important;">Total Saldo Kas</p>
                <p class="text-2xl font-black text-black drop-shadow-sm" style="color: #000000 !important;">Rp {{ number_format($saldoKas, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Pemasukan Bulan Ini -->
        <div class="bg-soft-primary backdrop-blur-xl rounded-xl shadow-glow border border-transparent p-6 flex items-center hover:shadow-neumorph transition-all duration-300">
            <div class="p-3 bg-white/60 text-blue-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black drop-shadow-sm" style="color: #000000 !important;">Pemasukan Bulan Ini</p>
                <p class="text-2xl font-black text-black drop-shadow-sm" style="color: #000000 !important;">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Pengeluaran Bulan Ini -->
        <div class="bg-soft-primary backdrop-blur-xl rounded-xl shadow-glow border border-transparent p-6 flex items-center hover:shadow-neumorph transition-all duration-300">
            <div class="p-3 bg-white/60 text-red-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black drop-shadow-sm" style="color: #000000 !important;">Pengeluaran Bulan Ini</p>
                <p class="text-2xl font-black text-black drop-shadow-sm" style="color: #000000 !important;">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Total Tunggakan -->
        <div class="bg-soft-primary backdrop-blur-xl rounded-xl shadow-glow border border-transparent p-6 flex items-center hover:shadow-neumorph transition-all duration-300">
            <div class="p-3 bg-white/60 text-orange-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black drop-shadow-sm" style="color: #000000 !important;">Total Tunggakan</p>
                <p class="text-2xl font-black text-black drop-shadow-sm" style="color: #000000 !important;">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Chart 1: Proporsi Status Tagihan -->
        <div class="bg-white/60 backdrop-blur-xl rounded-xl shadow-glass border border-white/50 p-6 hover:shadow-neumorph transition-all duration-300">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Status Tagihan Warga</h3>
            <div class="relative h-64">
                <canvas id="tagihanChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Trend Kas -->
        <div class="bg-white/60 backdrop-blur-xl rounded-xl shadow-glass border border-white/50 p-6 hover:shadow-neumorph transition-all duration-300">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Trend Kas (6 Bulan Terakhir)</h3>
            <div class="relative h-64">
                <canvas id="kasTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pemasukan Terakhir -->
        <div class="bg-white/60 backdrop-blur-xl rounded-xl shadow-glass border border-white/50">
            <div class="px-6 py-4 border-b border-white/50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800">Pemasukan Terakhir</h3>
                <a href="{{ route('bendahara.pembayaran.index') }}" class="text-sm text-soft-primary hover:text-soft-primaryHover">Lihat Semua &rarr;</a>
            </div>
            <div class="p-6">
                @if($recentPembayaran->isEmpty())
                    <p class="text-slate-400 text-sm text-center py-4">Belum ada pemasukan yang dicatat.</p>
                @else
                    <ul class="space-y-4">
                        @foreach($recentPembayaran as $pembayaran)
                            <li class="flex items-center justify-between border-b border-white/50/50 pb-3 last:border-0 last:pb-0">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-white/40 backdrop-blur-md border border-soft-600 flex items-center justify-center text-soft-text mr-3 font-bold">
                                        {{ substr($pembayaran->user->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-800">{{ $pembayaran->user->name ?? 'Warga' }}</p>
                                        <p class="text-xs text-slate-500">{{ $pembayaran->tagihan->jenisIuran->nama ?? 'Iuran' }} • {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-emerald-400">+ Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <!-- Pengeluaran Terakhir -->
        <div class="bg-white/60 backdrop-blur-xl rounded-xl shadow-glass border border-white/50">
            <div class="px-6 py-4 border-b border-white/50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800">Pengeluaran Terakhir</h3>
                <a href="{{ route('bendahara.pengeluaran.index') }}" class="text-sm text-soft-primary hover:text-soft-primaryHover">Lihat Semua &rarr;</a>
            </div>
            <div class="p-6">
                @if($recentPengeluaran->isEmpty())
                    <p class="text-slate-400 text-sm text-center py-4">Belum ada pengeluaran yang dicatat.</p>
                @else
                    <ul class="space-y-4">
                        @foreach($recentPengeluaran as $pengeluaran)
                            <li class="flex items-center justify-between border-b border-white/50/50 pb-3 last:border-0 last:pb-0">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-white/40 backdrop-blur-md border border-soft-600 flex items-center justify-center text-soft-text mr-3">
                                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-800">{{ $pengeluaran->deskripsi }}</p>
                                        <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-red-400">- Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart 1: Status Tagihan
            const tagihanData = @json($tagihanStatus);
            const tagihanCtx = document.getElementById('tagihanChart').getContext('2d');
            new Chart(tagihanCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(tagihanData).map(l => l.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase())),
                    datasets: [{
                        data: Object.values(tagihanData),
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

            // Chart 2: Kas Trend
            const kasData = @json($kasTrend);
            const kasCtx = document.getElementById('kasTrendChart').getContext('2d');
            new Chart(kasCtx, {
                type: 'bar',
                data: {
                    labels: kasData.labels,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: kasData.pemasukan,
                            backgroundColor: '#10b981',
                            borderRadius: 4,
                        },
                        {
                            label: 'Pengeluaran',
                            data: kasData.pengeluaran,
                            backgroundColor: '#ef4444',
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { color: '#64748b' } },
                        x: { grid: { display: false }, ticks: { color: '#64748b' } }
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#64748b' } }
                    }
                }
            });
        });
    </script>
</x-app-layout>
