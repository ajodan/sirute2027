<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Petugas Ronda: ') }} {{ \Carbon\Carbon::parse($ronda->tanggal)->format('l, d M Y') }}
            </h2>
            <a href="{{ route(auth()->user()->role_id == 4 ? 'warga.ronda.index' : 'admin.ronda.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif
            @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @if(auth()->user()->role_id != 4)
                <!-- Tambah Petugas -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="font-bold text-lg mb-4">Tambah Petugas Warga</h3>
                            <form action="{{ route('admin.ronda.petugas.store', $ronda->id) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Warga</label>
                                    <select name="user_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                        <option value="">-- Pilih Warga --</option>
                                        @foreach($wargas as $warga)
                                            <option value="{{ $warga->id }}">{{ $warga->fullname ?? $warga->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline text-sm">
                                    Tambahkan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Daftar Petugas -->
                <div class="md:col-span-{{ auth()->user()->role_id == 4 ? '3' : '2' }}">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="font-bold text-lg mb-4">Daftar Petugas Jaga</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Warga</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kehadiran</th>
                                            @if(auth()->user()->role_id != 4)
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Hapus</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse ($petugas as $p)
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $p->user->fullname ?? $p->user->name }}
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                @if(auth()->user()->role_id != 4)
                                                <form action="{{ route('admin.ronda.petugas.update', $p->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="status_kehadiran" class="text-sm rounded border-gray-300 {{ $p->status_kehadiran == 'hadir' ? 'text-green-600' : ($p->status_kehadiran == 'absen' ? 'text-red-600' : 'text-gray-600') }}" onchange="this.form.submit()">
                                                        <option value="" {{ is_null($p->status_kehadiran) ? 'selected' : '' }}>- Belum Absen -</option>
                                                        <option value="hadir" {{ $p->status_kehadiran == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                                        <option value="izin" {{ $p->status_kehadiran == 'izin' ? 'selected' : '' }}>Izin</option>
                                                        <option value="absen" {{ $p->status_kehadiran == 'absen' ? 'selected' : '' }}>Absen (Alpa)</option>
                                                    </select>
                                                </form>
                                                @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 uppercase">
                                                    {{ $p->status_kehadiran ?? 'Belum Absen' }}
                                                </span>
                                                @endif
                                            </td>
                                            @if(auth()->user()->role_id != 4)
                                            <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <form action="{{ route('admin.ronda.petugas.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus petugas ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </td>
                                            @endif
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada petugas dijadwalkan.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
