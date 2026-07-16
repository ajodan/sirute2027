<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kegiatan RT (RSVP)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($kegiatans as $kegiatan)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col h-full border border-gray-100">
                    <div class="p-6 flex-grow">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-lg font-bold text-gray-900 line-clamp-2">{{ $kegiatan->nama_kegiatan }}</h3>
                            @if($kegiatan->status == 'akan_datang')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Akan Datang</span>
                            @elseif($kegiatan->status == 'berlangsung')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Berlangsung</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Selesai</span>
                            @endif
                        </div>
                        <div class="text-sm text-gray-600 mb-4 space-y-2">
                            <p class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}
                                @if($kegiatan->waktu)
                                     - {{ \Carbon\Carbon::parse($kegiatan->waktu)->format('H:i') }}
                                @endif
                            </p>
                            <p class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $kegiatan->lokasi ?? 'Lokasi menyusul' }}
                            </p>
                            <p class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                {{ $kegiatan->peserta()->count() }} Pendaftar
                            </p>
                        </div>
                        <p class="text-sm text-gray-500 line-clamp-3">
                            {{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi' }}
                        </p>
                    </div>
                    <div class="p-4 border-t border-gray-100 bg-gray-50 rounded-b-lg">
                        <a href="{{ route('warga.kegiatan.show', $kegiatan->id) }}" class="w-full inline-block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition-colors duration-200">
                            Lihat Detail & RSVP
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500">
                    Tidak ada jadwal kegiatan yang tersedia saat ini.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
