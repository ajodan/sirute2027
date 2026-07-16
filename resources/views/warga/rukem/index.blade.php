<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rukun Kematian') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                
                <!-- Papan Pengumuman Berita Duka -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                            <h3 class="text-lg font-bold flex items-center">
                                <svg class="w-6 h-6 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                                Berita Duka Cita
                            </h3>
                        </div>
                        <div class="p-6">
                            @if($pengumumans->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($pengumumans as $info)
                                    <div class="border rounded-lg p-5 bg-white shadow-sm hover:shadow-md transition">
                                        <div class="flex items-center gap-2 mb-3 border-b pb-3">
                                            <div class="bg-gray-100 rounded-full p-2">
                                                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-red-600 text-lg">{{ $info->nama_almarhum }}</h4>
                                                <p class="text-xs text-gray-500">Wafat: {{ \Carbon\Carbon::parse($info->tanggal_meninggal)->format('d F Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="text-sm text-gray-700 space-y-1">
                                            <p><strong>Penyebab:</strong> {{ $info->penyebab ?? 'Tidak disebutkan' }}</p>
                                            <p><strong>Dimakamkan di:</strong> {{ $info->tempat_pemakaman ?? 'Tidak disebutkan' }}</p>
                                            @if($info->keterangan)
                                            <p class="mt-2 text-gray-600 italic">"{{ $info->keterangan }}"</p>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="text-gray-500">Tidak ada pengumuman berita duka saat ini.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Form Laporan Kematian -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-4 border-b pb-2 text-red-700">Lapor Berita Duka</h3>
                            <form action="{{ route('warga.rukem.store') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Almarhum/Almarhumah <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_almarhum" class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Wafat <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_meninggal" class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Penyebab / Sakit (Opsional)</label>
                                    <input type="text" name="penyebab" class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Misal: Sakit Tua">
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Rencana Pemakaman (Opsional)</label>
                                    <input type="text" name="tempat_pemakaman" class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Misal: TPU Jeruk Purut">
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan</label>
                                    <textarea name="keterangan" rows="2" class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Alamat rumah duka, waktu pemakaman, dll..."></textarea>
                                </div>
                                
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded shadow">
                                    Kirim Laporan
                                </button>
                                <p class="text-xs text-gray-500 mt-2 text-center">Laporan akan masuk ke Admin/RT untuk diverifikasi sebelum diumumkan.</p>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
