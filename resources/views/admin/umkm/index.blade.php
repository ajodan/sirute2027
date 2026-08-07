<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-[#4B465C]">Verifikasi & Katalog UMKM Warga</h2>
                @if(in_array(auth()->user()->role_id, [3, 4]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-1">
                Kelola status publikasi dan verifikasi usaha UMKM milik warga terdaftar.
            </p>
        </div>

        @if(auth()->user()->role_id == 1)
        <!-- RT Filter for Superadmin -->
        <form method="GET" action="{{ route('admin.umkm.index') }}">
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
    <div class="mb-4 bg-[#28C76F]/10 border border-[#28C76F]/20 text-[#28C76F] px-4 py-3 rounded-xl text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-vuexy border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/80">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Pemilik</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Wilayah RT</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Usaha</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kontak WA</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100 text-xs">
                    @forelse ($umkms as $umkm)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-[#4B465C]">
                            {{ $umkm->user->fullname ?? $umkm->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="badge-vuexy-primary text-[10px]">
                                {{ $umkm->user->rt ?? $umkm->user->wargaDetail->rt ?? 'RT 01' }} / RW 13
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-[#4B465C]">
                            {{ $umkm->nama_usaha }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                            {{ $umkm->no_wa ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 inline-flex text-[10px] leading-4 font-semibold rounded-full uppercase
                                {{ in_array($umkm->status, ['aktif', 'disetujui']) ? 'bg-[#28C76F]/10 text-[#28C76F]' : ($umkm->status === 'pending' ? 'bg-[#FF9F43]/10 text-[#FF9F43]' : 'bg-[#EA5455]/10 text-[#EA5455]') }}">
                                {{ ucfirst($umkm->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right font-medium">
                            <form action="{{ route('admin.umkm.update', $umkm->id) }}" method="POST" class="inline-flex space-x-2">
                                @csrf
                                @method('PUT')
                                <select name="status" class="text-xs border-slate-200 rounded-lg focus:ring-[#7367F0]/20 focus:border-[#7367F0]" onchange="this.form.submit()">
                                    <option value="pending" {{ $umkm->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="aktif" {{ in_array($umkm->status, ['aktif', 'disetujui']) ? 'selected' : '' }}>Disetujui / Aktif</option>
                                    <option value="nonaktif" {{ $umkm->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada UMKM terdaftar di wilayah RT ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
