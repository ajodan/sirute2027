<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Kelola Rukun Kematian (Rukem)</h2>
                @if(in_array(auth()->user()->role_id, [3, 4]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Verifikasi laporan duka cita kematian dan santunan duka dari warga.</p>
        </div>

        @if(auth()->user()->role_id == 1)
        <!-- RT Filter for Superadmin -->
        <form method="GET" action="{{ route('admin.rukem.index') }}">
            <select name="rt_filter" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-xs font-semibold text-[#7367F0] focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                <option value="">Wilayah RT (Semua RT)</option>
                <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
            </select>
        </form>
        @endif
    </div>

    @if(session('success'))
    <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <div x-data="{ openModal: false }">
        <div class="mb-4 flex justify-between items-center">
            <button @click="openModal = true" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Laporan Kematian
            </button>
        </div>

        <!-- Modal Buat Laporan -->
        <div x-show="openModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="openModal" @click="openModal = false" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="openModal" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form action="{{ route('admin.rukem.store') }}" method="POST">
                        @csrf
                        <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4 border-b pb-2">Buat Laporan Kematian Manual</h3>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Almarhum / Almarhumah <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_almarhum" class="w-full bg-white border border-gray-300 rounded-lg text-gray-900 text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Meninggal <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_meninggal" class="w-full bg-white border border-gray-300 rounded-lg text-gray-900 text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Penyebab Meninggal (Opsional)</label>
                                <input type="text" name="penyebab" class="w-full bg-white border border-gray-300 rounded-lg text-gray-900 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Misal: Sakit">
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Pemakaman (Opsional)</label>
                                <input type="text" name="tempat_pemakaman" class="w-full bg-white border border-gray-300 rounded-lg text-gray-900 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Misal: TPU Jeruk Purut">
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan (Opsional)</label>
                                <textarea name="keterangan" rows="2" class="w-full bg-white border border-gray-300 rounded-lg text-gray-900 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Misal: Waktu dimakamkan, dll"></textarea>
                            </div>
                        </div>
                        <div class="px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse bg-gray-50 border-t border-gray-200">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Simpan & Umumkan
                            </button>
                            <button type="button" @click="openModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-bold mb-4">Laporan Kematian Warga</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Almarhum</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pelapor</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Wilayah RT</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Waktu & Tempat</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($laporans as $laporan)
                            <tr>
                                <td class="px-4 py-4 text-sm font-bold text-gray-900">
                                    {{ $laporan->nama_almarhum }}
                                    @if($laporan->penyebab)
                                    <div class="text-xs text-gray-500 font-normal mt-1">Penyebab: {{ $laporan->penyebab }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-700">
                                    {{ $laporan->pelapor->fullname ?? $laporan->pelapor->name }}
                                    <div class="text-xs text-gray-500">{{ $laporan->keterangan }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="badge-vuexy-primary text-[10px]">{{ $laporan->pelapor->rt ?? $laporan->pelapor->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($laporan->tanggal_meninggal)->format('d M Y') }}
                                    <div class="text-xs text-gray-500 font-semibold">{{ $laporan->tempat_pemakaman ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    @if($laporan->status == 'pending')
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 uppercase">Menunggu Verifikasi</span>
                                    @else
                                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 uppercase">Diverifikasi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    @if($laporan->status == 'pending')
                                        <form action="{{ route('admin.rukem.update', $laporan->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="diverifikasi">
                                            <button type="submit" class="text-indigo-600 hover:text-indigo-900 mr-3">Verifikasi</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.rukem.destroy', $laporan->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus laporan kematian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada laporan kematian di wilayah RT ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
