<x-guest-layout>
    <div class="relative w-full max-w-[340px] mx-auto bg-white/40 backdrop-blur-md border border-white/30 shadow-[0_8px_32px_0_rgba(31,38,135,0.37)] rounded-2xl p-6 pt-10">
        <!-- Close Button -->
        <a href="/" class="absolute top-4 right-4 w-8 h-8 bg-gray-900 rounded flex items-center justify-center text-white hover:bg-gray-800 transition-colors">
            <i class="fa-solid fa-xmark text-lg"></i>
        </a>

        <!-- Title -->
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-10">Login</h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-green-700 font-medium text-sm text-center" :status="session('status')" />

        @if(session('error'))
            <div class="mb-6 p-4 text-sm text-red-900 rounded-lg bg-red-100/80 backdrop-blur-sm border border-red-200" role="alert">
                <span class="font-bold flex items-center mb-1">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i>
                    Akses Ditolak!
                </span>
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="relative mb-8">
                <input id="email" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="text" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Email" />
                <div class="absolute right-0 top-3 text-gray-800">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-700 font-medium text-xs" />
            </div>

            <!-- Password -->
            <div class="relative mb-6">
                <input id="password" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="password" name="password" required autocomplete="current-password" placeholder="Password" />
                <div class="absolute right-0 top-3 text-gray-800">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-700 font-medium text-xs" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between mb-8">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-600 bg-transparent text-gray-900 focus:ring-gray-900 focus:ring-offset-transparent w-4 h-4 cursor-pointer" name="remember">
                    <span class="ms-2 text-sm font-medium text-gray-800">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors" href="{{ route('password.request') }}">
                        Forgot Password?
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <div class="mb-6">
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow text-sm font-bold text-white bg-[#152238] hover:bg-[#1e3a5f] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#152238] transition-colors">
                    Login
                </button>
            </div>
            
            <!-- Register Link -->
            <div class="text-center text-sm font-medium text-gray-800">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-bold text-gray-900 hover:underline">Register</a>
            </div>

            <!-- Powered By -->
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-600 font-medium tracking-wide">
                    Powered By <span class="font-bold text-gray-900">Rics</span>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>
