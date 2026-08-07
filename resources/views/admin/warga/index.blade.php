<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                @if(auth()->user()->role_id == 4)
                    <h2 class="text-2xl font-bold text-gray-800">Data Anggota Keluarga</h2>
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">No. KK: {{ $userNoKk ?? '-' }}</span>
                @elseif(auth()->user()->role_id == 3)
                    <h2 class="text-2xl font-bold text-gray-800">Data Warga {{ $userRt ?? 'RT 01' }}</h2>
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @else
                    <h2 class="text-2xl font-bold text-gray-800">Manajemen Data Warga RW 13</h2>
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Semua Wilayah RT</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">
                @if(auth()->user()->role_id == 4)
                    Menampilkan daftar anggota keluarga yang terdaftar dalam No. KK yang sama.
                @elseif(auth()->user()->role_id == 3)
                    Daftar warga terdaftar di {{ $userRt ?? 'RT 01' }} / RW 13.
                @else
                    Kelola data warga terdaftar di RT 01, RT 02, RT 03, dan RT 04 (RW 13).
                @endif
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.warga.export') }}" target="_blank" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg shadow-sm hover:bg-gray-50 transition text-center text-xs font-bold">
                Cetak Laporan PDF
            </a>
            @if(!in_array(auth()->user()->role_id, [2, 4]))
            <a href="{{ route('admin.warga.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition text-center text-xs font-bold">
                + Tambah Warga
            </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">{{ session('success') }}</div>
    @endif

    <!-- Search & Filter -->
    <div class="mb-4 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form action="{{ auth()->user()->role_id == 4 ? route('warga.warga.index') : route('admin.warga.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, NIK, email, no HP..." class="flex-1 rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            
            @if(auth()->user()->role_id == 1)
            <select name="rt_filter" class="rounded-lg border-gray-300 text-sm font-semibold text-[#7367F0]">
                <option value="">Wilayah RT (Semua RT)</option>
                <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
            </select>
            @endif

            <select name="status_warga" class="rounded-lg border-gray-300 text-sm">
                <option value="">Status Penempatan (Semua)</option>
                <option value="aktif" {{ ($statusWarga ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="pindah" {{ ($statusWarga ?? '') == 'pindah' ? 'selected' : '' }}>Pindah</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs font-bold">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama & NIK</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">RT / RW</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No KK & Hubungan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">TTL & Gender</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Demografi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penempatan</th>
                        @if(!in_array(auth()->user()->role_id, [2, 4]))
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($warga as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="shrink-0">
                                    @if($item->wargaDetail && $item->wargaDetail->photo && file_exists(public_path($item->wargaDetail->photo)))
                                        <img src="{{ asset($item->wargaDetail->photo) }}" alt="{{ $item->fullname }}" class="w-10 h-10 rounded-full object-cover border border-indigo-200 shadow-sm warga-photo-zoom cursor-pointer transition-transform duration-200 hover:scale-110">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#7367F0] to-[#8F85F3] text-white flex items-center justify-center font-bold text-xs shadow-sm shrink-0">
                                            {{ strtoupper(substr($item->fullname, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">{{ $item->fullname }}</div>
                                    <div class="text-xs font-mono text-gray-500">NIK: {{ $item->wargaDetail->nik ?? '-' }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $item->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="badge-vuexy-primary text-[10px]">{{ $item->user->rt ?? $item->wargaDetail?->rt ?? 'RT 01' }} / RW 13</span>
                            <div class="text-xs font-semibold text-gray-600 mt-0.5">No. Rumah: {{ $item->wargaDetail?->kartuKeluarga?->no_rumah ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="font-mono text-xs">
                                @if(in_array(auth()->user()->role_id, [1, 3, 4]))
                                    {{ $item->wargaDetail?->no_kk ?? '-' }}
                                @else
                                    {{ $item->wargaDetail?->no_kk ? '****************' : '-' }}
                                @endif
                            </div>
                            <div class="text-xs font-semibold text-indigo-600 mt-0.5">
                                {{ $item->wargaDetail?->hubunganKeluarga?->nama ?? '-' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-700">
                            <div>{{ $item->wargaDetail?->tempat_lahir ?? '-' }}, {{ ($item->wargaDetail?->tanggal_lahir) ? date('d/m/Y', strtotime($item->wargaDetail->tanggal_lahir)) : '-' }}</div>
                            <div class="font-semibold text-gray-500 mt-0.5">{{ $item->wargaDetail?->jenis_kelamin ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-700">
                            <div class="font-semibold">{{ $item->wargaDetail?->pekerjaan?->nama ?? '-' }}</div>
                            <div class="text-gray-500">{{ $item->wargaDetail?->agama?->nama ?? '-' }} | {{ $item->wargaDetail?->statusPerkawinan?->nama ?? '-' }}</div>
                            <div class="text-[11px] text-indigo-600 font-medium mt-0.5">Edu: {{ $item->wargaDetail?->pendidikan?->nama ?? '-' }} | Status: {{ $item->wargaDetail?->statusPenduduk?->nama ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $sw = $item->wargaDetail?->status_warga ?? 'aktif'; @endphp
                            @if($item->status_aktif == 'nonaktif')
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800 uppercase">
                                    Menunggu Verifikasi
                                </span>
                            @else
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $sw == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} uppercase">
                                    {{ $sw }}
                                </span>
                            @endif
                        </td>
                        @if(!in_array(auth()->user()->role_id, [2, 4]))
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            @if($item->status_aktif == 'nonaktif')
                                <form action="{{ route('admin.warga.verifikasi', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Verifikasi dan aktifkan warga ini?')">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-900 font-bold">Verifikasi</button>
                                </form>
                            @endif
                            <a href="{{ route('admin.warga.edit', $item->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</a>
                            <form action="{{ route('admin.warga.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data warga ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                    @if($warga->isEmpty())
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data warga di wilayah/keluarga ini.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">
            {{ $warga->appends(request()->query())->links() }}
        </div>
    </div>
</x-app-layout>
