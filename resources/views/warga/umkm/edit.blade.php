<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-soft-text leading-tight">
            {{ __('Edit Usaha (UMKM)') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/60 backdrop-blur-xl overflow-hidden shadow-glass hover:shadow-neumorph transition-all duration-300 sm:rounded-2xl border border-white/50">
                <div class="p-8">
                    
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50/50 backdrop-blur-sm border-l-4 border-red-500 p-4 rounded-r-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan pada isian Anda:</h3>
                                    <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('warga.umkm.update', $umkm->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-sm font-semibold text-soft-text mb-2">Nama Usaha <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" class="w-full rounded-xl border-white/50 bg-white/50 text-gray-800 focus:bg-white focus:border-soft-primary focus:ring-2 focus:ring-soft-primary/20 shadow-sm transition-all duration-200" required placeholder="Contoh: Kedai Kopi Pak RT">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-soft-text mb-2">Nomor WhatsApp</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">+62</span>
                                </div>
                                <input type="text" name="no_wa" value="{{ old('no_wa', $umkm->no_wa) }}" class="w-full pl-12 rounded-xl border-white/50 bg-white/50 text-gray-800 focus:bg-white focus:border-soft-primary focus:ring-2 focus:ring-soft-primary/20 shadow-sm transition-all duration-200" placeholder="81234567890">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Opsional, masukkan angka setelah 0 atau +62 (misal: 812...)</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-soft-text mb-2">Deskripsi Usaha</label>
                            <textarea name="deskripsi" rows="4" class="w-full rounded-xl border-white/50 bg-white/50 text-gray-800 focus:bg-white focus:border-soft-primary focus:ring-2 focus:ring-soft-primary/20 shadow-sm transition-all duration-200" placeholder="Ceritakan singkat tentang usaha Anda...">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-soft-text mb-2">Foto Produk / Usaha</label>
                            @if($umkm->foto)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $umkm->foto) }}" alt="Foto Usaha" class="h-32 object-cover rounded-xl shadow-sm border border-white/50">
                                </div>
                            @endif
                            <input type="file" name="foto" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-soft-primary/10 file:text-soft-primary hover:file:bg-soft-primary/20 transition-all cursor-pointer bg-white/50 border border-white/50 rounded-xl shadow-sm">
                            <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah foto. Maksimal 2MB.</p>
                        </div>
                        
                        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200/50">
                            <a href="{{ route('warga.umkm.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-all duration-200">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-soft-primary to-blue-500 hover:from-soft-primaryHover hover:to-blue-600 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-soft-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
