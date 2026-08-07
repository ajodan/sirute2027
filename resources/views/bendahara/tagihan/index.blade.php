<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Generate Tagihan Massal</h2>
                @if(in_array(auth()->user()->role_id, [3, 5]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Pembuatan tagihan iuran wajib otomatis untuk warga aktif.</p>
        </div>

        <div class="flex items-center gap-3">
            @if(in_array(auth()->user()->role_id, [1, 2]))
            <!-- RT Filter for Bendahara RW & Superadmin -->
            <form method="GET" action="{{ route('bendahara.tagihan.index') }}">
                <select name="rt_filter" onchange="this.form.submit()" class="rounded-lg border-slate-200 text-xs font-semibold text-[#7367F0] focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    <option value="">Wilayah RT (Semua RT)</option>
                    <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                    <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                    <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                    <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
                </select>
            </form>
            @endif

            <button onclick="document.getElementById('modal-generate').classList.remove('hidden')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition text-xs font-bold">
                + Generate Tagihan
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-700 rounded-lg text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b bg-gray-50 font-semibold text-sm">Data Tagihan Warga</div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Warga</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Wilayah RT</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis Iuran</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nominal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($tagihans as $tagihan)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                        {{ date('F', mktime(0, 0, 0, $tagihan->periode->bulan, 10)) }} {{ $tagihan->periode->tahun }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        {{ $tagihan->user->fullname ?? 'Unknown' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge-vuexy-primary text-[10px]">{{ $tagihan->user->rt ?? $tagihan->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $tagihan->jenisIuran->nama_iuran ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-600 font-bold">
                        Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($tagihan->status == 'lunas')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 uppercase">Lunas</span>
                        @elseif($tagihan->status == 'menunggu_verifikasi')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 uppercase">Menunggu Verifikasi</span>
                        @else
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 uppercase">Belum Dibayar</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                @if($tagihans->isEmpty())
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data tagihan di wilayah RT ini.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="p-4 border-t">
            {{ $tagihans->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Modal Generate -->
    <div id="modal-generate" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-bold text-gray-900">Generate Tagihan Wajib</h3>
                <p class="text-xs text-gray-500 mt-1">Pilih periode aktif, warga, dan jenis iuran untuk digenerate.</p>
                <form class="mt-4 text-left" action="{{ route('bendahara.tagihan.generate') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Periode</label>
                        <select name="periode_id" required class="w-full rounded-lg border-gray-300 text-xs">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $p->status == 'tutup' ? 'disabled' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $p->bulan, 10)) }} {{ $p->tahun }} {{ $p->status == 'tutup' ? '(Tutup)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Warga</label>
                        <select name="user_id" required class="w-full rounded-lg border-gray-300 text-xs">
                            <option value="all">Semua Warga Aktif {{ in_array(auth()->user()->role_id, [3, 5]) ? '('.($userRt ?? 'RT 01').')' : '' }}</option>
                            @foreach($wargas as $w)
                                <option value="{{ $w->id }}">{{ $w->fullname }} ({{ $w->rt ?? $w->wargaDetail->rt ?? 'RT 01' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Jenis Iuran</label>
                        <select name="jenis_iuran_id" required class="w-full rounded-lg border-gray-300 text-xs">
                            <option value="all">Semua Jenis Iuran</option>
                            @foreach($jenisIurans as $j)
                                <option value="{{ $j->id }}">{{ $j->nama_iuran }} (Rp {{ number_format($j->nominal, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modal-generate').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold hover:bg-indigo-700">Generate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
