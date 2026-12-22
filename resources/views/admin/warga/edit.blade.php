<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Data Warga</h2>
        <p class="text-gray-600">Perbarui informasi kependudukan dan demografi: {{ $warga->fullname }}</p>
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
        <form action="{{ route('admin.warga.update', $warga->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Foto Warga -->
                <div
                    class="md:col-span-2 bg-indigo-50/40 p-4 rounded-xl border border-indigo-100/80 flex flex-col md:flex-row items-center gap-4">
                    <div class="shrink-0">
                        @if($warga->wargaDetail && $warga->wargaDetail->photo && file_exists(public_path($warga->wargaDetail->photo)))
                            <img src="{{ asset($warga->wargaDetail->photo) }}" alt="{{ $warga->fullname }}"
                                class="w-16 h-16 rounded-xl object-cover border-2 border-indigo-400 shadow-sm warga-photo-zoom hover:scale-110 transition-transform cursor-pointer">
                        @else
                            <div
                                class="w-16 h-16 rounded-xl bg-gradient-to-tr from-[#7367F0] to-[#8F85F3] text-white flex items-center justify-center font-bold text-xl shadow-sm">
                                {{ strtoupper(substr($warga->fullname, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 w-full">
                        <label class="block text-sm font-bold text-indigo-900 mb-1">Ganti Foto Diri Warga</label>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png"
                            class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#7367F0] file:text-white hover:file:bg-[#5e50ee] cursor-pointer">
                        <p class="text-[11px] text-slate-500 mt-1.5 font-medium">Format: <strong>JPG, JPEG,
                                PNG</strong>. Maksimal <strong>1 MB (1024 KB)</strong>. Kosongkan jika tidak ingin
                            mengubah foto.</p>
                    </div>
                </div>

                <!-- Akun & Identitas Utama -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="fullname" value="{{ old('fullname', $warga->fullname) }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK (Nomor Induk Kependudukan)</label>
                    <input type="text" name="nik" value="{{ old('nik', $warga->wargaDetail->nik ?? '') }}"
                        placeholder="16 digit NIK" maxlength="20"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor KK (Kartu Keluarga) <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="no_kk" value="{{ old('no_kk', $warga->wargaDetail->no_kk ?? '') }}" <input
                        type="text" id="no_kk" name="no_kk" value="{{ old('no_kk', $warga->wargaDetail->no_kk ?? '') }}"
                        required maxlength="30"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span
                            class="text-xs text-gray-400 font-normal">(Opsional — Otomatis:
                            nik@blokc.web.id)</span></label>
                    <input type="email" name="email" value="{{ old('email', $warga->email) }}"
                        placeholder="nik@blokc.web.id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru (Kosongkan jika tidak
                        diubah)</label>
                    <input type="password" name="password"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Demografi Penduduk -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir"
                        value="{{ old('tempat_lahir', $warga->wargaDetail->tempat_lahir ?? '') }}"
                        placeholder="Kota / Kabupaten"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir"
                        value="{{ old('tanggal_lahir', $warga->wargaDetail->tanggal_lahir ?? '') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    @php $jk = old('jenis_kelamin', $warga->wargaDetail->jenis_kelamin ?? ''); @endphp
                    <select name="jenis_kelamin"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ $jk == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $jk == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Agama</label>
                    @php $ag = old('agama_id', $warga->wargaDetail->agama_id ?? ''); @endphp
                    <select name="agama_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Agama --</option>
                        @foreach($agamas as $item)
                            <option value="{{ $item->id }}" {{ $ag == $item->id ? 'selected' : '' }}>{{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Perkawinan</label>
                    @php $sp = old('status_perkawinan_id', $warga->wargaDetail->status_perkawinan_id ?? ''); @endphp
                    <select name="status_perkawinan_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Status Perkawinan --</option>
                        @foreach($statusPerkawinans as $item)
                            <option value="{{ $item->id }}" {{ $sp == $item->id ? 'selected' : '' }}>{{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hubungan Keluarga</label>
                    @php $hk = old('hubungan_keluarga_id', $warga->wargaDetail->hubungan_keluarga_id ?? ''); @endphp
                    <select id="hubungan_keluarga_id" name="hubungan_keluarga_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Hubungan Keluarga --</option>
                        @foreach($hubunganKeluargas as $item)
                            <option value="{{ $item->id }}" {{ $hk == $item->id ? 'selected' : '' }}>{{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan</label>
                    @php $pk = old('pekerjaan_id', $warga->wargaDetail->pekerjaan_id ?? ''); @endphp
                    <select name="pekerjaan_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Pekerjaan --</option>
                        @foreach($pekerjaans as $item)
                            <option value="{{ $item->id }}" {{ $pk == $item->id ? 'selected' : '' }}>{{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pendidikan Terakhir</label>
                    @php $pd = old('pendidikan_id', $warga->wargaDetail->pendidikan_id ?? ''); @endphp
                    <select name="pendidikan_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Pendidikan Terakhir --</option>
                        @foreach($pendidikans as $item)
                            <option value="{{ $item->id }}" {{ $pd == $item->id ? 'selected' : '' }}>{{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Penduduk</label>
                    @php $spd = old('status_penduduk_id', $warga->wargaDetail->status_penduduk_id ?? ''); @endphp
                    <select name="status_penduduk_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Status Penduduk --</option>
                        @foreach($statusPenduduks as $item)
                            <option value="{{ $item->id }}" {{ $spd == $item->id ? 'selected' : '' }}>{{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Alamat & Wilayah -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $warga->no_hp) }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Penempatan (Warga)</label>
                    @php $currentStatus = old('status_warga', $warga->wargaDetail->status_warga ?? 'aktif'); @endphp
                    <select name="status_warga" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="aktif" {{ $currentStatus == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="pindah" {{ $currentStatus == 'pindah' ? 'selected' : '' }}>Pindah</option>
                        <option value="meninggal" {{ $currentStatus == 'meninggal' ? 'selected' : '' }}>Meninggal</option>
                        <option value="tidak_aktif" {{ $currentStatus == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif
                        </option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#7367F0] mb-1 font-semibold">Wilayah RT (RW 13) <span
                            class="text-red-500">*</span></label>
                    @php $currentRt = old('rt', $warga->wargaDetail->rt ?? $warga->rt ?? 'RT 01'); @endphp
                    @if(in_array(auth()->user()->role_id, [3, 5]) && (auth()->user()->rt ?? auth()->user()->wargaDetail->rt ?? null))
                        @php $myRt = auth()->user()->rt ?? auth()->user()->wargaDetail->rt; @endphp
                        <input type="hidden" name="rt" value="{{ $myRt }}">
                        <input type="text" value="{{ $myRt }} / RW 13" readonly
                            class="w-full rounded-lg border-gray-200 bg-gray-100 font-semibold text-[#7367F0]">
                    @else
                        <select name="rt" required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 font-semibold">
                            <option value="RT 01" {{ $currentRt == 'RT 01' ? 'selected' : '' }}>RT 01</option>
                            <option value="RT 02" {{ $currentRt == 'RT 02' ? 'selected' : '' }}>RT 02</option>
                            <option value="RT 03" {{ $currentRt == 'RT 03' ? 'selected' : '' }}>RT 03</option>
                            <option value="RT 04" {{ $currentRt == 'RT 04' ? 'selected' : '' }}>RT 04</option>
                        </select>
                    @endif
                </div>

                <!-- Alamat & No Rumah (Terintegrasi Kartu Keluarga) -->
                @php 
                    $kkData = $warga->wargaDetail->kartuKeluarga ?? \App\Models\KartuKeluarga::where('no_kk', $warga->wargaDetail->no_kk ?? '')->first();
                @endphp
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
                            <input type="text" id="no_rumah" name="no_rumah"
                                value="{{ old('no_rumah', $kkData->no_rumah ?? '') }}"
                                placeholder="Contoh: A-12 / No. 45"
                                class="w-full rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Domisili</label>
                            <input type="text" id="alamat_domisili" name="alamat_domisili"
                                value="{{ old('alamat_domisili', $kkData->alamat_domisili ?? $warga->alamat ?? '') }}"
                                placeholder="Alamat tinggal saat ini"
                                class="w-full rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat KTP</label>
                            <input type="text" id="alamat_ktp" name="alamat_ktp"
                                value="{{ old('alamat_ktp', $kkData->alamat_ktp ?? '') }}"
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
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-xs font-semibold">Update
                    Data Warga</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const noKkInput = document.getElementById('no_kk');
            const hkSelect = document.getElementById('hubungan_keluarga_id');
            const noRumahInput = document.getElementById('no_rumah');
            const alamatDomisiliInput = document.getElementById('alamat_domisili');
            const alamatKtpInput = document.getElementById('alamat_ktp');
            const addressBadge = document.getElementById('address_badge');
            const addressNote = document.getElementById('address_note');

            function checkAddressState() {
                const selectedText = hkSelect ? hkSelect.options[hkSelect.selectedIndex]?.text.toLowerCase() : '';
                const isKepala = selectedText.includes('kepala keluarga');
                const noKk = noKkInput ? noKkInput.value.trim() : '';

                if (isKepala) {
                    addressBadge.textContent = "Mode: Kepala Keluarga (Input Bebas)";
                    addressBadge.className = "text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700";
                    addressNote.textContent = "ℹ️ Sebagai Kepala Keluarga, Anda berhak memperbarui No. Rumah & Alamat Kartu Keluarga ini.";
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
                                }
                            }).catch(() => { });
                    }

                    noRumahInput.readOnly = true;
                    alamatDomisiliInput.readOnly = true;
                    alamatKtpInput.readOnly = true;
                    noRumahInput.classList.add('bg-gray-100');
                    alamatDomisiliInput.classList.add('bg-gray-100');
                    alamatKtpInput.classList.add('bg-gray-100');
                }
            }

            if (noKkInput) noKkInput.addEventListener('blur', checkAddressState);
            if (hkSelect) hkSelect.addEventListener('change', checkAddressState);
            checkAddressState();
        });
    </script>
</x-app-layout>