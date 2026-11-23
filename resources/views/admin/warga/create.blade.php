<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Warga Baru</h2>
        <p class="text-gray-600">Isikan data kependudukan dan demografi warga secara lengkap. Password otomatis
            di-generate dari 8 angka terakhir No. KK.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.warga.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Foto Warga -->
                <div class="md:col-span-2 bg-indigo-50/40 p-4 rounded-xl border border-indigo-100/80">
                    <label class="block text-sm font-bold text-indigo-900 mb-1">Foto Diri Warga (Pas Foto)</label>
                    <input type="file" name="photo" accept=".jpg,.jpeg,.png"
                        class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#7367F0] file:text-white hover:file:bg-[#5e50ee] cursor-pointer">
                    <p class="text-[11px] text-slate-500 mt-1.5 font-medium">Format yang didukung: <strong>JPG, JPEG,
                            PNG</strong>. Ukuran maksimum: <strong>1 MB (1024 KB)</strong>.</p>
                </div>

                <!-- Akun & Identitas Utama -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="fullname" value="{{ old('fullname') }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK (Nomor KTP) <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik') }}" placeholder="16 digit NIK / No KTP"
                        maxlength="20"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="text-xs text-indigo-600 mt-1 font-semibold">ℹ️ Password default akun diambil otomatis dari
                        8 angka terakhir No. KTP / NIK.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor KK (Kartu Keluarga) <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="no_kk" name="no_kk" value="{{ old('no_kk') }}" required maxlength="30"
                        placeholder="Contoh: 3201011204990005"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span
                            class="text-xs text-gray-400 font-normal">(Opsional — Otomatis: nik@blokc.web.id)</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nik@blokc.web.id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Akun (Otomatis 8 digit terakhir
                        No. KTP)</label>
                    <input type="text" id="password" name="password" readonly
                        class="w-full rounded-lg border-gray-200 bg-gray-50 text-gray-700 font-mono font-bold shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="text" id="password_confirmation" name="password_confirmation" readonly
                        class="w-full rounded-lg border-gray-200 bg-gray-50 text-gray-700 font-mono font-bold shadow-sm">
                </div>

                <!-- Demografi Penduduk -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                        placeholder="Kota / Kabupaten"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                        </option>
                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan
                        </option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Agama</label>
                    <select name="agama_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Agama --</option>
                        @foreach($agamas as $item)
                            <option value="{{ $item->id }}" {{ old('agama_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Perkawinan</label>
                    <select name="status_perkawinan_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Status Perkawinan --</option>
                        @foreach($statusPerkawinans as $item)
                            <option value="{{ $item->id }}" {{ old('status_perkawinan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hubungan Keluarga</label>
                    <select id="hubungan_keluarga_id" name="hubungan_keluarga_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Hubungan Keluarga --</option>
                        @foreach($hubunganKeluargas as $item)
                            <option value="{{ $item->id }}" {{ old('hubungan_keluarga_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan</label>
                    <select name="pekerjaan_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Pekerjaan --</option>
                        @foreach($pekerjaans as $item)
                            <option value="{{ $item->id }}" {{ old('pekerjaan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pendidikan Terakhir</label>
                    <select name="pendidikan_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Pendidikan Terakhir --</option>
                        @foreach($pendidikans as $item)
                            <option value="{{ $item->id }}" {{ old('pendidikan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Penduduk</label>
                    <select name="status_penduduk_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Status Penduduk --</option>
                        @foreach($statusPenduduks as $item)
                            <option value="{{ $item->id }}" {{ old('status_penduduk_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Penempatan (Warga)</label>
                    <select name="status_warga" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="aktif" {{ old('status_warga') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="pindah" {{ old('status_warga') == 'pindah' ? 'selected' : '' }}>Pindah</option>
                        <option value="meninggal" {{ old('status_warga') == 'meninggal' ? 'selected' : '' }}>Meninggal
                        </option>
                        <option value="tidak_ditemukan" {{ old('status_warga') == 'tidak_ditemukan' ? 'selected' : '' }}>
                            Tidak Ditemukan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#7367F0] mb-1 font-semibold">Wilayah RT (RW 13) <span
                            class="text-red-500">*</span></label>
                    @if(in_array(auth()->user()->role_id, [3, 5]) && (auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null))
                        @php $myRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt; @endphp
                        <input type="hidden" name="rt" value="{{ $myRt }}">
                        <input type="text" value="{{ $myRt }} / RW 13" readonly
                            class="w-full rounded-lg border-gray-200 bg-gray-100 font-semibold text-[#7367F0]">
                    @else
                        <select name="rt" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-semibold">
                            <option value="RT 01" {{ old('rt') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                            <option value="RT 02" {{ old('rt') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                            <option value="RT 03" {{ old('rt') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                            <option value="RT 04" {{ old('rt') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
                        </select>
                    @endif
                </div>

                <!-- Alamat & No Rumah (Terintegrasi Kartu Keluarga) -->
                <div id="address_section"
                    class="md:col-span-2 p-4 bg-indigo-50/50 border border-indigo-100 rounded-xl space-y-4">
                    <div class="flex items-center justify-between">
                        <h4
                            class="text-xs font-bold uppercase tracking-wider text-indigo-900 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            Data Alamat & Tempat Tinggal Kartu Keluarga
                        </h4>
                        <span id="address_badge"
                            class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700"></span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">No. Rumah / Blok</label>
                            <input type="text" id="no_rumah" name="no_rumah" value="{{ old('no_rumah') }}"
                                placeholder="Contoh: A-12 / No. 45"
                                class="w-full rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Domisili</label>
                            <input type="text" id="alamat_domisili" name="alamat_domisili"
                                value="{{ old('alamat_domisili') }}" placeholder="Alamat tinggal saat ini"
                                class="w-full rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat KTP</label>
                            <input type="text" id="alamat_ktp" name="alamat_ktp" value="{{ old('alamat_ktp') }}"
                                placeholder="Alamat sesuai KTP"
                                class="w-full rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                    <p id="address_note" class="text-[11px] text-gray-500 font-medium"></p>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admin.warga.index') }}"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition text-xs font-semibold">Batal</a>
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-xs font-semibold">Simpan
                    Data Warga</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nikInput = document.getElementById('nik');
            const noKkInput = document.getElementById('no_kk');
            const passInput = document.getElementById('password');
            const passConfirmInput = document.getElementById('password_confirmation');
            const hkSelect = document.getElementById('hubungan_keluarga_id');
            const noRumahInput = document.getElementById('no_rumah');
            const alamatDomisiliInput = document.getElementById('alamat_domisili');
            const alamatKtpInput = document.getElementById('alamat_ktp');
            const addressBadge = document.getElementById('address_badge');
            const addressNote = document.getElementById('address_note');

            function updatePasswordFromKtp() {
                const nikVal = nikInput ? nikInput.value.replace(/[^0-9]/g, '') : '';
                const kkVal = noKkInput ? noKkInput.value.replace(/[^0-9]/g, '') : '';
                const sourceVal = nikVal.length > 0 ? nikVal : kkVal;

                let passVal = '';
                if (sourceVal.length >= 8) {
                    passVal = sourceVal.slice(-8);
                } else if (sourceVal.length > 0) {
                    passVal = sourceVal;
                } else {
                    passVal = '';
                }
                passInput.value = passVal;
                passConfirmInput.value = passVal;
            }

            function checkAddressState() {
                const selectedText = hkSelect ? hkSelect.options[hkSelect.selectedIndex]?.text.toLowerCase() : '';
                const isKepala = selectedText.includes('kepala keluarga');
                const noKk = noKkInput ? noKkInput.value.trim() : '';

                if (isKepala) {
                    addressBadge.textContent = "Mode: Kepala Keluarga (Input Bebas)";
                    addressBadge.className = "text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700";
                    addressNote.textContent = "ℹ️ Sebagai Kepala Keluarga, Anda berhak mengisi No. Rumah & Alamat Kartu Keluarga ini.";
                    noRumahInput.readOnly = false;
                    alamatDomisiliInput.readOnly = false;
                    alamatKtpInput.readOnly = false;
                    noRumahInput.classList.remove('bg-gray-100');
                    alamatDomisiliInput.classList.remove('bg-gray-100');
                    alamatKtpInput.classList.remove('bg-gray-100');
                } else {
                    addressBadge.textContent = "Mode: Anggota Keluarga (Otomatis dari KK)";
                    addressBadge.className = "text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700";

                    if (noKk.length >= 8) {
                        fetch(`/admin/kartu-keluarga/check/${noKk}`)
                            .then(res => res.json())
                            .then(data => {
                                if (data.exists) {
                                    if (data.no_rumah) noRumahInput.value = data.no_rumah;
                                    if (data.alamat_domisili) alamatDomisiliInput.value = data.alamat_domisili;
                                    if (data.alamat_ktp) alamatKtpInput.value = data.alamat_ktp;
                                    addressNote.textContent = "✅ Data No. Rumah dan Alamat diambil otomatis dari Kartu Keluarga yang telah terdaftar.";
                                } else {
                                    addressNote.textContent = "⚠️ Kartu Keluarga belum terdaftar. Disarankan menginput data Kepala Keluarga terlebih dahulu.";
                                }
                            }).catch(() => { });
                    } else {
                        addressNote.textContent = "ℹ️ Masukkan No. KK untuk mengunduh otomatis No. Rumah & Alamat KK.";
                    }

                    noRumahInput.readOnly = true;
                    alamatDomisiliInput.readOnly = true;
                    alamatKtpInput.readOnly = true;
                    noRumahInput.classList.add('bg-gray-100');
                    alamatDomisiliInput.classList.add('bg-gray-100');
                    alamatKtpInput.classList.add('bg-gray-100');
                }
            }

            if (nikInput) nikInput.addEventListener('input', updatePasswordFromKtp);
            if (noKkInput) {
                noKkInput.addEventListener('input', updatePasswordFromKtp);
                noKkInput.addEventListener('blur', checkAddressState);
            }
            if (hkSelect) hkSelect.addEventListener('change', checkAddressState);

            updatePasswordFromKtp();
            checkAddressState();
        });
    </script>
</x-app-layout>