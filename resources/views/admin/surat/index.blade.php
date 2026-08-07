<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Pengajuan Surat</h2>
                @if(in_array(auth()->user()->role_id, [3, 4]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Proses permohonan surat domisili dan surat pengantar dari warga.</p>
        </div>

        @if(auth()->user()->role_id == 1)
        <!-- RT Filter for Superadmin -->
        <form method="GET" action="{{ route('admin.surat.index') }}">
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
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Warga</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">RT / RW</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis Surat</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Keperluan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nomor Surat</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($surats as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-900">{{ $item->user->fullname }}</div>
                        <div class="text-xs text-gray-500">Blok {{ $item->user->wargaDetail->blok_rumah ?? '-' }} | Telp: {{ $item->user->no_hp ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge-vuexy-primary text-[10px]">{{ $item->user->rt ?? $item->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 capitalize">
                        {{ $item->jenis_surat }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $item->keperluan }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono">
                        {{ $item->nomor_surat ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase
                            {{ $item->status == 'selesai' ? 'bg-green-100 text-green-800' : ($item->status == 'ditolak' ? 'bg-red-100 text-red-800' : ($item->status == 'diproses' ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800')) }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        <button onclick="openProcessModal({{ $item->id }}, '{{ $item->status }}', '{{ $item->nomor_surat ?? '' }}', '{{ addslashes($item->keterangan) }}')" class="text-indigo-600 hover:text-indigo-900 font-semibold">
                            Proses
                        </button>
                    </td>
                </tr>
                @endforeach
                @if($surats->isEmpty())
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada permohonan surat di wilayah RT ini.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="p-4 border-t">
            {{ $surats->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Modal Process -->
    <div id="modal-process" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-xl bg-white">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Proses Permohonan Surat</h3>
            <form id="form-process-surat" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pengajuan</label>
                    <select name="status" id="edit_status" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="pending">Pending</option>
                        <option value="diproses">Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat Resmi (jika Selesai)</label>
                    <input type="text" name="nomor_surat" id="edit_nomor_surat" placeholder="Contoh: 147/SKD/RT-05/VII/2026" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Alasan Ditolak</label>
                    <textarea name="keterangan" id="edit_keterangan" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-process').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openProcessModal(id, status, nomor_surat, keterangan) {
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_nomor_surat').value = nomor_surat;
            document.getElementById('edit_keterangan').value = keterangan;
            document.getElementById('form-process-surat').action = '/admin/surat/' + id;
            document.getElementById('modal-process').classList.remove('hidden');
        }
    </script>
</x-app-layout>
