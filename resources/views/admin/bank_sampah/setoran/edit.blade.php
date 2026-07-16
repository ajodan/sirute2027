<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Review Setoran: ') }} {{ $setoran->user->fullname ?? $setoran->user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.setoran.update', $setoran->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Warga</label>
                            <input type="text" value="{{ $setoran->user->fullname ?? $setoran->user->name }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-500 bg-gray-100" readonly>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori Sampah</label>
                            <input type="text" value="{{ $setoran->kategori->nama_kategori ?? 'N/A' }} (Rp {{ number_format($setoran->kategori->harga_per_kg ?? 0, 0, ',', '.') }}/kg)" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-500 bg-gray-100" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Berat Setoran (kg)</label>
                            <input type="number" step="0.01" name="berat" value="{{ $setoran->berat }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline" required>
                            <p class="text-xs text-gray-500 mt-1">Anda bisa menyesuaikan berat (misalnya karena terpotong kotoran).</p>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Status Verifikasi</label>
                            <select name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:shadow-outline">
                                <option value="pending" {{ $setoran->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="disetujui" {{ $setoran->status == 'disetujui' ? 'selected' : '' }}>Disetujui (Saldo Bertambah)</option>
                                <option value="ditolak" {{ $setoran->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.setoran.index') }}" class="text-gray-600 hover:text-gray-900 underline">Batal</a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan Keputusan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
