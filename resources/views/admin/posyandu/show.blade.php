<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Data Posyandu: ') }} {{ \Carbon\Carbon::parse($posyandu->tanggal)->format('d M Y') }}
            </h2>
            <a href="{{ route('admin.posyandu.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Tambah Data Balita -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg h-full flex flex-col">
                        <div class="p-6 text-gray-900">
                            <h3 class="font-bold text-lg mb-4">Catat Hasil Timbangan</h3>
                            <form action="{{ route('admin.posyandu.peserta.store', $posyandu->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="block text-gray-700 text-xs font-bold mb-1">Nama Anak</label>
                                    <input type="text" name="nama_anak" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm" required>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-gray-700 text-xs font-bold mb-1">Nama Ibu</label>
                                    <input type="text" name="nama_ibu" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm">
                                </div>
                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <label class="block text-gray-700 text-xs font-bold mb-1">Berat (kg)</label>
                                        <input type="number" step="0.1" name="berat_badan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-xs font-bold mb-1">Tinggi (cm)</label>
                                        <input type="number" step="0.1" name="tinggi_badan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-xs font-bold mb-1">Catatan Tambahan (Vaksin, Vitamin, dll)</label>
                                    <input type="text" name="catatan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm">
                                </div>
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    Simpan Data
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Daftar Balita -->
                <div class="md:col-span-2 flex">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg h-full flex-1 flex flex-col">
                        <div class="p-6 text-gray-900 flex flex-col h-full">
                            <h3 class="font-bold text-lg mb-4">Daftar Kehadiran & Hasil Timbangan</h3>
                            <div class="overflow-x-auto overflow-y-auto" style="max-height: 280px;">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anak / Ibu</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">BB (kg)</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">TB (cm)</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catatan</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Hapus</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse ($pesertas as $peserta)
                                        <tr x-data="{ editOpen: false }">
                                            <td class="px-4 py-3 text-sm">
                                                <div class="font-medium text-gray-900">{{ $peserta->nama_anak }}</div>
                                                <div class="text-gray-500 text-xs">Ibu: {{ $peserta->nama_ibu ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900">{{ $peserta->berat_badan ?? '-' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-900">{{ $peserta->tinggi_badan ?? '-' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $peserta->catatan ?? '-' }}</td>
                                            <td class="px-4 py-3 text-right text-sm flex justify-end space-x-2">
                                                <button @click="editOpen = true" class="text-blue-600 hover:text-blue-900">
                                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </button>
                                                <form action="{{ route('admin.posyandu.peserta.destroy', $peserta->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>

                                                <!-- Edit Modal -->
                                                <div x-show="editOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                                        <div x-show="editOpen" @click="editOpen = false" class="fixed inset-0 transition-opacity" aria-hidden="true">
                                                            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                                                        </div>
                                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                                        <div x-show="editOpen" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                                            <form action="{{ route('admin.posyandu.peserta.update', $peserta->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                                    <div class="mb-4">
                                                                        <h3 class="text-lg leading-6 font-medium text-gray-900">Input / Edit Data Anak</h3>
                                                                        <p class="text-sm text-gray-500">{{ $peserta->nama_anak }} (Ibu: {{ $peserta->nama_ibu ?? '-' }})</p>
                                                                    </div>
                                                                    <input type="hidden" name="nama_anak" value="{{ $peserta->nama_anak }}">
                                                                    <input type="hidden" name="nama_ibu" value="{{ $peserta->nama_ibu }}">
                                                                    
                                                                    <div class="grid grid-cols-2 gap-4 mb-4">
                                                                        <div>
                                                                            <label class="block text-gray-700 text-xs font-bold mb-1">Berat Badan (kg)</label>
                                                                            <input type="number" step="0.1" name="berat_badan" value="{{ $peserta->berat_badan }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm">
                                                                        </div>
                                                                        <div>
                                                                            <label class="block text-gray-700 text-xs font-bold mb-1">Tinggi Badan (cm)</label>
                                                                            <input type="number" step="0.1" name="tinggi_badan" value="{{ $peserta->tinggi_badan }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm">
                                                                        </div>
                                                                    </div>
                                                                    <div class="mb-4">
                                                                        <label class="block text-gray-700 text-xs font-bold mb-1">Catatan</label>
                                                                        <input type="text" name="catatan" value="{{ $peserta->catatan }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm">
                                                                    </div>
                                                                </div>
                                                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">
                                                                        Simpan Data
                                                                    </button>
                                                                    <button type="button" @click="editOpen = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                                        Batal
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-3 text-center text-sm text-gray-500">Belum ada data anak.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
