<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Data Kartu Keluarga (KK)</h2>
                <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">
                    {{ in_array($roleId, [3, 5]) ? 'Wilayah: ' . ($userRt ?? 'RT 01') . ' / RW 13' : 'Seluruh Wilayah RT' }}
                </span>
            </div>
            <p class="text-gray-600 mt-1">Daftar Kepala Keluarga, status iuran kas, dan rincian anggota keluarga terdaftar.</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="mb-4 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form action="{{ route('admin.kartu-keluarga.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari Nomor KK, NIK, Nama Kepala Keluarga, atau No Rumah..." class="flex-1 rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            
            @if(in_array($roleId, [1, 2]))
            <select name="rt_filter" class="rounded-lg border-gray-300 text-sm font-semibold text-[#7367F0]">
                <option value="">Semua Wilayah RT</option>
                <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
            </select>
            @endif

            <select name="status_iuran" class="rounded-lg border-gray-300 text-sm">
                <option value="">Status Iuran (Semua)</option>
                <option value="lunas" {{ ($statusIuran ?? '') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="menunggak" {{ ($statusIuran ?? '') == 'menunggak' ? 'selected' : '' }}>Menunggak</option>
                <option value="belum_ada" {{ ($statusIuran ?? '') == 'belum_ada' ? 'selected' : '' }}>Belum Ada</option>
            </select>

            <select name="status_penduduk_id" class="rounded-lg border-gray-300 text-sm font-medium">
                <option value="">Status Penduduk (Semua)</option>
                @if(isset($statusPenduduks))
                    @foreach($statusPenduduks as $sp)
                        <option value="{{ $sp->id }}" {{ ($statusPendudukFilter ?? '') == $sp->id ? 'selected' : '' }}>
                            {{ $sp->nama }}
                        </option>
                    @endforeach
                @endif
            </select>

            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs font-bold">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nomor KK</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kepala Keluarga</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Penduduk</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">RT / RW</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Blok Rumah</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah Anggota</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Iuran</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($kartuKeluargas as $item)
                    <tr class="hover:bg-indigo-50/30 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.kartu-keluarga.show', $item->no_kk) }}" class="text-sm font-bold text-[#7367F0] hover:text-[#5e50ee] underline decoration-indigo-300 font-mono flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#7367F0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                {{ $item->no_kk }}
                            </a>
                            <div class="text-[11px] text-gray-400 mt-0.5">Klik nomor KK untuk lihat anggota</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="shrink-0">
                                    @if($item->photo && file_exists(public_path($item->photo)))
                                        <img src="{{ asset($item->photo) }}" alt="{{ $item->user->fullname ?? 'Kepala Keluarga' }}" class="w-9 h-9 rounded-full object-cover border border-indigo-200 shadow-sm warga-photo-zoom hover:scale-110 transition-transform cursor-pointer">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-[#7367F0] to-[#8F85F3] text-white flex items-center justify-center font-bold text-xs shadow-sm shrink-0">
                                            {{ strtoupper(substr($item->user->fullname ?? 'W', 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">{{ $item->user->fullname ?? 'Kepala Keluarga' }}</div>
                                    <div class="text-xs font-mono text-gray-500">NIK: {{ $item->nik ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $spNamaKK = $item->statusPenduduk?->nama ?? '-';
                                $spBadgeKK = match(true) {
                                    str_contains(strtolower($spNamaKK), 'tetap') => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    str_contains(strtolower($spNamaKK), 'kontrak') || str_contains(strtolower($spNamaKK), 'kost') => 'bg-amber-100 text-amber-800 border-amber-200',
                                    str_contains(strtolower($spNamaKK), 'pindah') => 'bg-red-100 text-red-800 border-red-200',
                                    str_contains(strtolower($spNamaKK), 'sementara') || str_contains(strtolower($spNamaKK), 'transit') => 'bg-blue-100 text-blue-800 border-blue-200',
                                    default => 'bg-gray-100 text-gray-800 border-gray-200',
                                };
                            @endphp
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full border {{ $spBadgeKK }}">
                                {{ $spNamaKK }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="badge-vuexy-primary text-[10px]">{{ $item->kartuKeluarga?->rt ?? $item->rt ?? $item->user?->rt ?? 'RT 01' }} / {{ $item->kartuKeluarga?->rw ?? $item->rw ?? 'RW 13' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">
                            No. {{ $item->kartuKeluarga->no_rumah ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-indigo-100 text-indigo-800">
                                {{ $memberCounts[$item->no_kk] ?? 1 }} Orang
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $paymentStat = $item->user->payment_status ?? 'belum_ada'; @endphp
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $paymentStat == 'lunas' ? 'bg-green-100 text-green-800' : ($paymentStat == 'menunggak' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }} uppercase">
                                {{ str_replace('_', ' ', $paymentStat) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.kartu-keluarga.show', $item->no_kk) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#7367F0] hover:bg-[#5e50ee] text-white rounded-lg text-xs font-bold transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                Lihat Anggota Keluarga
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @if($kartuKeluargas->isEmpty())
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data Kartu Keluarga terdaftar.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t">
            {{ $kartuKeluargas->appends(request()->query())->links() }}
        </div>
    </div>
</x-app-layout>
