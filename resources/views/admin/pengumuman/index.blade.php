<x-app-layout>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Pengumuman RT</h2>
            <p class="text-gray-600">Buat dan kelola pengumuman untuk warga.</p>
        </div>
        <button onclick="document.getElementById('modal-add').classList.remove('hidden')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
            + Buat Pengumuman
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @foreach($pengumuman as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full uppercase
                            {{ $item->prioritas == 'tinggi' ? 'bg-red-100 text-red-800' : ($item->prioritas == 'sedang' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ $item->prioritas }}
                        </span>
                        <span class="text-xs text-gray-500">{{ date('d M Y', strtotime($item->tanggal_publish)) }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">{{ $item->judul }}</h3>
                    <p class="text-sm text-gray-600 mt-1">{!! nl2br(e($item->konten)) !!}</p>
                </div>
                <div class="flex gap-2 ml-4">
                    <button onclick="openEditPengumuman({{ $item->id }}, '{{ addslashes($item->judul) }}', `{{ addslashes($item->konten) }}`, '{{ $item->tanggal_publish }}', '{{ $item->prioritas }}')" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</button>
                    <form action="{{ route('admin.pengumuman.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
        @if($pengumuman->isEmpty())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center text-gray-500">Belum ada pengumuman.</div>
        @endif
        <div>{{ $pengumuman->links() }}</div>
    </div>

    <!-- Modal Tambah -->
    <div id="modal-add" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-xl bg-white">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Buat Pengumuman Baru</h3>
            <form action="{{ route('admin.pengumuman.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Judul</label>
                    <input type="text" name="judul" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Konten</label>
                    <textarea name="konten" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Publish</label>
                        <input type="date" name="tanggal_publish" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prioritas</label>
                        <select name="prioritas" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="rendah">Rendah</option>
                            <option value="sedang" selected>Sedang</option>
                            <option value="tinggi">Tinggi</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Publish</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="modal-edit" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-xl bg-white">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Edit Pengumuman</h3>
            <form id="form-edit-pengumuman" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Judul</label>
                    <input type="text" name="judul" id="edit_p_judul" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Konten</label>
                    <textarea name="konten" id="edit_p_konten" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Publish</label>
                        <input type="date" name="tanggal_publish" id="edit_p_tanggal" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prioritas</label>
                        <select name="prioritas" id="edit_p_prioritas" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="rendah">Rendah</option>
                            <option value="sedang">Sedang</option>
                            <option value="tinggi">Tinggi</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditPengumuman(id, judul, konten, tanggal, prioritas) {
            document.getElementById('edit_p_judul').value = judul;
            document.getElementById('edit_p_konten').value = konten;
            document.getElementById('edit_p_tanggal').value = tanggal;
            document.getElementById('edit_p_prioritas').value = prioritas;
            document.getElementById('form-edit-pengumuman').action = '/admin/pengumuman/' + id;
            document.getElementById('modal-edit').classList.remove('hidden');
        }
    </script>
</x-app-layout>
