<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bank Sampah RT') }}
        </h2>
    </x-slot>

    <div class="py-12">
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                <!-- Kolom Kiri -->
                <div class="md:col-span-1 flex flex-col gap-6">
                    <!-- Box Saldo -->
                    <div class="bg-indigo-600 rounded-lg shadow-lg text-white p-6 relative overflow-hidden shrink-0" x-data="{ openTarik: false }">
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-indigo-100 text-sm mb-1 uppercase font-semibold tracking-wider">Total Saldo Aktif</p>
                                <h3 class="text-3xl font-bold">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h3>
                                <p class="text-indigo-200 text-xs mt-1">Total Disetujui: Rp {{ number_format($totalSetoranDisetujui, 0, ',', '.') }}</p>
                            </div>
                            @if($totalSaldo >= 1000)
                            <button @click="openTarik = true" class="bg-white/20 hover:bg-white/30 transition text-white px-3 py-1.5 rounded-lg text-sm font-semibold flex items-center backdrop-blur-sm border border-white/30 shadow-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Tarik Saldo
                            </button>
                            @endif
                        </div>
                        <svg class="absolute right-0 bottom-0 text-indigo-500 w-32 h-32 -mr-8 -mb-8 opacity-50" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                        
                        <!-- Modal Tarik Saldo -->
                        <div x-show="openTarik" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                <div x-show="openTarik" @click="openTarik = false" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                <div x-show="openTarik" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                                    <form action="{{ route('warga.setoran.tarik-saldo') }}" method="POST">
                                        @csrf
                                        <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-2">Penarikan Saldo (Tunai)</h3>
                                            <p class="text-sm text-gray-500 mb-4">Saldo Anda yang dapat ditarik adalah: <strong>Rp {{ number_format($totalSaldo, 0, ',', '.') }}</strong></p>
                                            
                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Nominal Penarikan (Rp)</label>
                                                <input type="number" name="nominal" min="50000" max="{{ $totalSaldo }}" required class="w-full bg-gray-50 border border-gray-300 rounded-lg text-gray-900 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Misal: 50000">
                                                <p class="text-xs text-gray-500 mt-1">Uang tunai akan diserahkan oleh Pengelola / Bendahara RT setelah permintaan disetujui.</p>
                                            </div>
                                        </div>
                                        <div class="px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100 bg-gray-50">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                Ajukan Penarikan
                                            </button>
                                            <button type="button" @click="openTarik = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Kolom Kanan -->
                <div class="md:col-span-2 flex flex-col gap-6">
                    <!-- Histori Setoran -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg shrink-0">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4">Riwayat Setoran Saya</h3>
                            
                            @if($setorans->count() > 0)
                                <div class="space-y-4 overflow-y-auto pr-2" style="max-height: 210px;">
                                    @foreach($setorans as $setoran)
                                    <div class="border rounded-lg p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center hover:bg-gray-50 transition duration-150">
                                        <div class="mb-2 sm:mb-0 flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                <h4 class="font-bold text-gray-900">{{ $setoran->kategori->nama_kategori ?? 'Kategori Dihapus' }}</h4>
                                                @if($setoran->status == 'pending')
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                                                @elseif($setoran->status == 'disetujui')
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-green-100 text-green-800">Disetujui</span>
                                                @else
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-500">
                                                {{ \Carbon\Carbon::parse($setoran->tanggal)->format('d M Y') }} &bull; Berat: {{ $setoran->berat }} kg
                                            </p>
                                        </div>
                                        <div class="text-left sm:text-right w-full sm:w-auto">
                                            <p class="text-xs text-gray-500 uppercase tracking-wide">Nilai Tukar</p>
                                            <p class="font-bold {{ $setoran->status == 'disetujui' ? 'text-green-600' : 'text-gray-900' }}">
                                                Rp {{ number_format($setoran->nilai_uang, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-6 border border-dashed rounded-lg">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada histori setoran</h3>
                                    <p class="mt-1 text-sm text-gray-500">Mari mulai pilah sampah Anda dan tabung di Bank Sampah RT.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Histori Penarikan -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex-1 flex flex-col">
                        <div class="p-6 text-gray-900 flex flex-col flex-1">
                            <h3 class="text-lg font-bold mb-4">Riwayat Penarikan Saldo</h3>
                            
                            @if(isset($riwayatPenarikan) && $riwayatPenarikan->count() > 0)
                                <div class="space-y-4 overflow-y-auto pr-2 flex-1" style="max-height: 210px;">
                                    @foreach($riwayatPenarikan as $tarik)
                                    <div class="border rounded-lg p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center hover:bg-gray-50 transition duration-150">
                                        <div class="mb-2 sm:mb-0 flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                <h4 class="font-bold text-gray-900">Penarikan Tunai</h4>
                                                @if($tarik->status == 'pending')
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                                                @elseif($tarik->status == 'disetujui')
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-green-100 text-green-800">Disetujui</span>
                                                @else
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-500">
                                                {{ \Carbon\Carbon::parse($tarik->created_at)->format('d M Y, H:i') }}
                                            </p>
                                        </div>
                                        <div class="text-left sm:text-right w-full sm:w-auto">
                                            <p class="text-xs text-gray-500 uppercase tracking-wide">Nominal</p>
                                            <p class="font-bold text-indigo-600">
                                                Rp {{ number_format($tarik->nominal, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-6 border border-dashed rounded-lg flex-1 flex items-center justify-center">
                                    <p class="text-sm text-gray-500">Belum ada riwayat penarikan saldo.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
