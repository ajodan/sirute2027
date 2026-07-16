<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Koperasi RT - Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Data Anggota & Input Simpanan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold mb-4">Daftar Anggota & Simpanan</h3>
                        <div class="mb-6 border-b pb-4">
                            <h4 class="font-semibold mb-2">Input Simpanan</h4>
                            <form action="{{ route('admin.koperasi.simpanan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Anggota</label>
                                    <select name="anggota_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-sm text-gray-700" required>
                                        <option value="">-- Pilih --</option>
                                        @foreach($anggotas as $anggota)
                                            <option value="{{ $anggota->id }}">{{ $anggota->user->fullname ?? $anggota->user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Simpanan</label>
                                    <select name="jenis" class="shadow appearance-none border rounded w-full py-2 px-3 text-sm text-gray-700" required>
                                        <option value="pokok">Pokok</option>
                                        <option value="wajib">Wajib</option>
                                        <option value="sukarela">Sukarela</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Jumlah (Rp)</label>
                                    <input type="number" name="jumlah" min="1000" class="shadow appearance-none border rounded w-full py-2 px-3 text-sm text-gray-700" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal</label>
                                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-sm text-gray-700" required>
                                </div>
                                <div class="md:col-span-2">
                                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        Catat Simpanan
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tgl Gabung</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Saldo Simpanan</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($anggotas as $anggota)
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $anggota->user->fullname ?? $anggota->user->name }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($anggota->tanggal_bergabung)->format('d M Y') }}</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 font-bold">Rp {{ number_format($anggota->saldo_simpanan, 0, ',', '.') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-2 text-sm text-gray-500 text-center">Belum ada anggota koperasi.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pengajuan Pinjaman -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-6 border-b pb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <h3 class="text-lg font-bold">Bunga Pinjaman (Flat)</h3>
                            <form action="{{ route('admin.koperasi.bunga.update') }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <input type="number" step="0.1" min="0" max="100" name="bunga_persen" value="{{ $bunga_persen }}" class="shadow appearance-none border rounded py-2 px-3 text-sm text-gray-700 w-24" required>
                                <span class="text-sm font-semibold text-gray-700 mr-2">% / bln</span>
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm shadow-md">Simpan Bunga</button>
                            </form>
                        </div>
                        <h3 class="text-lg font-bold mb-4">Pengajuan Pinjaman</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tenor & Bunga</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($pinjamans as $pinjaman)
                                    <tr>
                                        <td class="px-4 py-2 text-sm font-medium text-gray-900">
                                            {{ $pinjaman->anggota->user->fullname ?? $pinjaman->anggota->user->name }}<br>
                                            <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($pinjaman->tanggal_pengajuan)->format('d M Y') }}</span>
                                        </td>
                                        <td class="px-4 py-2 text-sm text-gray-900 font-bold">Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">
                                            {{ $pinjaman->tenor_bulan }} bln<br>
                                            <span class="text-xs">{{ $pinjaman->bunga_persen }}% flat</span>
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            @if($pinjaman->status == 'pending')
                                                <form action="{{ route('admin.koperasi.pinjaman.update', $pinjaman->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="disetujui">
                                                    <button type="submit" class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold hover:bg-green-200" onclick="return confirm('Setujui pinjaman ini?')">Setujui</button>
                                                </form>
                                                <form action="{{ route('admin.koperasi.pinjaman.update', $pinjaman->id) }}" method="POST" class="inline-block ml-1">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="ditolak">
                                                    <button type="submit" class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold hover:bg-red-200" onclick="return confirm('Tolak pinjaman ini?')">Tolak</button>
                                                </form>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $pinjaman->status == 'disetujui' ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ $pinjaman->status == 'lunas' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $pinjaman->status == 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                                                    {{ ucfirst($pinjaman->status) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-2 text-sm text-gray-500 text-center">Belum ada pengajuan pinjaman.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Daftar Cicilan Warga -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Verifikasi Pembayaran Cicilan</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Warga / Pinjaman</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pembayaran</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nominal</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Bukti</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($cicilans as $cicilan)
                                <tr>
                                    <td class="px-4 py-2 text-sm font-medium text-gray-900">
                                        {{ $cicilan->pinjaman->anggota->user->fullname ?? $cicilan->pinjaman->anggota->user->name }}
                                        <div class="text-xs text-gray-500 font-normal">Sisa: Rp {{ number_format($cicilan->pinjaman->sisa_pinjaman(), 0, ',', '.') }}</div>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ \Carbon\Carbon::parse($cicilan->tanggal_pembayaran)->format('d M Y') }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900 font-bold text-green-600">Rp {{ number_format($cicilan->nominal, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        @if($cicilan->bukti_pembayaran)
                                            <a href="{{ asset('storage/' . $cicilan->bukti_pembayaran) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 text-xs font-medium">Lihat Bukti</a>
                                        @else
                                            <span class="text-gray-400 text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm" x-data="{ openReject: false }">
                                        @if($cicilan->status == 'pending')
                                            <form action="{{ route('admin.koperasi.cicilan.update', $cicilan->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="disetujui">
                                                <button type="submit" class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold hover:bg-green-200" onclick="return confirm('Verifikasi pembayaran ini valid?')">Setujui</button>
                                            </form>
                                            
                                            <!-- Tombol Tolak membuka mini-form (Alpine) -->
                                            <button @click="openReject = !openReject" type="button" class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold hover:bg-red-200 ml-1">Tolak</button>

                                            <!-- Form Tolak tersembunyi -->
                                            <div x-show="openReject" class="mt-2 p-2 border rounded bg-red-50 relative z-10" style="display: none; min-width: 200px;">
                                                <form action="{{ route('admin.koperasi.cicilan.update', $cicilan->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="ditolak">
                                                    <textarea name="catatan_admin" class="w-full text-xs p-1 border rounded mb-1" placeholder="Alasan penolakan..." required></textarea>
                                                    <div class="flex justify-end gap-1">
                                                        <button type="button" @click="openReject = false" class="px-2 py-1 text-xs bg-gray-200 rounded">Batal</button>
                                                        <button type="submit" class="px-2 py-1 text-xs bg-red-600 text-white rounded font-bold">Kirim Penolakan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $cicilan->status == 'disetujui' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($cicilan->status) }}
                                            </span>
                                            @if($cicilan->catatan_admin)
                                                <div class="text-xs text-red-600 mt-1 max-w-[150px] truncate" title="{{ $cicilan->catatan_admin }}">{{ $cicilan->catatan_admin }}</div>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-3 text-sm text-gray-500 text-center">Belum ada pembayaran cicilan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
