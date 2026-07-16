<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Hubungi Pengurus RT') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <p class="mb-4">Berikut adalah daftar kontak pengurus RT yang dapat Anda hubungi via WhatsApp untuk keperluan administrasi, pelaporan, atau pertanyaan seputar lingkungan RT.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($pengurus as $p)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col p-6">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="bg-indigo-100 text-indigo-600 rounded-full w-12 h-12 flex items-center justify-center font-bold text-xl">
                                {{ substr($p->fullname, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $p->fullname }}</h3>
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 uppercase">
                                    {{ $p->role->name ?? ($p->role_id == 1 ? 'Superadmin' : ($p->role_id == 2 ? 'Ketua RT' : 'Bendahara')) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-auto pt-4 border-t border-gray-100">
                            @if($p->no_hp)
                                @php
                                    // Format phone number to international standard (62)
                                    $formatted_phone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $p->no_hp));
                                @endphp
                                <a href="https://wa.me/{{ $formatted_phone }}" target="_blank" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.391.86s.274.066.376-.05.398-.462.531-.62.26-.13.419-.072c.159.058 1.005.474 1.177.56.173.087.289.129.332.202.043.073.043.423-.101.827z"></path></svg>
                                    Hubungi WhatsApp
                                </a>
                            @else
                                <div class="text-center text-sm text-gray-500 py-2">
                                    Nomor telepon tidak tersedia
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 bg-white p-8 rounded-xl shadow-sm">
                        Belum ada data pengurus yang dapat dihubungi.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
