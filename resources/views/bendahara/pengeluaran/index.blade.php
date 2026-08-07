<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Pengeluaran Kas RT</h2>
                @if(in_array(auth()->user()->role_id, [3, 5]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Catat semua pengeluaran kas RT dan upload bukti nota.</p>
        </div>

        <div class="flex items-center gap-3">
            @if(in_array(auth()->user()->role_id, [1, 2]))
            <!-- RT Filter for Bendahara RW & Superadmin -->
            <form method="GET" action="{{ route('bendahara.pengeluaran.index') }}">
                <select name="rt_filter" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-xs font-semibold text-[#7367F0] focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    <option value="">Wilayah RT (Semua RT)</option>
                    <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                    <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                    <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                    <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
                </select>
            </form>
            @endif

            <button onclick="document.getElementById('modal-add').classList.remove('hidden')" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition text-xs font-bold">
                + Catat Pengeluaran
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Wilayah RT</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Judul Pengeluaran</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nominal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Diinput Oleh</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pengeluarans as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ date('d M Y', strtotime($item->tanggal)) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge-vuexy-primary text-[10px]">{{ $item->user->rt ?? $item->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <span class="font-bold">{{ $item->deskripsi }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-rose-600 font-bold">
                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->user->fullname ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                        @if($item->bukti_file)
                            <a href="{{ asset('storage/' . $item->bukti_file) }}" target="_blank" class="text-blue-600 hover:text-blue-900 font-semibold">Lihat Nota</a>
                        @endif
                        <form action="{{ route('bendahara.pengeluaran.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengeluaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($pengeluarans->isEmpty())
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada pengeluaran dicatat di wilayah RT ini.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="p-4 border-t">
            {{ $pengeluarans->appends(request()->query())->links() }}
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
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Pengeluaran</label>
                        <input type="date" name="tanggal_pengeluaran" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-xs">
                    </div>
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Pengeluaran</label>
                        <input type="text" name="judul" required placeholder="Contoh: Beli Lampu Jalan" class="w-full rounded-lg border-gray-300 text-xs">
                    </div>
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" required min="1" class="w-full rounded-lg border-gray-300 text-xs">
                    </div>
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi/Keterangan</label>
                        <textarea name="deskripsi" rows="2" class="w-full rounded-lg border-gray-300 text-xs"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Bukti Nota (Opsional)</label>
                        <input type="file" name="bukti_nota" accept="image/*,.pdf" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700">Simpan Pengeluaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
