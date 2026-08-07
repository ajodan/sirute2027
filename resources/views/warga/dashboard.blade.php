<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-xl font-bold text-[#4B465C]">Dashboard Warga</h2>
                <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Selamat datang, <span class="font-semibold text-[#7367F0]">{{ auth()->user()->fullname }}</span> • Blok Rumah: <span class="font-semibold text-[#4B465C]">{{ auth()->user()->wargaDetail->blok_rumah ?? '-' }}</span></p>
        </div>
    </div>


    <!-- Stats Vuexy Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EA5455]/10 flex items-center justify-center text-[#EA5455] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tagihan Belum Dibayar</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ number_format($belumBayarCount, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#FF9F43]/10 flex items-center justify-center text-[#FF9F43] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Nominal Tagihan</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">Rp {{ number_format($totalTagihanNominal, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 flex items-center justify-center text-[#7367F0] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Status Domisili</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5 capitalize">{{ auth()->user()->wargaDetail->status_warga ?? 'aktif' }}</h3>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        
        <!-- Unpaid Tagihan List -->
        <div class="bg-white border border-slate-200/60 rounded-xl shadow-vuexy-sm p-6 lg:col-span-2">
            <h3 class="font-semibold text-[#4B465C] text-base mb-4">Tagihan Pending</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead>
                        <tr class="bg-[#F8F7FA]">
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-slate-400 uppercase">Iuran</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-slate-400 uppercase">Periode</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-slate-400 uppercase">Nominal</th>
                            <th class="px-4 py-2.5 text-right text-xs font-semibold text-slate-400 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($unpaidTagihans as $tagihan)
                        <tr>
                            <td class="px-4 py-3 text-xs font-semibold text-[#4B465C]">{{ $tagihan->jenisIuran->nama }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500 capitalize">{{ $tagihan->periode->nama }}</td>
                            <td class="px-4 py-3 text-xs font-bold text-[#4B465C]">Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-xs relative" x-data="{ openUpload: false }">
                                @if($tagihan->pembayarans->isNotEmpty())
                                    <span class="badge-vuexy-warning text-[10px]">Menunggu Verifikasi</span>
                                @else
                                    <button @click="openUpload = true" class="btn-vuexy-primary py-1 px-3 text-xs">Upload Bukti</button>
                                    
                                    <!-- Modal Upload Vuexy -->
                                    <div x-show="openUpload" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                        <div class="flex items-center justify-center min-h-screen p-4 text-center">
                                            <div x-show="openUpload" @click="openUpload = false" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>
                                            
                                            <div x-show="openUpload" class="inline-block bg-white rounded-2xl text-left overflow-hidden shadow-vuexy transform transition-all max-w-lg w-full border border-slate-200/80 relative z-10 p-6">
                                                <form action="{{ route('warga.pembayaran.store', $tagihan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                                    @csrf
                                                    <div class="pb-3 border-b border-slate-100">
                                                        <h3 class="text-base font-bold text-[#4B465C]">Upload Bukti Pembayaran</h3>
                                                        <p class="text-xs text-slate-400 mt-0.5">Tagihan: {{ $tagihan->jenisIuran->nama_iuran ?? '-' }} (Rp {{ number_format($tagihan->nominal, 0, ',', '.') }})</p>
                                                    </div>
                                                    
                                                    <div>
                                                        <label class="block text-xs font-semibold text-[#4B465C] mb-1">Metode Pembayaran</label>
                                                        <select name="metode_pembayaran" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] focus:outline-none focus:border-[#7367F0]">
                                                            <option value="transfer">Transfer Bank / QRIS</option>
                                                            <option value="tunai">Tunai (ke Bendahara)</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-[#4B465C] mb-1">Bukti File (JPG/PNG)</label>
                                                        <input type="file" name="bukti_file" required accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#7367F0]/10 file:text-[#7367F0] hover:file:bg-[#7367F0]/20">
                                                    </div>

                                                    <div class="pt-4 flex justify-end gap-2 border-t border-slate-100">
                                                        <button type="button" @click="openUpload = false" class="btn-vuexy-secondary py-1.5 px-4 text-xs">Batal</button>
                                                        <button type="submit" class="btn-vuexy-primary py-1.5 px-4 text-xs">Upload Sekarang</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @if($unpaidTagihans->isEmpty())
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-xs text-slate-400">Semua iuran Anda lunas! Terima kasih atas partisipasinya.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            @if($unpaidTagihans->isNotEmpty())
            <!-- Payment Instructions Vuexy Style -->
            <div class="mt-6 border-t border-slate-100 pt-6">
                <h4 class="font-semibold text-[#4B465C] text-sm mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#7367F0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <span>Cara Pembayaran Iuran</span>
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Transfer Bank -->
                    <div class="bg-[#F8F7FA] rounded-xl p-4 border border-slate-200/80">
                        <div class="flex items-center gap-2 mb-3 border-b border-slate-200/60 pb-2">
                            <span class="badge-vuexy-primary text-[10px]">BCA</span>
                            <span class="text-xs font-semibold text-[#4B465C]">Transfer Bank BCA</span>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[11px] text-slate-400">Nomor Rekening:</p>
                            <p class="text-base font-mono font-bold text-[#4B465C] tracking-widest">012345678</p>
                            <p class="text-[11px] text-slate-400 mt-2">Atas Nama:</p>
                            <p class="text-xs font-semibold text-[#4B465C] uppercase">Riky Ridwan</p>
                        </div>
                    </div>
                    
                    <!-- QRIS -->
                    <div class="bg-[#F8F7FA] rounded-xl p-4 border border-slate-200/80 flex flex-col items-center justify-center">
                        <div class="mb-2 w-full flex justify-center border-b border-slate-200/60 pb-2">
                            <span class="text-xs font-semibold text-[#4B465C]">Scan QRIS</span>
                        </div>
                        <div class="bg-white p-2 rounded-lg border border-slate-200/80 mt-1">
                            <img src="{{ asset('images/qris.png') }}" alt="QRIS Pembayaran RT" class="w-28 h-28 object-contain" onerror="this.src='https://placehold.co/150x150/white/black?text=QRIS+RT'">
                        </div>
                        <p class="text-[11px] text-slate-400 mt-2 text-center">BCA Mobile, GoPay, OVO, Dana, LinkAja, dll.</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Demographics / RT Info -->
        <div class="flex flex-col gap-6 h-full">
            <div class="bg-white border border-slate-200/60 rounded-xl shadow-vuexy-sm p-6 shrink-0">
                <h3 class="font-semibold text-[#4B465C] text-base mb-4">Informasi RT</h3>
                <div class="space-y-3">
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-400 text-xs">Ketua RT</span>
                        <span class="font-semibold text-[#4B465C] text-xs">Bpk. H. Riky Ridwan</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-400 text-xs">No. Telepon RT</span>
                        <span class="font-semibold text-[#4B465C] text-xs">0812-3456-7890</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 text-xs">Alamat Kantor</span>
                        <span class="font-semibold text-[#4B465C] text-xs text-right">Balai Warga RT 05</span>
                    </div>
                </div>
            </div>

            <!-- Chart: Transparansi Kas RT -->
            <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm flex-1 flex flex-col">
                <h3 class="font-semibold text-[#4B465C] text-base mb-4 shrink-0">Keuangan RT (6 Bulan)</h3>
                <div class="relative flex-1 min-h-[16rem]">
                    <canvas id="kasTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Latest Pengumuman -->
        <div class="bg-white border border-slate-200/60 rounded-xl shadow-vuexy-sm p-6">
            <h3 class="font-semibold text-[#4B465C] text-base mb-4">Pengumuman Terkini</h3>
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
            <h3 class="font-semibold text-[#4B465C] text-base mb-4">Agenda Kegiatan RT</h3>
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

