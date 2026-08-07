<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Koperasi Simpan Pinjam Warga</h2>
                @if(in_array(auth()->user()->role_id, [3, 4]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Kelola simpanan, pengajuan pinjaman, dan cicilan koperasi warga.</p>
        </div>

        @if(auth()->user()->role_id == 1)
        <!-- RT Filter for Superadmin -->
        <form method="GET" action="{{ route('admin.koperasi.index') }}">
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
    <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <div class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Data Anggota & Input Simpanan -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Anggota & Simpanan</h3>
                    <div class="mb-6 border-b pb-4">
                        <h4 class="font-semibold mb-2 text-sm text-[#7367F0]">Input Simpanan</h4>
                        <form action="{{ route('admin.koperasi.simpanan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Anggota</label>
                                <select name="anggota_id" class="border-gray-300 rounded-lg w-full py-2 px-3 text-xs text-gray-700" required>
                                    <option value="">-- Pilih Anggota --</option>
                                    @foreach($anggotas as $anggota)
                                        <option value="{{ $anggota->id }}">{{ $anggota->user->fullname ?? $anggota->user->name }} ({{ $anggota->user->rt ?? $anggota->user->wargaDetail->rt ?? 'RT 01' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Simpanan</label>
                                <select name="jenis" class="border-gray-300 rounded-lg w-full py-2 px-3 text-xs text-gray-700" required>
                                    <option value="pokok">Pokok</option>
                                    <option value="wajib">Wajib</option>
                                    <option value="sukarela">Sukarela</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Jumlah (Rp)</label>
                                <input type="number" name="jumlah" min="1000" class="border-gray-300 rounded-lg w-full py-2 px-3 text-xs text-gray-700" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal</label>
                                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="border-gray-300 rounded-lg w-full py-2 px-3 text-xs text-gray-700" required>
                            </div>
                            <div class="md:col-span-2">
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition">
                                    Catat Simpanan
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Wilayah</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Saldo Simpanan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($anggotas as $anggota)
                                <tr>
                                    <td class="px-4 py-2 whitespace-nowrap text-xs font-medium text-gray-900">{{ $anggota->user->fullname ?? $anggota->user->name }}</td>
                                    <td class="px-4 py-2 whitespace-nowrap text-xs">
                                        <span class="badge-vuexy-primary text-[10px]">{{ $anggota->user->rt ?? $anggota->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-xs text-gray-900 font-bold">Rp {{ number_format($anggota->saldo_simpanan, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-xs text-gray-500 text-center">Belum ada anggota koperasi di RT ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Pengajuan Pinjaman -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 border-b pb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <h3 class="text-base font-bold">Bunga Pinjaman (Flat)</h3>
                        <form action="{{ route('admin.koperasi.bunga.update') }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="number" step="0.1" min="0" max="100" name="bunga_persen" value="{{ $bunga_persen }}" class="border-gray-300 rounded-lg py-1.5 px-3 text-xs text-gray-700 w-20" required>
                            <span class="text-xs font-semibold text-gray-700">% / bln</span>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1.5 px-3 rounded-lg text-xs">Simpan</button>
                        </form>
                    </div>
                    <h3 class="text-base font-bold mb-4">Pengajuan Pinjaman</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Tenor & Bunga</th>
                                    <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pinjamans as $pinjaman)
                                <tr>
                                    <td class="px-4 py-2 text-xs font-medium text-gray-900">
                                        {{ $pinjaman->anggota->user->fullname ?? $pinjaman->anggota->user->name }}
                                        <div class="text-[10px] text-gray-400">{{ $pinjaman->anggota->user->rt ?? $pinjaman->anggota->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</div>
                                    </td>
                                    <td class="px-4 py-2 text-xs text-gray-900 font-bold">Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-xs text-gray-500">
                                        {{ $pinjaman->tenor_bulan }} bln ({{ $pinjaman->bunga_persen }}%)
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-xs text-right">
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
                                            <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-semibold rounded-full uppercase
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
                                    <td colspan="4" class="px-4 py-2 text-xs text-gray-500 text-center">Belum ada pengajuan pinjaman di RT ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Cicilan Warga -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
            <div class="p-6 text-gray-900">
                <h3 class="text-base font-bold mb-4">Verifikasi Pembayaran Cicilan</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Warga / Pinjaman</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">RT</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pembayaran</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Nominal</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Bukti</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($cicilans as $cicilan)
                            <tr>
                                <td class="px-4 py-2 text-xs font-medium text-gray-900">
                                    {{ $cicilan->pinjaman->anggota->user->fullname ?? $cicilan->pinjaman->anggota->user->name }}
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-xs">
                                    <span class="badge-vuexy-primary text-[10px]">{{ $cicilan->pinjaman->anggota->user->rt ?? $cicilan->pinjaman->anggota->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                                </td>
                                <td class="px-4 py-2 text-xs text-gray-500">{{ \Carbon\Carbon::parse($cicilan->tanggal_pembayaran)->format('d M Y') }}</td>
                                <td class="px-4 py-2 text-xs text-gray-900 font-bold text-green-600">Rp {{ number_format($cicilan->nominal, 0, ',', '.') }}</td>
                                <td class="px-4 py-2 text-xs">
                                    @if($cicilan->bukti_pembayaran)
                                        <a href="{{ asset('storage/' . $cicilan->bukti_pembayaran) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 font-medium">Lihat Bukti</a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-xs text-right" x-data="{ openReject: false }">
                                    @if($cicilan->status == 'pending')
                                        <form action="{{ route('admin.koperasi.cicilan.update', $cicilan->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold hover:bg-green-200" onclick="return confirm('Verifikasi pembayaran ini valid?')">Setujui</button>
                                        </form>
                                        
                                        <button @click="openReject = !openReject" type="button" class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold hover:bg-red-200 ml-1">Tolak</button>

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
                                        <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-semibold rounded-full uppercase
                                            {{ $cicilan->status == 'disetujui' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($cicilan->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-3 text-xs text-gray-500 text-center">Belum ada pembayaran cicilan di RT ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
