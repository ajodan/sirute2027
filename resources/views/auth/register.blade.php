<x-guest-layout>
    <!-- Add margin top and bottom to handle scroll on small screens since it's a long form -->
    <div class="relative w-full max-w-md mx-auto bg-white/40 backdrop-blur-md border border-white/30 shadow-[0_8px_32px_0_rgba(31,38,135,0.37)] rounded-2xl p-8 pt-12 my-20">
        
        <!-- Close Button -->
        <a href="/" class="absolute top-4 right-4 w-8 h-8 bg-gray-900 rounded flex items-center justify-center text-white hover:bg-gray-800 transition-colors">
            <i class="fa-solid fa-xmark text-lg"></i>
        </a>

        <!-- Title -->
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-8">Register</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Fullname -->
                <div class="relative mb-4">
                    <input id="fullname" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="text" name="fullname" :value="old('fullname')" required autofocus autocomplete="name" placeholder="Nama Lengkap" />
                    <div class="absolute right-0 top-3 text-gray-800"><i class="fa-solid fa-user"></i></div>
                    <x-input-error :messages="$errors->get('fullname')" class="mt-2 text-red-700 font-medium text-xs" />
                </div>

                <!-- Username -->
                <div class="relative mb-4">
                    <input id="username" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="text" name="username" :value="old('username')" required autocomplete="username" placeholder="Username" />
                    <div class="absolute right-0 top-3 text-gray-800"><i class="fa-solid fa-at"></i></div>
                    <x-input-error :messages="$errors->get('username')" class="mt-2 text-red-700 font-medium text-xs" />
                </div>
            </div>

            <!-- Email Address -->
            <div class="relative mb-4">
                <input id="email" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="email" name="email" :value="old('email')" required autocomplete="email" placeholder="Email" />
                <div class="absolute right-0 top-3 text-gray-800"><i class="fa-solid fa-envelope"></i></div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-700 font-medium text-xs" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- No HP -->
                <div class="relative mb-4">
                    <input id="no_hp" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="text" name="no_hp" :value="old('no_hp')" required placeholder="No HP/WhatsApp" />
                    <div class="absolute right-0 top-3 text-gray-800"><i class="fa-solid fa-phone"></i></div>
                    <x-input-error :messages="$errors->get('no_hp')" class="mt-2 text-red-700 font-medium text-xs" />
                </div>

                <!-- Blok Rumah -->
                <div class="relative mb-4">
                    <input id="blok_rumah" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="text" name="blok_rumah" :value="old('blok_rumah')" required placeholder="Blok/Nomor Rumah" />
                    <div class="absolute right-0 top-3 text-gray-800"><i class="fa-solid fa-house"></i></div>
                    <x-input-error :messages="$errors->get('blok_rumah')" class="mt-2 text-red-700 font-medium text-xs" />
                </div>
            </div>

            <!-- No KK -->
            <div class="relative mb-4">
                <input id="no_kk" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="text" name="no_kk" :value="old('no_kk')" required placeholder="Nomor Kartu Keluarga" />
                <div class="absolute right-0 top-3 text-gray-800"><i class="fa-solid fa-address-card"></i></div>
                <x-input-error :messages="$errors->get('no_kk')" class="mt-2 text-red-700 font-medium text-xs" />
            </div>

            <!-- Password -->
            <div class="relative mb-4">
                <input id="password" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="password" name="password" required autocomplete="new-password" placeholder="Password" />
                <div class="absolute right-0 top-3 text-gray-800"><i class="fa-solid fa-lock"></i></div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-700 font-medium text-xs" />
            </div>

            <!-- Confirm Password -->
            <div class="relative mb-8">
                <input id="password_confirmation" class="block w-full border-0 border-b-2 border-gray-800 bg-transparent px-0 py-2 text-gray-900 placeholder-gray-700 focus:ring-0 focus:border-gray-900 font-medium" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password" />
                <div class="absolute right-0 top-3 text-gray-800"><i class="fa-solid fa-lock"></i></div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-700 font-medium text-xs" />
            </div>

            <!-- Register Button -->
            <div class="mb-4">
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow text-sm font-bold text-white bg-[#152238] hover:bg-[#1e3a5f] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#152238] transition-colors">
                    Register
                </button>
            </div>
            
            <div class="text-center text-sm font-medium text-gray-800">
                Already registered? 
                <a href="{{ route('login') }}" class="font-bold text-gray-900 hover:underline">Login here</a>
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
