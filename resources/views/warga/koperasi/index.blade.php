<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Koperasi Warga') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ openBayar: false, pinjamanId: '', pinjamanNominal: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif
            @if($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if(!$anggota)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-8 text-center text-gray-900">
                    <svg class="w-16 h-16 mx-auto text-indigo-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="text-2xl font-bold mb-2">Anda Belum Menjadi Anggota Koperasi</h3>
                    <p class="text-gray-600 mb-6 max-w-md mx-auto">Bergabunglah dengan koperasi warga untuk mulai menabung dan mendapatkan fasilitas pinjaman dengan bunga ringan.</p>
                    <form action="{{ route('warga.koperasi.daftar') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow transition-colors">
                            Daftar Jadi Anggota Sekarang
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Info Saldo -->
                <div class="md:col-span-1 space-y-6">
                    <div class="bg-indigo-600 rounded-lg shadow text-white p-6 relative overflow-hidden">
                        <div class="relative z-10">
                            <p class="text-indigo-100 text-sm mb-1 uppercase font-semibold">Total Simpanan Anda</p>
                            <h3 class="text-3xl font-bold">Rp {{ number_format($anggota->saldo_simpanan, 0, ',', '.') }}</h3>
                        </div>
                        <svg class="absolute right-0 bottom-0 text-indigo-500 w-24 h-24 -mr-4 -mb-4 opacity-50" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Ajukan Pinjaman</h3>
                            <form action="{{ route('warga.koperasi.pinjaman.store') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Jumlah Pinjaman (Rp)</label>
                                    <input type="number" name="jumlah_pinjaman" min="50000" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline" required placeholder="Misal: 500000">
                                </div>
                                <div class="mb-6">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Tenor (Bulan)</label>
                                    <select name="tenor_bulan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline" required>
                                        <option value="1">1 Bulan</option>
                                        <option value="3">3 Bulan</option>
                                        <option value="6">6 Bulan</option>
                                        <option value="12">12 Bulan</option>
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">*Bunga flat {{ floatval($bunga_persen) }}% per bulan</p>
                                </div>
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Ajukan Pinjaman
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Histori Pinjaman & Simpanan -->
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Status Pinjaman Saya</h3>
                            @if($anggota->pinjamans->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pengajuan</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Pinjaman</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cicilan/Bulan</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($anggota->pinjamans()->latest()->get() as $pinjaman)
                                            <tr>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($pinjaman->tanggal_pengajuan)->format('d M Y') }}</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 font-medium">Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}</td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">Rp {{ number_format($pinjaman->cicilan_per_bulan, 0, ',', '.') }} <span class="text-xs">x {{ $pinjaman->tenor_bulan }}</span></td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                    @if($pinjaman->status == 'pending')
                                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                                                    @elseif($pinjaman->status == 'disetujui')
                                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Berjalan</span>
                                                    @elseif($pinjaman->status == 'lunas')
                                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Lunas</span>
                                                    @else
                                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                    @if($pinjaman->status == 'disetujui')
                                                        <button @click="openBayar = true; pinjamanId = '{{ $pinjaman->id }}'; pinjamanNominal = '{{ $pinjaman->cicilan_per_bulan }}'" class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1 px-2 rounded">
                                                            Bayar Cicilan
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($pinjaman->cicilans->count() > 0)
                                            <tr class="bg-gray-50">
                                                <td colspan="5" class="px-4 py-3">
                                                    <div class="text-xs font-semibold text-gray-700 mb-2">Riwayat Pembayaran Cicilan:</div>
                                                    <ul class="space-y-1">
                                                        @foreach($pinjaman->cicilans as $cicilan)
                                                        <li class="flex justify-between items-center text-xs border-b pb-1">
                                                            <span>Tgl: {{ \Carbon\Carbon::parse($cicilan->tanggal_pembayaran)->format('d M Y') }} | Rp {{ number_format($cicilan->nominal, 0, ',', '.') }}</span>
                                                            @if($cicilan->status == 'pending')
                                                                <span class="text-yellow-600">Menunggu Verifikasi</span>
                                                            @elseif($cicilan->status == 'disetujui')
                                                                <span class="text-green-600">Disetujui</span>
                                                            @else
                                                                <span class="text-red-600">Ditolak: {{ $cicilan->catatan_admin }}</span>
                                                            @endif
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                </td>
                                            </tr>
                                            @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-gray-500 text-sm">Belum ada riwayat pengajuan pinjaman.</p>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Riwayat Setoran Simpanan</h3>
                            @if($anggota->simpanans->count() > 0)
                                <ul class="divide-y divide-gray-200">
                                    @foreach($anggota->simpanans()->latest()->get() as $simpanan)
                                    <li class="py-3 flex justify-between items-center">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 capitalize">Simpanan {{ $simpanan->jenis }}</p>
                                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($simpanan->tanggal)->format('d M Y') }}</p>
                                        </div>
                                        <div class="text-green-600 font-bold text-sm">
                                            + Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-500 text-sm">Belum ada riwayat simpanan.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>

        <!-- Modal Bayar Cicilan -->
        <div x-show="openBayar" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="openBayar" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="openBayar = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="openBayar" x-transition.scale class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form action="{{ route('warga.koperasi.cicilan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                                Bayar Cicilan Pinjaman
                            </h3>
                            <div class="space-y-4">
                                <input type="hidden" name="pinjaman_id" x-bind:value="pinjamanId">
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nominal Pembayaran (Rp)</label>
                                    <input type="number" name="nominal" x-bind:value="pinjamanNominal" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Bukti Transfer/Pembayaran</label>
                                    <input type="file" name="bukti_pembayaran" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" required>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                Kirim Bukti
                            </button>
                            <button type="button" @click="openBayar = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
