<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Daftar Aspirasi & Keluhan Warga</h2>
                @if(in_array(auth()->user()->role_id, [3, 4]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Dengar masukan warga, koordinasi, dan tanggapi setiap aspirasi yang diajukan.</p>
        </div>

        @if(auth()->user()->role_id == 1)
        <!-- RT Filter for Superadmin -->
        <form method="GET" action="{{ route('admin.aspirasi.index') }}">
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

    <div class="space-y-6">
        @foreach($aspirasis as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-start gap-4 mb-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-lg font-bold text-gray-900">{{ $item->judul }}</h3>
                        <span class="badge-vuexy-primary text-[10px]">{{ $item->user->rt ?? $item->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Oleh: <strong>{{ $item->user->fullname }}</strong> (Blok {{ $item->user->wargaDetail->blok_rumah ?? '-' }}) | {{ $item->created_at->format('d M Y H:i') }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase
                        {{ $item->status == 'selesai' ? 'bg-green-100 text-green-800' : ($item->status == 'ditanggapi' ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800') }}">
                        {{ $item->status }}
                    </span>
                    <button onclick="openResponseModal({{ $item->id }}, '{{ $item->status }}', `{{ addslashes($item->tanggapan) }}`)" class="text-xs px-3 py-1 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-lg border border-indigo-200 transition font-bold">
                        Tanggapi
                    </button>
                </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 mb-4 whitespace-pre-line">
                {{ $item->isi }}
            </div>

            @if($item->tanggapan)
            <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-4 text-sm">
                <p class="font-bold text-indigo-800 mb-1">Tanggapan Anda:</p>
                <p class="text-gray-700 whitespace-pre-line">{{ $item->tanggapan }}</p>
            </div>
            @endif
        </div>
        @endforeach

        @if($aspirasis->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center text-gray-500">Belum ada aspirasi atau laporan warga di wilayah RT ini.</div>
        @endif

        <div>
            {{ $aspirasis->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Modal Response -->
    <div id="modal-response" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-xl bg-white">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Tulis Tanggapan Aspirasi</h3>
            <form id="form-respond-aspiration" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Laporan</label>
                    <select name="status" id="edit_status" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="pending">Pending (Belum Direspon)</option>
                        <option value="ditanggapi">Ditanggapi (Sedang Diproses)</option>
                        <option value="selesai">Selesai (Tuntas)</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Isi Tanggapan / Solusi</label>
                    <textarea name="tanggapan" id="edit_tanggapan" rows="5" required placeholder="Tanggapi laporan warga dengan solusi atau update terkini..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-response').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Simpan Tanggapan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openResponseModal(id, status, tanggapan) {
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_tanggapan').value = tanggapan;
            document.getElementById('form-respond-aspiration').action = '/admin/aspirasi/' + id;
            document.getElementById('modal-response').classList.remove('hidden');
        }
    </script>
</x-app-layout>
