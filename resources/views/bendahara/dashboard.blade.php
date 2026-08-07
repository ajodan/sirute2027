<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-xl font-bold text-[#4B465C]">Bendahara Dashboard</h2>
                <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah Kelola: {{ $userRt ?? 'RW 13 (Semua RT)' }}</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Ringkasan keuangan, laporan iuran, dan perputaran kas {{ $userRt ? 'di ' . $userRt : 'seluruh RW 13' }}.</p>
        </div>
    </div>


    <!-- Financial Stats Vuexy Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Saldo Kas -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 flex items-center justify-center text-[#28C76F] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Saldo Kas</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($saldoKas, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Pemasukan Bulan Ini -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 flex items-center justify-center text-[#7367F0] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pemasukan Bulan Ini</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Pengeluaran Bulan Ini -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EA5455]/10 flex items-center justify-center text-[#EA5455] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pengeluaran Bulan Ini</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Total Tunggakan -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#FF9F43]/10 flex items-center justify-center text-[#FF9F43] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Tunggakan</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <!-- Vuexy Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Chart 1: Proporsi Status Tagihan -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="text-base font-semibold text-[#4B465C] mb-4">Status Tagihan Warga</h3>
            <div class="relative h-64">
                <canvas id="tagihanChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Trend Kas -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="text-base font-semibold text-[#4B465C] mb-4">Trend Kas (6 Bulan Terakhir)</h3>
            <div class="relative h-64">
                <canvas id="kasTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Vuexy Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pemasukan Terakhir -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-vuexy-sm p-6">
            <div class="pb-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="text-base font-semibold text-[#4B465C]">Pemasukan Terakhir</h3>
                <a href="{{ route('bendahara.pembayaran.index') }}" class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8]">Lihat Semua →</a>
            </div>
            <div class="pt-4">
                @if($recentPembayaran->isEmpty())
                    <p class="text-slate-400 text-xs text-center py-6">Belum ada pemasukan yang dicatat.</p>
                @else
                    <ul class="space-y-4">
                        @foreach($recentPembayaran as $pembayaran)
                            <li class="flex items-center justify-between border-b border-slate-100 pb-3.5 last:border-0 last:pb-0">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($pembayaran->user->name ?? 'W', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-[#4B465C]">{{ $pembayaran->user->name ?? 'Warga' }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $pembayaran->tagihan->jenisIuran->nama ?? 'Iuran' }} • {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-bold text-[#28C76F]">+ Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <!-- Pengeluaran Terakhir -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-vuexy-sm p-6">
            <div class="pb-4 border-b border-slate-100 flex justify-between items-center">
                <h3 class="text-base font-semibold text-[#4B465C]">Pengeluaran Terakhir</h3>
                <a href="{{ route('bendahara.pengeluaran.index') }}" class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8]">Lihat Semua →</a>
            </div>
            <div class="pt-4">
                @if($recentPengeluaran->isEmpty())
                    <p class="text-slate-400 text-xs text-center py-6">Belum ada pengeluaran yang dicatat.</p>
                @else
                    <ul class="space-y-4">
                        @foreach($recentPengeluaran as $pengeluaran)
                            <li class="flex items-center justify-between border-b border-slate-100 pb-3.5 last:border-0 last:pb-0">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#EA5455]/10 text-[#EA5455] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-[#4B465C] line-clamp-1">{{ $pengeluaran->deskripsi }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-xs font-bold text-[#EA5455]">- Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</p>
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
                        y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { color: '#808390' } },
                        x: { grid: { display: false }, ticks: { color: '#808390' } }
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#808390', font: { family: 'Public Sans' } } }
                    }
                }
            });
        });
    </script>
</x-app-layout>

