<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#4B465C]">Superadmin Dashboard</h2>
            <p class="text-xs text-slate-400 mt-1">Ringkasan sistem dan metrik utama seluruh lingkungan RT.</p>
        </div>
    </div>

    <!-- Statistics Cards Vuexy Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Card 1: Total Warga -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 flex items-center justify-center text-[#7367F0] shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Warga</span>
                    <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ number_format($totalWarga, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        
        <!-- Card 2: Total Kas -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 flex items-center justify-center text-[#28C76F] shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Kas RT</span>
                    <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($totalKas, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Card 3: Aspirasi Baru -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[#FF9F43]/10 flex items-center justify-center text-[#FF9F43] shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Aspirasi Masuk</span>
                    <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ number_format($aspirasiBaru, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Card 4: Tunggakan -->
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-[#EA5455]/10 flex items-center justify-center text-[#EA5455] shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tunggakan</span>
                    <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ number_format($tunggakan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Vuexy Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Chart 1: Role Distribution -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="text-base font-semibold text-[#4B465C] mb-4">Distribusi Role Pengguna</h3>
            <div class="relative h-64">
                <canvas id="roleChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Kas Trend -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="text-base font-semibold text-[#4B465C] mb-4">Trend Kas (6 Bulan Terakhir)</h3>
            <div class="relative h-64">
                <canvas id="kasTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Demografi Kependudukan Charts Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Chart 3: Jenis Kelamin -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="text-base font-semibold text-[#4B465C] mb-4">Statistik Jenis Kelamin</h3>
            <div class="relative h-64">
                <canvas id="jenisKelaminChart"></canvas>
            </div>
        </div>

        <!-- Chart 4: Pendidikan -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="text-base font-semibold text-[#4B465C] mb-4">Statistik Pendidikan</h3>
            <div class="relative h-64">
                <canvas id="pendidikanChart"></canvas>
            </div>
        </div>

        <!-- Chart 5: Pekerjaan -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="text-base font-semibold text-[#4B465C] mb-4">Statistik Pekerjaan</h3>
            <div class="relative h-64">
                <canvas id="pekerjaanChart"></canvas>
            </div>
        </div>

        <!-- Chart 6: Status Perkawinan -->
        <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm">
            <h3 class="text-base font-semibold text-[#4B465C] mb-4">Status Perkawinan</h3>
            <div class="relative h-64">
                <canvas id="statusPerkawinanChart"></canvas>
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
                        backgroundColor: ['#7367F0', '#28C76F', '#FF9F43', '#EA5455', '#00CFDD'],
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

            // Chart 3: Jenis Kelamin
            const jkData = @json($jenisKelaminStats);
            const jkCtx = document.getElementById('jenisKelaminChart').getContext('2d');
            new Chart(jkCtx, {
                type: 'pie',
                data: {
                    labels: Object.keys(jkData),
                    datasets: [{
                        data: Object.values(jkData),
                        backgroundColor: ['#00CFDD', '#EA5455', '#FF9F43', '#7367F0'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { color: '#808390', font: { family: 'Public Sans', size: 10 } } } }
                }
            });

            // Chart 4: Pendidikan
            const pendidikanData = @json($pendidikanStats);
            const pendidikanCtx = document.getElementById('pendidikanChart').getContext('2d');
            new Chart(pendidikanCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(pendidikanData),
                    datasets: [{
                        data: Object.values(pendidikanData),
                        backgroundColor: ['#7367F0', '#28C76F', '#FF9F43', '#EA5455', '#00CFDD', '#808390', '#a8a29e'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    cutout: '65%'
                }
            });

            // Chart 5: Pekerjaan
            const pekerjaanData = @json($pekerjaanStats);
            const pekerjaanCtx = document.getElementById('pekerjaanChart').getContext('2d');
            new Chart(pekerjaanCtx, {
                type: 'bar',
                data: {
                    labels: Object.keys(pekerjaanData),
                    datasets: [{
                        label: 'Jumlah',
                        data: Object.values(pekerjaanData),
                        backgroundColor: '#FF9F43',
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { color: '#808390', stepSize: 1 } },
                        x: { grid: { display: false }, ticks: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });

            // Chart 6: Status Perkawinan
            const statusKawinData = @json($statusPerkawinanStats);
            const statusKawinCtx = document.getElementById('statusPerkawinanChart').getContext('2d');
            new Chart(statusKawinCtx, {
                type: 'pie',
                data: {
                    labels: Object.keys(statusKawinData),
                    datasets: [{
                        data: Object.values(statusKawinData),
                        backgroundColor: ['#28C76F', '#7367F0', '#EA5455', '#FF9F43'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { color: '#808390', font: { family: 'Public Sans', size: 10 } } } }
                }
            });
        });
    </script>
</x-app-layout>

