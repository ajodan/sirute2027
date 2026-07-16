<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Superadmin Dashboard</h2>
            <p class="text-slate-500">Ringkasan sistem dan metrik utama.</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-soft-primary backdrop-blur-xl rounded-xl shadow-glow border border-transparent p-6 hover:shadow-neumorph transition-all duration-300">
            <div class="flex items-center">
                <div class="inline-flex flex-shrink-0 justify-center items-center w-12 h-12 text-indigo-600 bg-white/60 rounded-lg border border-white/40">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-extrabold text-black uppercase tracking-wider drop-shadow-sm" style="color: #000000 !important;">Total Warga</h3>
                    <p class="text-2xl font-black text-black drop-shadow-sm" style="color: #000000 !important;">{{ number_format($totalWarga, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-soft-primary backdrop-blur-xl rounded-xl shadow-glow border border-transparent p-6 hover:shadow-neumorph transition-all duration-300">
            <div class="flex items-center">
                <div class="inline-flex flex-shrink-0 justify-center items-center w-12 h-12 text-emerald-600 bg-white/60 rounded-lg border border-white/40">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-extrabold text-black uppercase tracking-wider drop-shadow-sm" style="color: #000000 !important;">Total Kas</h3>
                    <p class="text-2xl font-black text-black drop-shadow-sm" style="color: #000000 !important;">Rp {{ number_format($totalKas, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-soft-primary backdrop-blur-xl rounded-xl shadow-glow border border-transparent p-6 hover:shadow-neumorph transition-all duration-300">
            <div class="flex items-center">
                <div class="inline-flex flex-shrink-0 justify-center items-center w-12 h-12 text-amber-600 bg-white/60 rounded-lg border border-white/40">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-extrabold text-black uppercase tracking-wider drop-shadow-sm" style="color: #000000 !important;">Aspirasi Baru</h3>
                    <p class="text-2xl font-black text-black drop-shadow-sm" style="color: #000000 !important;">{{ number_format($aspirasiBaru, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-soft-primary backdrop-blur-xl rounded-xl shadow-glow border border-transparent p-6 hover:shadow-neumorph transition-all duration-300">
            <div class="flex items-center">
                <div class="inline-flex flex-shrink-0 justify-center items-center w-12 h-12 text-red-600 bg-white/60 rounded-lg border border-white/40">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-extrabold text-black uppercase tracking-wider drop-shadow-sm" style="color: #000000 !important;">Tunggakan</h3>
                    <p class="text-2xl font-black text-black drop-shadow-sm" style="color: #000000 !important;">{{ number_format($tunggakan, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Chart 1: Distribusi Role -->
        <div class="bg-white/60 backdrop-blur-xl rounded-xl shadow-glass border border-white/50 p-6 hover:shadow-neumorph transition-all duration-300">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Distribusi Role Pengguna</h3>
            <div class="relative h-64">
                <canvas id="roleChart"></canvas>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart 1: Role Distribution
            const roleData = @json($roleDistribution);
            const roleCtx = document.getElementById('roleChart').getContext('2d');
            new Chart(roleCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(roleData).map(l => l.charAt(0).toUpperCase() + l.slice(1)),
                    datasets: [{
                        data: Object.values(roleData),
                        backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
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
