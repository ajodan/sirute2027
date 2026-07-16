<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Pengaturan Aplikasi & Data RT</h2>
        <p class="text-gray-600">Konfigurasi sistem dan profil lingkungan RT.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Pengaturan Sistem -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Pengaturan Sistem</h3>
            <form action="{{ route('superadmin.settings.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Aplikasi</label>
                    <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'Manage-RT' }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Sistem</label>
                    <textarea name="app_description" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $settings['app_description'] ?? 'Sistem Informasi Manajemen RT' }}</textarea>
                </div>
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                    Simpan Pengaturan
                </button>
            </form>
        </div>

        <!-- Profil RT -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Profil Lingkungan RT</h3>
            <form action="{{ route('superadmin.settings.rt-profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama RT/RW</label>
                    <input type="text" name="nama_rt" value="{{ $rtProfile->nama_rt ?? '' }}" placeholder="Contoh: RT 01 / RW 05" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Ketua RT</label>
                    <input type="text" name="ketua_rt" value="{{ $rtProfile->ketua_rt ?? '' }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea name="alamat_lengkap" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $rtProfile->alamat_lengkap ?? '' }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kota/Kabupaten</label>
                        <input type="text" name="kota" value="{{ $rtProfile->kota ?? '' }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Provinsi</label>
                        <input type="text" name="provinsi" value="{{ $rtProfile->provinsi ?? '' }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Logo Lingkungan (Opsional)</label>
                    <input type="file" name="logo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    @if(isset($rtProfile->logo))
                        <div class="mt-2 text-sm text-gray-500">Ada logo saat ini.</div>
                    @endif
                </div>
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700">
                    Simpan Profil RT
                </button>
            </form>
        </div>
    </div>

    <!-- Mode Pemeliharaan (Maintenance Mode) -->
    <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6 mb-8" style="margin-top: 3rem;">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-bold text-red-700 mb-1">Mode Pemeliharaan (Maintenance Mode)</h3>
                <p class="text-sm text-gray-600 mb-4">Aktifkan mode ini saat Anda sedang melakukan perbaikan sistem. Hanya Superadmin yang bisa mengakses aplikasi. Warga dan Pengurus akan logout otomatis.</p>
            </div>
            <div>
                <form action="{{ route('superadmin.settings.maintenance') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @php $isMaintenance = ($settings['maintenance_mode'] ?? '0') == '1'; @endphp
                    <input type="hidden" name="maintenance_mode" value="{{ $isMaintenance ? '0' : '1' }}">
                    <button type="submit" class="relative inline-flex flex-shrink-0 h-8 w-14 rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" style="background-color: {{ $isMaintenance ? '#fecaca' : '#cbd5e1' }}; border: 2px solid {{ $isMaintenance ? '#fca5a5' : '#94a3b8' }};" role="switch" aria-checked="{{ $isMaintenance ? 'true' : 'false' }}">
                        <span class="sr-only">Toggle Maintenance Mode</span>
                        <span aria-hidden="true" class="pointer-events-none inline-block h-7 w-7 rounded-full shadow transform ring-0 transition ease-in-out duration-200 {{ $isMaintenance ? 'translate-x-6' : 'translate-x-0' }}" style="background-color: {{ $isMaintenance ? '#dc2626' : '#ffffff' }}; border: 1px solid #94a3b8; box-shadow: 0 2px 4px rgba(0,0,0,0.2);"></span>
                    </button>
                    <span class="ml-3 text-sm font-medium {{ $isMaintenance ? 'text-red-600' : 'text-gray-500' }}">
                        {{ $isMaintenance ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
