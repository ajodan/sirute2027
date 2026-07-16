<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight line-clamp-1">
                {{ __('Detail Kegiatan: ') }} {{ $kegiatan->nama_kegiatan }}
            </h2>
            <a href="{{ route('warga.kegiatan.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium whitespace-nowrap ml-4">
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
                
                <!-- Info Kegiatan -->
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-2xl font-bold mb-4">{{ $kegiatan->nama_kegiatan }}</h3>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                                <div class="flex items-center text-gray-700">
                                    <div class="bg-indigo-100 p-3 rounded-full mr-4">
                                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Tanggal</p>
                                        <p class="font-medium">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('l, d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center text-gray-700">
                                    <div class="bg-indigo-100 p-3 rounded-full mr-4">
                                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Waktu</p>
                                        <p class="font-medium">{{ $kegiatan->waktu ? \Carbon\Carbon::parse($kegiatan->waktu)->format('H:i') . ' WIB' : '-' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center text-gray-700">
                                    <div class="bg-indigo-100 p-3 rounded-full mr-4">
                                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Lokasi</p>
                                        <p class="font-medium">{{ $kegiatan->lokasi ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center text-gray-700">
                                    <div class="bg-indigo-100 p-3 rounded-full mr-4">
                                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Status</p>
                                        <p class="font-medium capitalize">{{ str_replace('_', ' ', $kegiatan->status) }}</p>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-6">
                            
                            <h4 class="font-bold text-lg mb-2">Deskripsi</h4>
                            <div class="text-gray-700 whitespace-pre-line leading-relaxed">
                                {{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi khusus.' }}
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h4 class="font-bold text-lg mb-4">Daftar Pendaftar ({{ $pesertas->count() }} Orang)</h4>
                            @if($pesertas->count() > 0)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach($pesertas as $peserta)
                                    <div class="flex items-center p-3 border rounded-lg {{ $peserta->user_id == auth()->id() ? 'bg-indigo-50 border-indigo-200' : 'bg-gray-50 border-gray-200' }}">
                                        <div class="flex-shrink-0 mr-3">
                                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                                                {{ substr($peserta->user->fullname ?? $peserta->user->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div>
                                            <p class="font-medium text-sm text-gray-900">{{ $peserta->user->fullname ?? $peserta->user->name }}</p>
                                            <p class="text-xs {{ $peserta->peran == 'panitia' ? 'text-indigo-600 font-bold' : 'text-gray-500' }}">
                                                {{ ucfirst($peserta->peran) }}
                                                @if($peserta->user_id == auth()->id())
                                                    (Anda)
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 italic">Jadilah yang pertama mendaftar untuk kegiatan ini.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Box RSVP -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg sticky top-6 border {{ $isRSVP ? 'border-green-300' : 'border-gray-200' }}">
                        <div class="p-6 text-center">
                            @if($kegiatan->status == 'selesai')
                                <div class="bg-gray-100 p-4 rounded-lg mb-4 text-gray-600">
                                    <svg class="w-12 h-12 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="font-bold text-lg">Kegiatan Telah Selesai</p>
                                    <p class="text-sm mt-1">Terima kasih atas partisipasi Anda.</p>
                                </div>
                            @elseif($isRSVP)
                                <div class="bg-green-50 p-4 rounded-lg mb-4 border border-green-200">
                                    <svg class="w-16 h-16 mx-auto text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <h3 class="font-bold text-lg text-green-800">Anda Terdaftar!</h3>
                                    <p class="text-sm text-green-700 mt-1 mb-4">Anda sudah terdaftar sebagai <b>{{ ucfirst($kegiatan->peserta()->where('user_id', auth()->id())->first()->peran) }}</b> di kegiatan ini.</p>
                                    
                                    <form action="{{ route('warga.kegiatan.rsvp.batal', $kegiatan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan kehadiran?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium underline">Batal Hadir</button>
                                    </form>
                                </div>
                            @else
                                <div class="bg-indigo-50 p-6 rounded-lg mb-4 border border-indigo-100">
                                    <svg class="w-12 h-12 mx-auto text-indigo-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <h3 class="font-bold text-lg text-gray-900 mb-4">Buku Tamu / Pendaftaran</h3>
                                    
                                    <form action="{{ route('warga.kegiatan.rsvp', $kegiatan->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-4 text-left">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Ikut Sebagai:</label>
                                            <select name="peran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                <option value="peserta">Peserta Umum</option>
                                                <option value="panitia">Panitia / Relawan</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition-colors duration-200">
                                            Konfirmasi Kehadiran
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
