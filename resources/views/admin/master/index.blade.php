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

    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-rose-100 text-rose-700 rounded-lg text-xs font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Master Banner Halaman Depan (Hero Banner) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 md:col-span-2 lg:col-span-3 bg-gradient-to-r from-emerald-50/40 to-indigo-50/40">
            <h3 class="text-base font-bold text-[#7367F0] mb-3 border-b pb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Master Banner Halaman Depan (Hero Banner Frontend)
            </h3>
            <form action="{{ route('admin.master.banner.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-6 gap-2.5 mb-4 items-center">
                @csrf
                <div class="md:col-span-2">
                    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" required
                           class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
                <input type="text" name="judul" placeholder="Judul banner (opsional)..." maxlength="150"
                       class="rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <input type="text" name="deskripsi" placeholder="Keterangan singkat (opsional)..." maxlength="255"
                       class="rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                <div class="flex items-center gap-2">
                    <input type="number" name="urutan" value="0" min="0" placeholder="Urutan" title="Urutan tampil"
                           class="w-20 rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-700 cursor-pointer shrink-0">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Aktif</span>
                    </label>
                </div>
                <button type="submit" class="px-3 py-2 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 transition">
                    + Upload Banner
                </button>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                @forelse($banners ?? [] as $banner)
                    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden shadow-2xs flex flex-col justify-between">
                        <div class="relative h-32 bg-slate-100">
                            <img src="{{ asset('storage/' . $banner->gambar) }}" alt="{{ $banner->judul ?? 'Banner' }}" class="w-full h-full object-cover">
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $banner->is_active ? 'bg-emerald-500 text-white' : 'bg-gray-500 text-white' }}">
                                {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <span class="absolute top-2 right-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-black/60 text-white">
                                #{{ $banner->urutan }}
                            </span>
                        </div>
                        <div class="p-3 flex-1 flex flex-col justify-between gap-2">
                            <div>
                                <div class="font-bold text-gray-900 truncate">{{ $banner->judul ?: 'Tanpa Judul' }}</div>
                                @if($banner->deskripsi)
                                    <div class="text-[11px] text-gray-500 line-clamp-2 mt-0.5">{{ $banner->deskripsi }}</div>
                                @endif
                            </div>
                            <div class="pt-2 border-t border-gray-100 flex items-center justify-end gap-3">
                                <button type="button"
                                    onclick="openEditBannerModal(this)"
                                    data-url="{{ route('admin.master.banner.update', $banner->id) }}"
                                    data-judul="{{ $banner->judul }}"
                                    data-deskripsi="{{ $banner->deskripsi }}"
                                    data-link="{{ $banner->link }}"
                                    data-urutan="{{ $banner->urutan }}"
                                    data-active="{{ $banner->is_active ? '1' : '0' }}"
                                    data-image="{{ asset('storage/' . $banner->gambar) }}"
                                    class="text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                                <form action="{{ route('admin.master.banner.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Hapus banner ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-6 text-center text-gray-400 bg-white rounded-lg border border-dashed border-gray-200">
                        Belum ada banner halaman depan. Upload gambar banner di atas untuk ditampilkan di halaman home frontend.
                    </div>
                @endforelse
            </div>
        </div>
        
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
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                            onclick="openEditMasterModal(this)"
                            data-url="{{ route('admin.master.update', ['type' => 'jenis_dokumen', 'id' => $item->id]) }}"
                            data-type="jenis_dokumen"
                            data-title="Edit Jenis Dokumen"
                            data-nama="{{ $item->nama }}"
                            data-keterangan="{{ $item->keterangan }}"
                            class="text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                        <form action="{{ route('admin.master.destroy', ['type' => 'jenis_dokumen', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus jenis dokumen ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                        </form>
                    </div>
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
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                            onclick="openEditMasterModal(this)"
                            data-url="{{ route('admin.master.update', ['type' => 'pendidikan', 'id' => $item->id]) }}"
                            data-type="pendidikan"
                            data-title="Edit Pendidikan Terakhir"
                            data-nama="{{ $item->nama }}"
                            class="text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                        <form action="{{ route('admin.master.destroy', ['type' => 'pendidikan', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                        </form>
                    </div>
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
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                            onclick="openEditMasterModal(this)"
                            data-url="{{ route('admin.master.update', ['type' => 'agama', 'id' => $item->id]) }}"
                            data-type="agama"
                            data-title="Edit Agama"
                            data-nama="{{ $item->nama }}"
                            class="text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                        <form action="{{ route('admin.master.destroy', ['type' => 'agama', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                        </form>
                    </div>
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
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                            onclick="openEditMasterModal(this)"
                            data-url="{{ route('admin.master.update', ['type' => 'status_perkawinan', 'id' => $item->id]) }}"
                            data-type="status_perkawinan"
                            data-title="Edit Status Perkawinan"
                            data-nama="{{ $item->nama }}"
                            class="text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                        <form action="{{ route('admin.master.destroy', ['type' => 'status_perkawinan', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                        </form>
                    </div>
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
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                            onclick="openEditMasterModal(this)"
                            data-url="{{ route('admin.master.update', ['type' => 'hubungan_keluarga', 'id' => $item->id]) }}"
                            data-type="hubungan_keluarga"
                            data-title="Edit Hubungan Keluarga"
                            data-nama="{{ $item->nama }}"
                            class="text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                        <form action="{{ route('admin.master.destroy', ['type' => 'hubungan_keluarga', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                        </form>
                    </div>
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
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                            onclick="openEditMasterModal(this)"
                            data-url="{{ route('admin.master.update', ['type' => 'pekerjaan', 'id' => $item->id]) }}"
                            data-type="pekerjaan"
                            data-title="Edit Pekerjaan"
                            data-nama="{{ $item->nama }}"
                            class="text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                        <form action="{{ route('admin.master.destroy', ['type' => 'pekerjaan', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                        </form>
                    </div>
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
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                            onclick="openEditMasterModal(this)"
                            data-url="{{ route('admin.master.update', ['type' => 'status_penduduk', 'id' => $item->id]) }}"
                            data-type="status_penduduk"
                            data-title="Edit Status Penduduk"
                            data-nama="{{ $item->nama }}"
                            class="text-indigo-600 hover:text-indigo-800 font-bold">Edit</button>
                        <form action="{{ route('admin.master.destroy', ['type' => 'status_penduduk', 'id' => $item->id]) }}" method="POST" onsubmit="return confirm('Hapus data master ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold">Hapus</button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

    </div>

    <!-- Modal Edit Data Master -->
    <div id="editMasterModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl border border-gray-100">
            <div class="flex items-center justify-between border-b pb-3 mb-4">
                <h3 id="editMasterModalTitle" class="text-base font-bold text-[#7367F0]">Edit Data Master</h3>
                <button type="button" onclick="closeEditMasterModal()" class="text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
            </div>
            <form id="editMasterForm" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-3">
                    <div>
                        <label for="editMasterNama" class="block text-xs font-semibold text-gray-700 mb-1">Nama</label>
                        <input id="editMasterNama" type="text" name="nama" required maxlength="100"
                            class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div id="editMasterKeteranganWrapper" class="hidden">
                        <label for="editMasterKeterangan" class="block text-xs font-semibold text-gray-700 mb-1">Keterangan (opsional)</label>
                        <input id="editMasterKeterangan" type="text" name="keterangan" maxlength="255"
                            class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" onclick="closeEditMasterModal()" class="px-4 py-2 rounded-lg border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-xs font-bold text-white hover:bg-indigo-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Banner -->
    <div id="editBannerModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl border border-gray-100">
            <div class="flex items-center justify-between border-b pb-3 mb-4">
                <h3 class="text-base font-bold text-[#7367F0]">Edit Banner Halaman Depan</h3>
                <button type="button" onclick="closeEditBannerModal()" class="text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
            </div>
            <form id="editBannerForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-3">
                    <div>
                        <img id="editBannerPreview" src="" alt="Preview" class="w-full h-36 object-cover rounded-lg border border-gray-200 mb-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Ganti Gambar (opsional)</label>
                        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                    <div>
                        <label for="editBannerJudul" class="block text-xs font-semibold text-gray-700 mb-1">Judul (opsional)</label>
                        <input id="editBannerJudul" type="text" name="judul" maxlength="150"
                               class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="editBannerDeskripsi" class="block text-xs font-semibold text-gray-700 mb-1">Keterangan (opsional)</label>
                        <input id="editBannerDeskripsi" type="text" name="deskripsi" maxlength="255"
                               class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="editBannerLink" class="block text-xs font-semibold text-gray-700 mb-1">Link Tautan (opsional)</label>
                            <input id="editBannerLink" type="text" name="link" maxlength="255" placeholder="https://..."
                                   class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="editBannerUrutan" class="block text-xs font-semibold text-gray-700 mb-1">Urutan Tampil</label>
                            <input id="editBannerUrutan" type="number" name="urutan" min="0"
                                   class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                            <input id="editBannerActive" type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span>Tampilkan di Halaman Depan (Aktif)</span>
                        </label>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" onclick="closeEditBannerModal()" class="px-4 py-2 rounded-lg border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-xs font-bold text-white hover:bg-indigo-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditBannerModal(button) {
            const modal = document.getElementById('editBannerModal');
            document.getElementById('editBannerForm').action = button.dataset.url;
            document.getElementById('editBannerJudul').value = button.dataset.judul || '';
            document.getElementById('editBannerDeskripsi').value = button.dataset.deskripsi || '';
            document.getElementById('editBannerLink').value = button.dataset.link || '';
            document.getElementById('editBannerUrutan').value = button.dataset.urutan || '0';
            document.getElementById('editBannerActive').checked = button.dataset.active === '1';
            document.getElementById('editBannerPreview').src = button.dataset.image || '';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditBannerModal() {
            const modal = document.getElementById('editBannerModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('editBannerModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeEditBannerModal();
            }
        });

        function openEditMasterModal(button) {
            const modal = document.getElementById('editMasterModal');
            const form = document.getElementById('editMasterForm');
            const title = document.getElementById('editMasterModalTitle');
            const namaInput = document.getElementById('editMasterNama');
            const keteranganWrapper = document.getElementById('editMasterKeteranganWrapper');
            const keteranganInput = document.getElementById('editMasterKeterangan');

            form.action = button.dataset.url;
            title.textContent = button.dataset.title || 'Edit Data Master';
            namaInput.value = button.dataset.nama || '';

            if (button.dataset.type === 'jenis_dokumen') {
                keteranganWrapper.classList.remove('hidden');
                keteranganInput.value = button.dataset.keterangan || '';
            } else {
                keteranganWrapper.classList.add('hidden');
                keteranganInput.value = '';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            namaInput.focus();
        }

        function closeEditMasterModal() {
            const modal = document.getElementById('editMasterModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('editMasterModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeEditMasterModal();
            }
        });
    </script>
</x-app-layout>
