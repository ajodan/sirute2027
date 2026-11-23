<x-guest-layout>
    <div>
        <!-- Title Header -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-[#4B465C] tracking-tight">Pendaftaran Warga Baru 📝</h2>
            <p class="text-xs text-slate-400 mt-1">Lengkapi data di bawah ini untuk mendaftar ke SiRuTe</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <!-- Fullname -->
                <div>
                    <label for="fullname" class="block text-xs font-semibold text-[#4B465C] mb-1">Nama Lengkap</label>
                    <input id="fullname" type="text" name="fullname" :value="old('fullname')" required autofocus
                        autocomplete="name" placeholder="John Doe"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                    <x-input-error :messages="$errors->get('fullname')"
                        class="mt-1 text-[#EA5455] font-medium text-[11px]" />
                </div>

                <!-- Username -->
                <div>
                    <label for="username" class="block text-xs font-semibold text-[#4B465C] mb-1">Username</label>
                    <input id="username" type="text" name="username" :value="old('username')" required
                        autocomplete="username" placeholder="johndoe"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                    <x-input-error :messages="$errors->get('username')"
                        class="mt-1 text-[#EA5455] font-medium text-[11px]" />
                </div>
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-semibold text-[#4B465C] mb-1">Email</label>
                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="email"
                    placeholder="john@example.com"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-[#EA5455] font-medium text-[11px]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <!-- No HP -->
                <div>
                    <label for="no_hp" class="block text-xs font-semibold text-[#4B465C] mb-1">No HP / WA</label>
                    <input id="no_hp" type="text" name="no_hp" :value="old('no_hp')" required placeholder="08123456789"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                    <x-input-error :messages="$errors->get('no_hp')"
                        class="mt-1 text-[#EA5455] font-medium text-[11px]" />
                </div>

                <!-- Pilihan RT (RW 13) -->
                <div>
                    <label for="rt" class="block text-xs font-semibold text-[#4B465C] mb-1">Wilayah RT (RW 13)</label>
                    <select id="rt" name="rt" required
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                        <option value="RT 01" {{ old('rt') == 'RT 01' ? 'selected' : '' }}>RT 01 / RW 13</option>
                        <option value="RT 02" {{ old('rt') == 'RT 02' ? 'selected' : '' }}>RT 02 / RW 13</option>
                        <option value="RT 03" {{ old('rt') == 'RT 03' ? 'selected' : '' }}>RT 03 / RW 13</option>
                        <option value="RT 04" {{ old('rt') == 'RT 04' ? 'selected' : '' }}>RT 04 / RW 13</option>
                    </select>
                    <x-input-error :messages="$errors->get('rt')" class="mt-1 text-[#EA5455] font-medium text-[11px]" />
                </div>
            </div>

            <!-- Blok Rumah -->
            <div>
                <label for="blok_rumah" class="block text-xs font-semibold text-[#4B465C] mb-1">Blok / No. Rumah</label>
                <input id="blok_rumah" type="text" name="blok_rumah" :value="old('blok_rumah')" required
                    placeholder="A3 / No 12"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                <x-input-error :messages="$errors->get('blok_rumah')"
                    class="mt-1 text-[#EA5455] font-medium text-[11px]" />
            </div>


            <!-- No KK -->
            <div>
                <label for="no_kk" class="block text-xs font-semibold text-[#4B465C] mb-1">Nomor Kartu Keluarga
                    (KK)</label>
                <input id="no_kk" type="text" name="no_kk" :value="old('no_kk')" required placeholder="3201234567890001"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                <x-input-error :messages="$errors->get('no_kk')" class="mt-1 text-[#EA5455] font-medium text-[11px]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-[#4B465C] mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        placeholder="••••••••"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                    <x-input-error :messages="$errors->get('password')"
                        class="mt-1 text-[#EA5455] font-medium text-[11px]" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation"
                        class="block text-xs font-semibold text-[#4B465C] mb-1">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        autocomplete="new-password" placeholder="••••••••"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                    <x-input-error :messages="$errors->get('password_confirmation')"
                        class="mt-1 text-[#EA5455] font-medium text-[11px]" />
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-3">
                <button type="submit"
                    class="w-full bg-[#7367F0] hover:bg-[#675DD8] text-white font-semibold py-2.5 px-4 rounded-lg shadow-md shadow-[#7367F0]/30 transition-all text-xs flex items-center justify-center gap-2">
                    <span>Daftarkan Akun Warga</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </div>

            <div class="text-center pt-2 text-xs text-slate-500">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-bold text-[#7367F0] hover:text-[#675DD8]">Masuk di sini</a>
            </div>
        </form>
    </div>
</x-guest-layout>