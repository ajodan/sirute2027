<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Pembayaran Kas Warga</h2>
                @if(in_array(auth()->user()->role_id, [3, 5]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Input pembayaran manual dan verifikasi iuran kas warga.</p>
        </div>

        <div class="flex items-center gap-3">
            @if(in_array(auth()->user()->role_id, [1, 2]))
            <!-- RT Filter for Bendahara RW & Superadmin -->
            <form method="GET" action="{{ route('bendahara.pembayaran.index') }}">
                <select name="rt_filter" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-xs font-semibold text-[#7367F0] focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    <option value="">Wilayah RT (Semua RT)</option>
                    <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                    <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                    <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                    <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
                </select>
            </form>
            @endif

            <button onclick="document.getElementById('modal-add').classList.remove('hidden')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition text-xs font-bold">
                + Input Pembayaran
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
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Warga</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Wilayah RT</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tagihan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Metode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pembayarans as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $item->user->fullname }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge-vuexy-primary text-[10px]">{{ $item->user->rt ?? $item->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $item->tagihan->jenisIuran->nama_iuran ?? '-' }}<br>
                        <span class="text-xs text-gray-500">{{ date('F Y', mktime(0, 0, 0, $item->tagihan->periode->bulan, 10)) }} - <strong class="text-emerald-600">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</strong></span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 uppercase font-semibold">{{ $item->metode_pembayaran }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($item->status == 'disetujui')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 uppercase">Disetujui</span>
                        @elseif($item->status == 'pending')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 uppercase">Menunggu Verifikasi</span>
                        @else
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 uppercase">Ditolak</span>
                        @endif
                        @if($item->bukti_file)
                            <div class="mt-1">
                                <a href="{{ Storage::url($item->bukti_file) }}" target="_blank" class="text-xs text-indigo-600 hover:text-indigo-900 underline font-semibold">Lihat Bukti</a>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                        @if($item->status == 'pending')
                            <form action="{{ route('bendahara.pembayaran.approve', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Setujui pembayaran ini?')">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900 font-bold">Approve</button>
                            </form>
                            <form action="{{ route('bendahara.pembayaran.reject', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Tolak pembayaran ini?')">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Tolak</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
                @if($pembayarans->isEmpty())
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data pembayaran di wilayah RT ini.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="p-4 border-t">
            {{ $pembayarans->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Modal Input Pembayaran -->
    <div id="modal-add" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-bold text-gray-900">Input Pembayaran Manual</h3>
                <form class="mt-4 text-left" action="{{ route('bendahara.pembayaran.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Tagihan (Belum Dibayar)</label>
                        <select name="tagihan_id" required class="w-full rounded-lg border-gray-300 text-xs">
                            <option value="">-- Pilih Tagihan --</option>
                            @foreach($tagihans as $t)
                                <option value="{{ $t->id }}">
                                    {{ $t->user->fullname ?? '' }} ({{ $t->user->rt ?? $t->user->wargaDetail->rt ?? 'RT 01' }}) - {{ $t->jenisIuran->nama_iuran ?? '' }} (Rp {{ number_format($t->nominal, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Metode Pembayaran</label>
                        <select name="metode_pembayaran" required class="w-full rounded-lg border-gray-300 text-xs">
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan</label>
                        <textarea name="keterangan" rows="2" class="w-full rounded-lg border-gray-300 text-xs"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold hover:bg-indigo-700">Simpan Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
