<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Dashboard Warga</h2>
            <p class="text-slate-500">Selamat datang, {{ auth()->user()->fullname }} | Blok Rumah: {{ auth()->user()->wargaDetail->blok_rumah ?? '-' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-soft-primary backdrop-blur-xl border border-transparent rounded-2xl shadow-glow hover:shadow-neumorph transition-all duration-300 p-6 flex items-center">
            <div class="p-3 bg-white/60 text-red-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black" style="color: #000000 !important;">Tagihan Belum Dibayar</p>
                <p class="text-2xl font-black text-black" style="color: #000000 !important;">{{ $belumBayarCount }}</p>
            </div>
        </div>
        <div class="bg-soft-primary backdrop-blur-xl border border-transparent rounded-2xl shadow-glow hover:shadow-neumorph transition-all duration-300 p-6 flex items-center">
            <div class="p-3 bg-white/60 text-amber-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black" style="color: #000000 !important;">Total Nominal Tagihan</p>
                <p class="text-2xl font-black text-black" style="color: #000000 !important;">Rp {{ number_format($totalTagihanNominal, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-soft-primary backdrop-blur-xl border border-transparent rounded-2xl shadow-glow hover:shadow-neumorph transition-all duration-300 p-6 flex items-center">
            <div class="p-3 bg-white/60 text-indigo-600 rounded-lg mr-4 border border-white/40">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-extrabold text-black" style="color: #000000 !important;">Status Domisili</p>
                <p class="text-2xl font-black text-black" style="color: #000000 !important; text-transform: capitalize;">{{ auth()->user()->wargaDetail->status_warga ?? 'aktif' }}</p>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        
        <!-- Unpaid Tagihan List -->
        <div class="bg-white/60 backdrop-blur-xl border border-white/50 rounded-2xl shadow-glass hover:shadow-neumorph transition-all duration-300 p-6 lg:col-span-2">
            <h3 class="font-bold text-slate-800 text-lg mb-4">Tagihan Pending</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-white/40 backdrop-blur-md">
                            <th class="px-4 py-2 text-left text-xs font-semibold text-slate-400 uppercase">Iuran</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-slate-400 uppercase">Periode</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-slate-400 uppercase">Nominal</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-slate-400 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($unpaidTagihans as $tagihan)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $tagihan->jenisIuran->nama }}</td>
                            <td class="px-4 py-3 text-sm text-slate-500 capitalize">{{ $tagihan->periode->nama }}</td>
                            <td class="px-4 py-3 text-sm text-slate-800 font-semibold">Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-sm relative" x-data="{ openUpload: false }">
                                @if($tagihan->pembayarans->isNotEmpty())
                                    <span class="text-xs px-2.5 py-1 bg-yellow-100 text-yellow-800 rounded-full font-medium shadow-sm">Menunggu Verifikasi</span>
                                @else
                                    <button @click="openUpload = true" class="text-xs px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md font-medium shadow-sm transition">Upload Bukti</button>
                                    
                                    <!-- Modal Upload -->
                                    <div x-show="openUpload" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                            <div x-show="openUpload" @click="openUpload = false" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                            <div x-show="openUpload" class="inline-block align-bottom bg-white/90 backdrop-blur-2xl rounded-2xl text-left overflow-hidden shadow-neumorph transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-white/50">
                                                <form action="{{ route('warga.pembayaran.store', $tagihan->id) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                        <h3 class="text-lg leading-6 font-medium text-slate-800 mb-4">Upload Bukti Pembayaran</h3>
                                                        <p class="text-sm text-slate-500 mb-4">Tagihan: {{ $tagihan->jenisIuran->nama_iuran ?? '-' }} (Rp {{ number_format($tagihan->nominal, 0, ',', '.') }})</p>
                                                        
                                                        <div class="mb-4">
                                                            <label class="block text-sm font-medium text-slate-700 mb-1">Metode Pembayaran</label>
                                                            <select name="metode_pembayaran" required class="w-full bg-slate-50 border border-slate-200 rounded-lg text-slate-800 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                                                <option value="transfer">Transfer Bank / QRIS</option>
                                                                <option value="tunai">Tunai (ke Bendahara)</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-4">
                                                            <label class="block text-sm font-medium text-slate-300 mb-1">Bukti File (JPG/PNG)</label>
                                                            <input type="file" name="bukti_file" required accept="image/*" class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                                        </div>
                                                    </div>
                                                    <div class="px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-white/50">
                                                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                            Upload
                                                        </button>
                                                        <button type="button" @click="openUpload = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-soft-600 shadow-sm px-4 py-2 bg-white/60 backdrop-blur-xl text-base font-medium text-slate-300 hover:bg-white/40 backdrop-blur-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                            Batal
                                                        </button>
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
                            <td colspan="4" class="px-4 py-4 text-center text-sm text-slate-400">Semua iuran Anda lunas! Terima kasih.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            @if($unpaidTagihans->isNotEmpty())
            <!-- Payment Instructions -->
            <div class="mt-6 border-t border-white/50 pt-6">
                <h4 class="font-bold text-black text-md mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    Cara Pembayaran Iuran
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Transfer Bank -->
                    <div class="bg-white/40 backdrop-blur-md/50 rounded-lg p-4 border border-soft-600">
                        <div class="flex items-center gap-3 mb-3 border-b border-soft-600 pb-2">
                            <div class="bg-blue-100 text-blue-800 font-bold px-2 py-1 rounded text-xs">BCA</div>
                            <span class="text-sm font-semibold text-slate-800">Transfer Bank BCA</span>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs text-slate-500">Nomor Rekening:</p>
                            <p class="text-lg font-mono font-bold text-slate-800 tracking-widest">012345678</p>
                            <p class="text-xs text-slate-500 mt-2">Atas Nama:</p>
                            <p class="text-sm font-semibold text-slate-800 uppercase">Riky Ridwan</p>
                        </div>
                    </div>
                    
                    <!-- QRIS -->
                    <div class="bg-white/40 backdrop-blur-md/50 rounded-lg p-4 border border-soft-600 flex flex-col items-center justify-center">
                        <div class="mb-2 w-full flex justify-center border-b border-soft-600 pb-2">
                            <span class="text-sm font-semibold text-white">Scan QRIS</span>
                        </div>
                        <!-- NOTE: Assuming QRIS image is placed in public/images/qris.jpg -->
                        <div class="bg-white p-2 rounded-lg mt-2">
                            <img src="{{ asset('images/qris.png') }}" alt="QRIS Pembayaran RT" class="w-32 h-32 object-contain" onerror="this.src='https://placehold.co/150x150/white/black?text=QRIS+Belum+Tersedia'">
                        </div>
                        <p class="text-xs text-slate-400 mt-3 text-center">Bisa menggunakan BCA Mobile, GoPay, OVO, Dana, dll.</p>
                    </div>
                </div>
                
                <div class="mt-4 bg-indigo-100 border border-indigo-200 rounded-lg p-3">
                    <p class="text-xs text-black">
                        <span class="font-bold text-black">Penting:</span> Setelah melakukan pembayaran, harap simpan bukti transfer/pembayaran dan kirimkan ke Bendahara RT untuk verifikasi agar status tagihan berubah menjadi Lunas.
                    </p>
                </div>
            </div>
            @endif
        </div>

        <!-- Demographics / RT Info -->
        <div class="flex flex-col gap-6 h-full">
            <!-- Demographics / RT Info -->
            <div class="bg-white/60 backdrop-blur-xl border border-white/50 rounded-2xl shadow-glass hover:shadow-neumorph transition-all duration-300 p-6 shrink-0">
                <h3 class="font-bold text-slate-800 text-lg mb-4">Informasi RT</h3>
                <div class="space-y-4">
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-slate-500 text-sm">Ketua RT</span>
                        <span class="font-semibold text-slate-800 text-sm">Bpk. H. Riky Ridwan</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-slate-500 text-sm">No. Telepon RT</span>
                        <span class="font-semibold text-slate-800 text-sm">0812-3456-7890</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500 text-sm">Alamat Kantor RT</span>
                        <span class="font-semibold text-slate-800 text-sm text-right">Balai Warga RT 05</span>
                    </div>
                </div>
            </div>

            <!-- Chart: Transparansi Kas RT -->
            <div class="bg-white/60 backdrop-blur-xl rounded-xl shadow-glass border border-white/50 p-6 hover:shadow-neumorph transition-all duration-300 flex-1 flex flex-col">
                <h3 class="font-bold text-slate-800 text-lg mb-4 shrink-0">Keuangan RT (6 Bulan)</h3>
                <div class="relative flex-1 min-h-[16rem]">
                    <canvas id="kasTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>



    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Latest Pengumuman -->
        <div class="bg-white/60 backdrop-blur-xl border border-white/50 rounded-2xl shadow-glass hover:shadow-neumorph transition-all duration-300 p-6">
            <h3 class="font-bold text-slate-800 text-lg mb-4">Pengumuman Terkini</h3>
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
            <h3 class="font-bold text-slate-800 text-lg mb-4">Agenda Kegiatan RT</h3>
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


            // Chart 2: Transparansi Kas RT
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
