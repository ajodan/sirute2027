<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Verifikasi Penarikan Saldo Bank Sampah</h2>
                @if(in_array(auth()->user()->role_id, [3, 4]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Verifikasi penarikan saldo hasil setoran sampah warga.</p>
        </div>

        @if(auth()->user()->role_id == 1)
        <!-- RT Filter for Superadmin -->
        <form method="GET" action="{{ route('admin.penarikan.index') }}">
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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Warga</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Wilayah RT</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal Request</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nominal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Catatan</th>
                    @if(auth()->user()->role_id != 3)
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($penarikans as $penarikan)
                <tr x-data="{ openReview: false }">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $penarikan->user->fullname ?? $penarikan->user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge-vuexy-primary text-[10px]">{{ $penarikan->user->rt ?? $penarikan->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($penarikan->created_at)->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">Rp {{ number_format($penarikan->nominal, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($penarikan->status == 'pending')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 uppercase">Pending</span>
                        @elseif($penarikan->status == 'disetujui')
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 uppercase">Disetujui</span>
                        @else
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 uppercase">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $penarikan->catatan ?? '-' }}</td>
                    @if(auth()->user()->role_id != 3)
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        @if($penarikan->status == 'pending')
                        <button @click="openReview = true" class="text-indigo-600 hover:text-indigo-900 font-semibold">Review</button>
                        @endif

                        <!-- Modal Review -->
                        <div x-show="openReview" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                <div x-show="openReview" @click="openReview = false" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                <div x-show="openReview" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                    <form action="{{ route('admin.penarikan.update', $penarikan->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4 border-b pb-2">Verifikasi Penarikan Saldo</h3>
                                            
                                            <div class="mb-4 grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg">
                                                <div>
                                                    <p class="text-xs text-gray-500 uppercase">Warga</p>
                                                    <p class="font-semibold text-gray-900">{{ $penarikan->user->fullname ?? $penarikan->user->name }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-gray-500 uppercase">Nominal</p>
                                                    <p class="font-bold text-indigo-600 text-lg">Rp {{ number_format($penarikan->nominal, 0, ',', '.') }}</p>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Verifikasi</label>
                                                <select name="status" class="w-full bg-white border border-gray-300 rounded-lg text-gray-900 text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                                    <option value="pending" {{ $penarikan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="disetujui" {{ $penarikan->status == 'disetujui' ? 'selected' : '' }}>Setujui (Serahkan Uang)</option>
                                                    <option value="ditolak" {{ $penarikan->status == 'ditolak' ? 'selected' : '' }}>Tolak</option>
                                                </select>
                                            </div>
                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                                                <textarea name="catatan" class="w-full bg-white border border-gray-300 rounded-lg text-gray-900 text-sm focus:ring-indigo-500 focus:border-indigo-500" rows="2" placeholder="Catatan penolakan atau keterangan...">{{ $penarikan->catatan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse bg-gray-50 border-t border-gray-200">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                Simpan Status
                                            </button>
                                            <button type="button" @click="openReview = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Belum ada permintaan penarikan di wilayah RT ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
