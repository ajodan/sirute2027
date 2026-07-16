<x-app-layout>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Pengeluaran RT</h2>
            <p class="text-gray-600">Catat semua pengeluaran kas RT dan upload bukti nota.</p>
        </div>
        <button onclick="document.getElementById('modal-add').classList.remove('hidden')" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition">
            + Catat Pengeluaran
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nominal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diinput Oleh</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pengeluarans as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ date('d M Y', strtotime($item->tanggal)) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <span class="font-bold">{{ $item->deskripsi }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-bold">
                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->user->fullname ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                        @if($item->bukti_file)
                            <a href="{{ asset('storage/' . $item->bukti_file) }}" target="_blank" class="text-blue-600 hover:text-blue-900">Lihat Nota</a>
                        @endif
                        <form action="{{ route('bendahara.pengeluaran.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengeluaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($pengeluarans->isEmpty())
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada pengeluaran dicatat.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="p-4 border-t">
            {{ $pengeluarans->links() }}
        </div>
    </div>

    <!-- Modal Input Pengeluaran -->
    <div id="modal-add" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-bold text-gray-900">Catat Pengeluaran Baru</h3>
                <form class="mt-4 text-left" action="{{ route('bendahara.pengeluaran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Tanggal Pengeluaran</label>
                        <input type="date" name="tanggal_pengeluaran" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Judul Pengeluaran</label>
                        <input type="text" name="judul" required placeholder="Contoh: Beli Lampu Jalan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Nominal (Rp)</label>
                        <input type="number" name="nominal" required min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Deskripsi/Keterangan</label>
                        <textarea name="deskripsi" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Bukti Nota (Opsional)</label>
                        <input type="file" name="bukti_nota" accept="image/*,.pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">Simpan Pengeluaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
