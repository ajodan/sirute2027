<x-guest-layout>
    <div>
        <!-- Title Header -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-[#4B465C] tracking-tight">Selamat Datang Kembali! 👋</h2>
            <p class="text-xs text-slate-400 mt-1">Masuk dengan akun SiRuTe untuk melanjutkan</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-[#28C76F] font-medium text-xs text-center"
            :status="session('status')" />

        @if(session('error'))
            <div
                class="mb-5 p-3.5 rounded-xl bg-[#EA5455]/10 border border-[#EA5455]/30 text-[#EA5455] text-xs font-medium flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email / NIK / Username Input -->
            <div>
                <label for="login" class="block text-xs font-semibold text-[#4B465C] mb-1.5">NIK / Email / Username</label>
                <div class="relative">
                    <input id="login" type="text" name="login" value="{{ old('login', old('email')) }}" required autofocus
                        autocomplete="username" placeholder="Masukkan NIK, email, atau username Anda"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all">
                </div>
                <x-input-error :messages="$errors->get('login')"
                    class="mt-1.5 text-[#EA5455] font-medium text-[11px]" />
                <x-input-error :messages="$errors->get('email')"
                    class="mt-1.5 text-[#EA5455] font-medium text-[11px]" />
            </div>

            <!-- Password Input -->
            <div x-data="{ showPass: false }">
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-semibold text-[#4B465C]">Kata Sandi</label>
                    @if (Route::has('password.request'))
                        <a class="text-[11px] font-semibold text-[#7367F0] hover:text-[#675DD8] transition-colors"
                            href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <input id="password" :type="showPass ? 'text' : 'password'" name="password" required
                        autocomplete="current-password" placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 text-xs text-[#4B465C] placeholder-slate-400 focus:outline-none focus:border-[#7367F0] focus:ring-2 focus:ring-[#7367F0]/20 transition-all pr-10">
                    <button type="button" @click="showPass = !showPass"
                        class="absolute right-3 top-3 text-slate-400 hover:text-slate-600">
                        <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                        <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.018 10.018 0 013.682-.763c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m-1.79-1.785a3 3 0 00-4.242-4.242M9.88 9.88l4.24 4.24M3 3l18 18">
                            </path>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')"
                    class="mt-1.5 text-[#EA5455] font-medium text-[11px]" />
            </div>

            <!-- Remember Me Checkbox -->
            <div class="flex items-center pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="rounded border-slate-300 text-[#7367F0] focus:ring-[#7367F0] w-4 h-4 cursor-pointer">
                    <span class="ms-2 text-xs text-slate-500 font-medium">Ingat Saya</span>
                </label>
            </div>

            <!-- Login Submit Button -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-[#7367F0] hover:bg-[#675DD8] text-white font-semibold py-2.5 px-4 rounded-lg shadow-md shadow-[#7367F0]/30 transition-all text-xs flex items-center justify-center gap-2">
                    <span>Masuk ke Akun</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </div>

            <!-- Register Link -->
            <div class="text-center pt-3 text-xs text-slate-500">
                Belum memiliki akun warga?
                <a href="{{ route('register') }}" class="font-bold text-[#7367F0] hover:text-[#675DD8]">Daftar
                    Sekarang</a>
            </div>
        </form>
    </div>
</x-guest-layout>