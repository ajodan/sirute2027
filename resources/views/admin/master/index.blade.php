<x-app-layout>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Kelola Data Master Demografi & Dokumen Warga</h2>
            <p class="text-gray-600">Kelola pilihan master Agama, Status Perkawinan, Hubungan Keluarga, Pekerjaan, Pendidikan Terakhir, Status Penduduk, dan Jenis Dokumen Arsip.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Master Jenis Dokumen Arsip -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 md:col-span-2 lg:col-span-3 bg-gradient-to-r from-indigo-50/30 to-purple-50/30">
            <h3 class="text-base font-bold text-[#7367F0] mb-3 border-b pb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Master Jenis Dokumen Arsip Keluarga
            </h3>
            <form action="{{ route('admin.master.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-2 mb-4">
                @csrf
                <input type="hidden" name="type" value="jenis_dokumen">
                <input type="text" name="nama" placeholder="Nama Jenis Dokumen (misal: Sertifikat Tanah)..." required class="rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <input type="text" name="keterangan" placeholder="Keterangan singkat (opsional)..." class="rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="px-3 py-2 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 transition">+ Tambah Jenis Dokumen</button>
            </form>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                @foreach($jenisDokumens as $item)
                <div class="p-3 bg-white border border-gray-100 rounded-lg shadow-2xs flex justify-between items-start gap-2">
                    <div>
                        <div class="font-bold text-gray-900">{{ $item->nama }}</div>
                        @if($item->keterangan)
                            <div class="text-[11px] text-gray-500 mt-0.5">{{ $item->keterangan }}</div>
                        @endif
                    </div>
                    <form action="{{ route('admin.master.destroy', ['type' => 'jenis_dokumen', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus jenis dokumen ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold shrink-0">Hapus</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Master Pendidikan Terakhir -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-bold text-[#7367F0] mb-3 border-b pb-2">Pendidikan Terakhir</h3>
            <form action="{{ route('admin.master.store') }}" method="POST" class="flex gap-2 mb-4">
                @csrf
                <input type="hidden" name="type" value="pendidikan">
                <input type="text" name="nama" placeholder="Tambah jenjang pendidikan..." required class="flex-1 rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700">+ Tambah</button>
            </form>
            <ul class="divide-y divide-gray-100 text-xs">
                @foreach($pendidikans as $item)
                <li class="py-2 flex justify-between items-center">
                    <span class="font-medium text-gray-800">{{ $item->nama }}</span>
                    <form action="{{ route('admin.master.destroy', ['type' => 'pendidikan', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Master Agama -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-bold text-[#7367F0] mb-3 border-b pb-2">Master Agama</h3>
            <form action="{{ route('admin.master.store') }}" method="POST" class="flex gap-2 mb-4">
                @csrf
                <input type="hidden" name="type" value="agama">
                <input type="text" name="nama" placeholder="Tambah Agama baru..." required class="flex-1 rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700">+ Tambah</button>
            </form>
            <ul class="divide-y divide-gray-100 text-xs">
                @foreach($agamas as $item)
                <li class="py-2 flex justify-between items-center">
                    <span class="font-medium text-gray-800">{{ $item->nama }}</span>
                    <form action="{{ route('admin.master.destroy', ['type' => 'agama', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Master Status Perkawinan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-bold text-[#7367F0] mb-3 border-b pb-2">Status Perkawinan</h3>
            <form action="{{ route('admin.master.store') }}" method="POST" class="flex gap-2 mb-4">
                @csrf
                <input type="hidden" name="type" value="status_perkawinan">
                <input type="text" name="nama" placeholder="Tambah status baru..." required class="flex-1 rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700">+ Tambah</button>
            </form>
            <ul class="divide-y divide-gray-100 text-xs">
                @foreach($statusPerkawinans as $item)
                <li class="py-2 flex justify-between items-center">
                    <span class="font-medium text-gray-800">{{ $item->nama }}</span>
                    <form action="{{ route('admin.master.destroy', ['type' => 'status_perkawinan', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Master Hubungan Keluarga -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-bold text-[#7367F0] mb-3 border-b pb-2">Hubungan Keluarga</h3>
            <form action="{{ route('admin.master.store') }}" method="POST" class="flex gap-2 mb-4">
                @csrf
                <input type="hidden" name="type" value="hubungan_keluarga">
                <input type="text" name="nama" placeholder="Tambah hubungan baru..." required class="flex-1 rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700">+ Tambah</button>
            </form>
            <ul class="divide-y divide-gray-100 text-xs">
                @foreach($hubunganKeluargas as $item)
                <li class="py-2 flex justify-between items-center">
                    <span class="font-medium text-gray-800">{{ $item->nama }}</span>
                    <form action="{{ route('admin.master.destroy', ['type' => 'hubungan_keluarga', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Master Pekerjaan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-bold text-[#7367F0] mb-3 border-b pb-2">Master Pekerjaan</h3>
            <form action="{{ route('admin.master.store') }}" method="POST" class="flex gap-2 mb-4">
                @csrf
                <input type="hidden" name="type" value="pekerjaan">
                <input type="text" name="nama" placeholder="Tambah pekerjaan baru..." required class="flex-1 rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700">+ Tambah</button>
            </form>
            <ul class="divide-y divide-gray-100 text-xs">
                @foreach($pekerjaans as $item)
                <li class="py-2 flex justify-between items-center">
                    <span class="font-medium text-gray-800">{{ $item->nama }}</span>
                    <form action="{{ route('admin.master.destroy', ['type' => 'pekerjaan', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Master Status Penduduk -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-base font-bold text-[#7367F0] mb-3 border-b pb-2">Status Penduduk</h3>
            <form action="{{ route('admin.master.store') }}" method="POST" class="flex gap-2 mb-4">
                @csrf
                <input type="hidden" name="type" value="status_penduduk">
                <input type="text" name="nama" placeholder="Tambah status baru..." required class="flex-1 rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700">+ Tambah</button>
            </form>
            <ul class="divide-y divide-gray-100 text-xs">
                @foreach($statusPenduduks as $item)
                <li class="py-2 flex justify-between items-center">
                    <span class="font-medium text-gray-800">{{ $item->nama }}</span>
                    <form action="{{ route('admin.master.destroy', ['type' => 'status_penduduk', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>

    </div>
</x-app-layout>
