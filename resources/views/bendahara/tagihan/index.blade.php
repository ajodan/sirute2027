<x-app-layout>
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Generate Tagihan Massal</h2>
            <p class="text-gray-600">Pembuatan tagihan iuran wajib otomatis untuk semua warga aktif.</p>
        </div>
        <button onclick="document.getElementById('modal-generate').classList.remove('hidden')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
            Generate Tagihan
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b bg-gray-50 font-semibold">Data Tagihan Keseluruhan</div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Warga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Iuran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nominal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($tagihans as $tagihan)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                        {{ date('F', mktime(0, 0, 0, $tagihan->periode->bulan, 10)) }} {{ $tagihan->periode->tahun }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $tagihan->user->fullname ?? 'Unknown' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $tagihan->jenisIuran->nama_iuran ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                        Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($tagihan->status == 'lunas')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 uppercase">Lunas</span>
                        @elseif($tagihan->status == 'menunggu_verifikasi')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 uppercase">Menunggu Verifikasi</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 uppercase">Belum Dibayar</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                @if($tagihans->isEmpty())
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data tagihan.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="p-4 border-t">
            {{ $tagihans->links() }}
        </div>
    </div>

    <!-- Modal Generate -->
    <div id="modal-generate" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-bold text-gray-900">Generate Tagihan Wajib</h3>
                <p class="text-sm text-gray-500 mt-2">Pilih periode aktif, warga, dan jenis iuran untuk digenerate.</p>
                <form class="mt-4 text-left" action="{{ route('bendahara.tagihan.generate') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Pilih Periode</label>
                        <select name="periode_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $p->status == 'tutup' ? 'disabled' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $p->bulan, 10)) }} {{ $p->tahun }} {{ $p->status == 'tutup' ? '(Tutup)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Pilih Warga</label>
                        <select name="user_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="all">Semua Warga Aktif</option>
                            @foreach($wargas as $w)
                                <option value="{{ $w->id }}">{{ $w->fullname }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Pilih Jenis Iuran</label>
                        <select name="jenis_iuran_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="all">Semua Jenis Iuran</option>
                            @foreach($jenisIurans as $j)
                                <option value="{{ $j->id }}">{{ $j->nama_iuran }} (Rp {{ number_format($j->nominal, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modal-generate').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Generate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
