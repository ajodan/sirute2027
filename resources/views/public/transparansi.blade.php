<x-public-layout>
    <div class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 text-center max-w-2xl mx-auto">
            <span class="text-[11px] font-bold text-[#28C76F] uppercase tracking-wider">Keterbukaan Informasi</span>
            <h1 class="text-3xl font-bold text-[#4B465C] mt-1">Transparansi Keuangan & Kas RT</h1>
            <p class="text-xs text-slate-400 mt-2">Laporan penerimaan iuran warga, alokasi pengeluaran operasional, dan saldo kas secara terbuka.</p>
        </div>

        <!-- Financial Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-vault"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Saldo Kas RT</span>
                    <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($saldoKas, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-arrow-down"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pemasukan Iuran</span>
                    <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[#EA5455]/10 text-[#EA5455] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-arrow-up"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pengeluaran Kas</span>
                    <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- 12-Month Cash Flow Chart -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy mb-8">
            <h3 class="font-bold text-[#4B465C] text-base mb-4">Grafik Trend Kas 12 Bulan Terakhir</h3>
            <div class="relative h-72">
                <canvas id="transparansiKasChart"></canvas>
            </div>
        </div>

        <!-- Transaction Lists -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Pemasukan Log -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                <div class="pb-4 border-b border-slate-100 mb-4 flex items-center justify-between">
                    <h3 class="font-bold text-[#4B465C] text-sm flex items-center gap-2">
                        <i class="fa-solid fa-plus-circle text-[#28C76F]"></i>
                        <span>Riwayat Pemasukan Kas</span>
                    </h3>
                    <span class="badge-vuexy-success text-[10px]">Lunas</span>
                </div>

                <div class="space-y-3">
                    @forelse($pemasukanList as $item)
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <div>
                                <p class="text-xs font-semibold text-[#4B465C]">{{ $item->user->name ?? 'Warga RT' }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $item->tagihan->jenisIuran->nama ?? 'Iuran' }} • {{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d M Y') }}</p>
                            </div>
                            <span class="text-xs font-bold text-[#28C76F]">+ Rp {{ number_format($item->jumlah, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada riwayat pemasukan.</p>
                    @endforelse
                </div>

                <div class="mt-4 pt-2 border-t border-slate-100">
                    {{ $pemasukanList->links() }}
                </div>
            </div>

            <!-- Pengeluaran Log -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                <div class="pb-4 border-b border-slate-100 mb-4 flex items-center justify-between">
                    <h3 class="font-bold text-[#4B465C] text-sm flex items-center gap-2">
                        <i class="fa-solid fa-minus-circle text-[#EA5455]"></i>
                        <span>Riwayat Pengeluaran Operasional</span>
                    </h3>
                    <span class="badge-vuexy-danger text-[10px]">Terverifikasi</span>
                </div>

                <div class="space-y-3">
                    @forelse($pengeluaranList as $item)
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <div>
                                <p class="text-xs font-semibold text-[#4B465C] line-clamp-1">{{ $item->deskripsi }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</p>
                            </div>
                            <span class="text-xs font-bold text-[#EA5455]">- Rp {{ number_format($item->jumlah, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada riwayat pengeluaran.</p>
                    @endforelse
                </div>

                <div class="mt-4 pt-2 border-t border-slate-100">
                    {{ $pengeluaranList->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kasData = @json($kasTrend);
            const ctx = document.getElementById('transparansiKasChart').getContext('2d');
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
                        y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { color: '#808390', font: { family: 'Public Sans' } } },
                        x: { grid: { display: false }, ticks: { color: '#808390', font: { family: 'Public Sans' } } }
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#808390', font: { family: 'Public Sans' } } }
                    }
                }
            });
        });
    </script>
</x-public-layout>
