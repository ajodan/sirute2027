<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
            <div>
                <h2 class="font-bold text-xl text-[#4B465C] leading-tight">
                    {{ __('Edit Berita') }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Perbarui konten, kategori, gambar, atau status publikasi berita.
                </p>
            </div>
            <a href="{{ route('admin.berita.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl border border-slate-200/70 shadow-vuexy-sm p-6">
        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                    Judul Berita <span class="text-[#EA5455]">*</span>
                </label>
                <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}" required
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                @error('judul') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Kategori <span class="text-[#EA5455]">*</span>
                    </label>
                    <select name="kategori" required class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $berita->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Tanggal Publish <span class="text-[#EA5455]">*</span>
                    </label>
                    <input type="date" name="tanggal_publish"
                           value="{{ old('tanggal_publish', $berita->tanggal_publish ? $berita->tanggal_publish->format('Y-m-d') : date('Y-m-d')) }}"
                           required class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    @error('tanggal_publish') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Status <span class="text-[#EA5455]">*</span>
                    </label>
                    <select name="status" required class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                        <option value="published" {{ old('status', $berita->status) === 'published' ? 'selected' : '' }}>Published (Tampil di Frontend)</option>
                        <option value="draft" {{ old('status', $berita->status) === 'draft' ? 'selected' : '' }}>Draft (Disimpan Sementara)</option>
                    </select>
                    @error('status') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Wilayah Target
                    </label>
                    @if(auth()->user()->role_id == 3)
                        <input type="text" value="{{ $berita->rt_target ?? $userRt }}" disabled
                               class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm text-slate-500">
                    @else
                        <select name="rt_target" class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                            @foreach($rtOptions as $rtOpt)
                                <option value="{{ $rtOpt }}" {{ old('rt_target', $berita->rt_target) === $rtOpt ? 'selected' : '' }}>{{ $rtOpt }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                    Gambar Thumbnail
                </label>
                @if($berita->gambar)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}"
                             class="h-36 rounded-xl object-cover border border-slate-200 shadow-sm">
                    </div>
                @endif
                <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#7367F0]/10 file:text-[#7367F0] hover:file:bg-[#7367F0]/20">
                <p class="text-[11px] text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengganti gambar. Maksimal 2 MB.</p>
                @error('gambar') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                    Ringkasan Singkat
                </label>
                <textarea name="ringkasan" rows="2"
                          class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
                @error('ringkasan') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                    Isi Berita Lengkap <span class="text-[#EA5455]">*</span>
                </label>
                <textarea name="konten" rows="10" required
                          class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">{{ old('konten', $berita->konten) }}</textarea>
                @error('konten') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.berita.index') }}"
                   class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#7367F0] hover:bg-[#675DD8] text-white text-xs font-semibold shadow-md shadow-[#7367F0]/25 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
