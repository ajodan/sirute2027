<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Kelola Peminjaman Aset</h2>
                @if(in_array(auth()->user()->role_id, [3, 4]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Verifikasi persetujuan dan pengembalian pinjaman barang inventaris oleh warga.</p>
        </div>

        <div class="flex items-center gap-3">
            @if(auth()->user()->role_id == 1)
            <!-- RT Filter for Superadmin -->
            <form method="GET" action="{{ route('admin.peminjaman-aset.index') }}">
                <select name="rt_filter" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-xs font-semibold text-[#7367F0] focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    <option value="">Wilayah RT (Semua RT)</option>
                    <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                    <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                    <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                    <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
                </select>
            </form>
            @endif

            <a href="{{ route('admin.aset.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg shadow-sm hover:bg-gray-50 transition text-xs font-bold">
                &larr; Kembali ke Inventaris
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-xs font-semibold">
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Peminjam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Wilayah RT</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Barang & Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($peminjaman as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $item->user->fullname ?? $item->user->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge-vuexy-primary text-[10px]">{{ $item->user->rt ?? $item->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }} - 
                        {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="font-bold">{{ $item->aset->nama_barang }}</div>
                        <div class="text-xs text-gray-500">{{ $item->jumlah_pinjam }} unit</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full uppercase
                            {{ $item->status === 'disetujui' ? 'bg-green-100 text-green-800' : ($item->status === 'ditolak' ? 'bg-red-100 text-red-800' : ($item->status === 'dikembalikan' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')) }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        @if($item->status == 'pending')
                            <form action="{{ route('admin.peminjaman-aset.update', $item->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="disetujui">
                                <button type="submit" class="text-green-600 hover:text-green-900 mr-3 font-bold">Setujui</button>
                            </form>
                            <form action="{{ route('admin.peminjaman-aset.update', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Tolak permohonan ini?')">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="text-red-600 hover:text-red-900">Tolak</button>
                            </form>
                        @elseif($item->status == 'disetujui')
                            <form action="{{ route('admin.peminjaman-aset.update', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Barang sudah dikembalikan?')">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="dikembalikan">
                                <button type="submit" class="text-blue-600 hover:text-blue-900 font-bold">Tandai Dikembalikan</button>
                            </form>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Belum ada riwayat peminjaman di wilayah RT ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t">
            {{ $peminjaman->appends(request()->query())->links() }}
        </div>
    </div>
</x-app-layout>
