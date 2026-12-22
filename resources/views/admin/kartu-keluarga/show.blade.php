<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.kartu-keluarga.index') }}" class="p-2 rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Detail Kartu Keluarga</h2>
                    <p class="text-xs text-gray-500 font-mono mt-0.5">NO. KK: {{ $no_kk }}</p>
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.kartu-keluarga.cetak', $no_kk) }}" target="_blank" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition text-xs font-bold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak KK (PDF)
            </a>
        </div>
    </div>

    <!-- Header Dokumen KK -->
    <div class="bg-gradient-to-r from-[#7367F0] to-[#8F85F3] rounded-2xl shadow-lg p-6 text-white mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <span class="text-xs text-indigo-100 uppercase tracking-wider font-semibold">Nama Kepala Keluarga</span>
                <h3 class="text-lg font-bold mt-1">{{ $kepalaKeluarga->user->fullname ?? '-' }}</h3>
                <p class="text-xs text-indigo-100 mt-0.5">NIK: {{ $kepalaKeluarga->nik ?? '-' }}</p>
            </div>
            <div>
                <span class="text-xs text-indigo-100 uppercase tracking-wider font-semibold">Nomor Kartu Keluarga</span>
                <h3 class="text-lg font-bold font-mono mt-1">{{ $no_kk }}</h3>
                <p class="text-xs text-indigo-100 mt-0.5">Terdaftar {{ $members->count() }} Jiwa</p>
            </div>
            <div>
                <span class="text-xs text-indigo-100 uppercase tracking-wider font-semibold">Wilayah RT / RW</span>
                <h3 class="text-lg font-bold mt-1">{{ $kepalaKeluarga->kartuKeluarga?->rt ?? $kepalaKeluarga->rt ?? 'RT 01' }} / {{ $kepalaKeluarga->kartuKeluarga?->rw ?? $kepalaKeluarga->rw ?? 'RW 13' }}</h3>
                <p class="text-xs text-indigo-100 mt-0.5">No. Rumah: {{ $kepalaKeluarga->kartuKeluarga->no_rumah ?? '-' }}</p>
            </div>
            <div>
                <span class="text-xs text-indigo-100 uppercase tracking-wider font-semibold">Alamat Domisili & KTP</span>
                <p class="text-sm font-medium mt-1">Domisili: {{ $kepalaKeluarga->kartuKeluarga->alamat_domisili ?? $kepalaKeluarga->user->alamat ?? '-' }}</p>
                <p class="text-xs text-indigo-100 mt-0.5">KTP: {{ $kepalaKeluarga->kartuKeluarga->alamat_ktp ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Anggota Keluarga -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="p-5 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-base font-bold text-gray-800">Daftar Anggota Keluarga</h3>
            <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Total: {{ $members->count() }} Anggota</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Lengkap & NIK</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Hubungan Keluarga</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">L/P</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">TTL</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Agama</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pekerjaan</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status Kawin</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status Penduduk</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-xs">
                    @foreach($members as $index => $m)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-4 font-bold text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="shrink-0">
                                    @if($m->photo && file_exists(public_path($m->photo)))
                                        <img src="{{ asset($m->photo) }}" alt="{{ $m->user->fullname ?? 'Warga' }}" class="w-9 h-9 rounded-full object-cover border border-indigo-200 shadow-sm warga-photo-zoom hover:scale-110 transition-transform cursor-pointer">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-[#7367F0] to-[#8F85F3] text-white flex items-center justify-center font-bold text-xs shadow-sm shrink-0">
                                            {{ strtoupper(substr($m->user->fullname ?? 'W', 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900 text-sm">{{ $m->user->fullname ?? '-' }}</div>
                                    <div class="font-mono text-gray-500 text-[11px]">NIK: {{ $m->nik ?? '-' }}</div>
                                    <div class="text-gray-400 text-[10px]">{{ $m->user->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            @php 
                                $isKepala = str_contains(strtolower($m->hubunganKeluarga->nama ?? ''), 'kepala keluarga');
                            @endphp
                            <span class="px-2.5 py-1 rounded-full font-bold uppercase text-[10px] {{ $isKepala ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $m->hubunganKeluarga->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap font-bold">
                            {{ $m->jenis_kelamin == 'Laki-laki' ? 'L' : ($m->jenis_kelamin == 'Perempuan' ? 'P' : '-') }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                            <div>{{ $m->tempat_lahir ?? '-' }}</div>
                            <div class="text-gray-500 font-semibold">{{ ($m?->tanggal_lahir) ? date('d/m/Y', strtotime($m->tanggal_lahir)) : '-' }}</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-800">
                            {{ $m->agama->nama ?? '-' }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-800 font-medium">
                            {{ $m->pekerjaan->nama ?? '-' }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                            {{ $m->statusPerkawinan->nama ?? '-' }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                {{ $m->statusPenduduk->nama ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Arsip Dokumen & Berkas KK -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 border-b pb-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#7367F0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Arsip Dokumen & Berkas Berkas Keluarga
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Daftar arsip dokumen fisik terunggah (Kartu Keluarga, KTP, Akta Kelahiran, Sertifikat, dll).</p>
            </div>
            
            <button onclick="document.getElementById('uploadModal').classList.remove('hidden')" class="px-4 py-2 bg-[#7367F0] hover:bg-[#5e50ee] text-white rounded-lg text-xs font-bold transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                + Upload Dokumen Warga
            </button>
        </div>

        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 px-4 py-3 bg-rose-100 text-rose-700 rounded-lg text-xs font-semibold">{{ session('error') }}</div>
        @endif

        @if($dokumenWargas->isEmpty())
            <div class="text-center py-8 text-gray-500 bg-gray-50/50 rounded-xl border border-dashed border-gray-200">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                <p class="text-sm font-semibold text-gray-700">Belum ada dokumen atau arsip berkas terunggah.</p>
                <p class="text-xs text-gray-400 mt-1">Klik tombol "+ Upload Dokumen Warga" di atas untuk menambahkan berkas arsip keluarga.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($dokumenWargas as $doc)
                    <div class="border border-gray-200 rounded-xl p-4 bg-white hover:border-indigo-300 transition shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="badge-vuexy-primary text-[10px] px-2.5 py-0.5">
                                    {{ $doc->jenisDokumen->nama ?? 'Dokumen Warga' }}
                                </span>
                                <span class="text-[11px] text-gray-400 font-mono">
                                    {{ $doc->created_at ? $doc->created_at->format('d/m/Y') : '' }}
                                </span>
                            </div>
                            <h4 class="text-sm font-bold text-gray-800 line-clamp-1 mb-1">{{ $doc->nama_dokumen }}</h4>
                            @if($doc->keterangan)
                                <p class="text-xs text-gray-500 line-clamp-2 mb-3">{{ $doc->keterangan }}</p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between mt-2">
                            <a href="{{ route('admin.kartu-keluarga.dokumen.download', $doc->id) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#7367F0] hover:text-[#5e50ee]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Unduh Dokumen
                            </a>

                            <form action="{{ route('admin.kartu-keluarga.dokumen.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Hapus berkas dokumen ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-bold">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modal Upload Dokumen -->
    <div id="uploadModal" class="fixed inset-0 z-50 {{ $errors->any() ? '' : 'hidden' }} bg-gray-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-base font-bold text-gray-800">Upload Dokumen / Berkas Warga</h3>
                <button onclick="document.getElementById('uploadModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 font-bold text-xl">&times;</button>
            </div>
            <form action="{{ route('admin.kartu-keluarga.dokumen.upload', $no_kk) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf

                @if($errors->any())
                    <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-semibold space-y-1">
                        @foreach($errors->all() as $err)
                            <p>⚠️ {{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Dokumen <span class="text-rose-500">*</span></label>
                    <select name="jenis_dokumen_id" required class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Jenis Dokumen --</option>
                        @foreach($jenisDokumens as $jd)
                            <option value="{{ $jd->id }}" {{ old('jenis_dokumen_id') == $jd->id ? 'selected' : '' }}>{{ $jd->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Dokumen / Judul Berkas <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_dokumen" value="{{ old('nama_dokumen') }}" placeholder="Contoh: Kartu Keluarga Pak Budi (Scan Fisik)" required class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Berkas Dokumen <span class="text-rose-500">*</span></label>
                    <input type="file" id="file_dokumen_input" name="file_dokumen" accept=".pdf,.jpg,.jpeg,.png" required class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#7367F0] file:text-white hover:file:bg-[#5e50ee] cursor-pointer">
                    <p class="text-[11px] text-gray-500 mt-1">Format didukung: <strong>PDF, JPG, JPEG, PNG</strong>. Ukuran maksimal: <strong class="text-indigo-600">1 MB (1024 KB)</strong>.</p>

                    <!-- Dynamic Error Warning Box -->
                    <div id="file_size_error" class="hidden mt-2 p-3 bg-rose-100 border border-rose-200 text-rose-800 rounded-xl text-xs font-bold flex items-start gap-2">
                        <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <span id="file_size_msg"></span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Keterangan Tambahan (Opsional)</label>
                    <textarea name="keterangan" rows="2" placeholder="Catatan atau rincian dokumen..." class="w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">{{ old('keterangan') }}</textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('uploadModal').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg text-xs font-semibold hover:bg-gray-300 transition">Batal</button>
                    <button type="submit" id="btn_submit_dokumen" class="px-6 py-2 bg-[#7367F0] hover:bg-[#5e50ee] text-white rounded-lg text-xs font-bold transition">Unggah Berkas</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('file_dokumen_input');
            const errorBox = document.getElementById('file_size_error');
            const errorMsg = document.getElementById('file_size_msg');
            const submitBtn = document.getElementById('btn_submit_dokumen');

            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        const maxSize = 1024 * 1024; // 1 MB
                        const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);

                        if (file.size > maxSize) {
                            errorMsg.textContent = `Ukuran berkas '${file.name}' adalah ${fileSizeMB} MB, melebihi batas maksimum 1 MB (1024 KB). Silakan kompres berkas Anda terlebih dahulu.`;
                            errorBox.classList.remove('hidden');
                            submitBtn.disabled = true;
                            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        } else {
                            errorBox.classList.add('hidden');
                            submitBtn.disabled = false;
                            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
