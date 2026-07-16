<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Data Warga</h2>
            <p class="text-gray-600">Kelola data warga RT termasuk KK, blok rumah, dan status domisili.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.warga.export') }}" target="_blank" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg shadow-sm hover:bg-gray-50 transition text-center">
                Cetak Laporan PDF
            </a>
            @if(!in_array(auth()->user()->role_id, [2, 4]))
            <a href="{{ route('admin.warga.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition text-center">
                + Tambah Warga
            </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg">{{ session('success') }}</div>
    @endif

    <!-- Search & Filter -->
    <div class="mb-4 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form action="{{ auth()->user()->role_id == 4 ? route('warga.warga.index') : route('admin.warga.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, email, atau no HP..." class="flex-1 rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <select name="status_warga" class="rounded-lg border-gray-300 text-sm">
                <option value="">Status Penempatan (Semua)</option>
                <option value="aktif" {{ ($statusWarga ?? '') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="pindah" {{ ($statusWarga ?? '') == 'pindah' ? 'selected' : '' }}>Pindah</option>
            </select>
            <select name="status_iuran" class="rounded-lg border-gray-300 text-sm">
                <option value="">Status Iuran (Semua)</option>
                <option value="lunas" {{ ($statusIuran ?? '') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="menunggak" {{ ($statusIuran ?? '') == 'menunggak' ? 'selected' : '' }}>Menunggak</option>
                <option value="belum_ada" {{ ($statusIuran ?? '') == 'belum_ada' ? 'selected' : '' }}>Belum Ada</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No KK</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Blok</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No HP</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Penempatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Iuran</th>
                    @if(!in_array(auth()->user()->role_id, [2, 4]))
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($warga as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $item->fullname }}</div>
                        <div class="text-xs text-gray-500">{{ $item->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            {{ $item->wargaDetail->no_kk ?? '-' }}
                        @else
                            {{ $item->wargaDetail->no_kk ? '****************' : '-' }}
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">{{ $item->wargaDetail->blok_rumah ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->no_hp ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php $sw = $item->wargaDetail->status_warga ?? 'aktif'; @endphp
                        @if($item->status_aktif == 'nonaktif')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800 uppercase">
                                Menunggu Verifikasi
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $sw == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} uppercase">
                                {{ $sw }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php $paymentStat = $item->payment_status; @endphp
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $paymentStat == 'lunas' ? 'bg-green-100 text-green-800' : ($paymentStat == 'menunggak' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }} uppercase">
                            {{ str_replace('_', ' ', $paymentStat) }}
                        </span>
                    </td>
                    @if(!in_array(auth()->user()->role_id, [2, 4]))
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                        @if($item->status_aktif == 'nonaktif')
                            <form action="{{ route('admin.warga.verifikasi', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Verifikasi dan aktifkan warga ini?')">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900 font-bold">Verifikasi</button>
                            </form>
                        @endif
                        <a href="{{ route('admin.warga.edit', $item->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        <form action="{{ route('admin.warga.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data warga ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
                @if($warga->isEmpty())
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data warga.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="p-4 border-t">
            {{ $warga->appends(request()->query())->links() }}
        </div>
    </div>
</x-app-layout>
