<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Direktori UMKM Warga') }}
            </h2>
            <form action="{{ route('umkm-directory.index') }}" method="GET" class="flex">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari usaha..." class="rounded-l-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-r-md hover:bg-indigo-700 text-sm font-medium">Cari</button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($umkms as $umkm)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
                        @if($umkm->foto)
                            <img src="{{ asset('storage/' . $umkm->foto) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-indigo-100 flex items-center justify-center text-indigo-300">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                        @endif
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $umkm->nama_usaha }}</h3>
                            <p class="text-sm text-gray-500 mb-3 flex-1">{{ Str::limit($umkm->deskripsi, 80) }}</p>
                            
                            <div class="mt-auto pt-4 border-t border-gray-100">
                                <p class="text-xs text-gray-500 mb-2">Oleh: {{ $umkm->user->fullname ?? $umkm->user->name }}</p>
                                @if($umkm->no_wa)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $umkm->no_wa) }}" target="_blank" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.391.86s.274.066.376-.05.398-.462.531-.62.26-.13.419-.072c.159.058 1.005.474 1.177.56.173.087.289.129.332.202.043.073.043.423-.101.827z"></path></svg>
                                        Hubungi Penjual
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-6 rounded-lg shadow-sm text-center text-gray-500">
                        <p>Belum ada UMKM yang terdaftar atau aktif saat ini.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-6">
                {{ $umkms->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
