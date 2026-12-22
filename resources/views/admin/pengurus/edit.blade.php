<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
            <div>
                <h2 class="font-bold text-xl text-[#4B465C] leading-tight">
                    {{ __('Edit Pengurus RW / RT') }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Perbarui relasi warga, profil, jabatan, foto, atau status aktif pengurus.
                </p>
            </div>
            <a href="{{ route('admin.pengurus.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl border border-slate-200/70 shadow-vuexy-sm p-6"
         x-data="{
            tingkat: '{{ old('tingkat', $pengurus->tingkat) }}',
            wargaSearch: '',
            selectedUserId: '{{ old('user_id', $pengurus->user_id ?? '') }}',
            namaPengurus: '{{ old('nama', $pengurus->nama) }}',
            kontakPengurus: '{{ old('kontak', $pengurus->kontak) }}',
            wargas: @js($wargas),
            get filteredWargas() {
                const q = this.wargaSearch.toLowerCase().trim();
                if (!q) return this.wargas;
                return this.wargas.filter(w =>
                    (w.fullname && w.fullname.toLowerCase().includes(q)) ||
                    (w.nik && w.nik.toLowerCase().includes(q)) ||
                    (w.rt && w.rt.toLowerCase().includes(q))
                );
            },
            onSelectWarga() {
                const found = this.wargas.find(w => String(w.id) === String(this.selectedUserId));
                if (found) {
                    this.namaPengurus = found.fullname;
                    if (found.no_hp) {
                        this.kontakPengurus = found.no_hp;
                    }
                }
            }
         }">
        <form action="{{ route('admin.pengurus.update', $pengurus->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Tingkat Pengurus <span class="text-[#EA5455]">*</span>
                    </label>
                    @if(auth()->user()->role_id == 3)
                        <input type="hidden" name="tingkat" value="RT">
                        <input type="text" value="RT" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm text-slate-500">
                    @else
                        <select name="tingkat" x-model="tingkat" required
                                class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                            <option value="RW">Pengurus {{ $rwName }}</option>
                            <option value="RT">Pengurus RT</option>
                        </select>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Wilayah <span class="text-[#EA5455]">*</span>
                    </label>
                    @if(auth()->user()->role_id == 3)
                        <input type="hidden" name="wilayah" value="{{ $userRt }}">
                        <input type="text" value="{{ $userRt }}" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm text-slate-500">
                    @else
                        <template x-if="tingkat === 'RW'">
                            <input type="text" name="wilayah" value="{{ $rwName }}" readonly
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm text-slate-600 font-semibold">
                        </template>
                        <template x-if="tingkat === 'RT'">
                            <select name="wilayah" required class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                                @foreach($activeRts as $rt)
                                    <option value="{{ $rt }}" {{ old('wilayah', $pengurus->wilayah) === $rt ? 'selected' : '' }}>{{ $rt }}</option>
                                @endforeach
                            </select>
                        </template>
                    @endif
                    @error('wilayah') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Kategori Peran <span class="text-[#EA5455]">*</span>
                    </label>
                    <select name="role_key" required class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                        @foreach($roleKeys as $key => $label)
                            <option value="{{ $key }}" {{ old('role_key', $pengurus->role_key) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Pilih Warga (Relasi Data Warga) -->
            <div class="p-4 rounded-xl bg-[#F8F7FA] border border-slate-200/80 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider">
                        Relasi Data Warga
                    </label>
                    <div class="relative w-full sm:w-64">
                        <input type="text" x-model="wargaSearch" placeholder="Cari nama / NIK / RT..."
                               class="w-full pl-8 pr-3 py-1.5 rounded-lg border-slate-200 text-xs focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                        <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-slate-400 text-[11px]"></i>
                    </div>
                </div>

                <select name="user_id" x-model="selectedUserId" @change="onSelectWarga()"
                        class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20 bg-white">
                    <option value="">-- Pilih Warga --</option>
                    <template x-for="w in filteredWargas" :key="w.id">
                        <option :value="w.id"
                                :selected="String(w.id) === String(selectedUserId)"
                                x-text="w.fullname + ' (' + w.rt + (w.nik && w.nik !== '-' ? ' • NIK: ' + w.nik : '') + ')'"></option>
                    </template>
                </select>
                @error('user_id') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Nama Tampil Pengurus <span class="text-[#EA5455]">*</span>
                    </label>
                    <input type="text" name="nama" x-model="namaPengurus" required
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    @error('nama') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Nama Jabatan <span class="text-[#EA5455]">*</span>
                    </label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $pengurus->jabatan) }}" required
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    @error('jabatan') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        No. HP / WhatsApp
                    </label>
                    <input type="text" name="kontak" x-model="kontakPengurus"
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    @error('kontak') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                        Urutan Tampil
                    </label>
                    <input type="number" name="urutan" value="{{ old('urutan', $pengurus->urutan) }}" min="0"
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                </div>

                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-[#4B465C] cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pengurus->is_active) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-[#7367F0] focus:ring-[#7367F0]">
                        <span>Aktif (Tampilkan di Halaman Depan)</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                    Foto Pengurus
                </label>
                @if($pengurus->foto)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $pengurus->foto) }}" alt="{{ $pengurus->nama }}"
                             class="w-24 h-24 rounded-2xl object-cover border border-slate-200 shadow-sm">
                    </div>
                @endif
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#7367F0]/10 file:text-[#7367F0] hover:file:bg-[#7367F0]/20">
                <p class="text-[11px] text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengganti foto. Maksimal 2 MB.</p>
                @error('foto') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-1.5">
                    Deskripsi Tugas / Keterangan (Opsional)
                </label>
                <textarea name="deskripsi" rows="3"
                          class="w-full rounded-xl border-slate-200 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]/20">{{ old('deskripsi', $pengurus->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-xs text-[#EA5455] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.pengurus.index') }}"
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
