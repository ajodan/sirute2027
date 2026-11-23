<nav x-data="{ open: false, notifOpen: false, profileOpen: false }"
    class="sticky top-4 z-30 mx-4 sm:mx-6 lg:mx-8 mt-4 bg-white/90 backdrop-blur-md rounded-xl shadow-vuexy-sm border border-slate-200/60 transition-all duration-200">
    <div class="px-4 sm:px-5 py-2.5">
        <div class="flex items-center justify-between h-11">
            <!-- Left Side: Search Bar / Quick Toggle -->
            <div class="flex items-center gap-3">
                <!-- Mobile Hamburger Toggle -->
                <button @click="open = !open"
                    class="md:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Vuexy Search Bar Input -->
                <div
                    class="hidden sm:flex items-center text-slate-400 gap-2 bg-[#F8F7FA] px-3.5 py-1.5 rounded-lg border border-slate-200/80 w-64 md:w-80">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span class="text-xs text-slate-400">Cari fitur, warga, layanan...</span>
                    <span
                        class="ml-auto text-[10px] bg-white px-1.5 py-0.5 rounded border border-slate-200 text-slate-400 font-medium">⌘K</span>
                </div>
            </div>

            <!-- Right Side: Actions, Notifications, Profile -->
            <div class="flex items-center gap-3">
                @php
                    $unreadNotifs = Auth::user()->notifikasis()->where('is_read', false)->get();
                @endphp

                <!-- Vuexy Notification Icon -->
                <div class="relative" x-data="{ notifDropdown: false }">
                    <button @click="notifDropdown = !notifDropdown"
                        class="relative p-2 text-slate-500 hover:text-[#7367F0] hover:bg-[#7367F0]/10 rounded-lg transition-colors focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if($unreadNotifs->count() > 0)
                            <span
                                class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-[#EA5455] text-[10px] font-bold text-white shadow-sm">
                                {{ $unreadNotifs->count() }}
                            </span>
                        @endif
                    </button>

                    <!-- Notifications Dropdown Menu -->
                    <div x-show="notifDropdown" @click.away="notifDropdown = false" x-transition
                        class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-vuexy border border-slate-200/80 overflow-hidden z-50">
                        <div
                            class="px-4 py-3 bg-[#F8F7FA] border-b border-slate-200/80 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-[#4B465C]">Notifikasi</h3>
                            @if($unreadNotifs->count() > 0)
                                <span class="badge-vuexy-primary text-[10px]">{{ $unreadNotifs->count() }} Baru</span>
                            @endif
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            @forelse($unreadNotifs->take(5) as $notif)
                                <div class="p-3.5 hover:bg-[#7367F0]/5 transition-colors">
                                    <div class="font-medium text-xs text-[#4B465C]">{{ $notif->judul }}</div>
                                    <div class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $notif->pesan }}</div>
                                    <div class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $notif->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-xs text-slate-400 text-center flex flex-col items-center gap-2">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                        </path>
                                    </svg>
                                    Tidak ada notifikasi baru
                                </div>
                            @endforelse
                        </div>
                        @if($unreadNotifs->count() > 0)
                            <div class="p-2 bg-[#F8F7FA] border-t border-slate-200/80 text-center">
                                <form action="{{ route('notifikasi.markAllRead') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8]">Tandai Semua
                                        Dibaca</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Divider -->
                <div class="h-6 w-[1px] bg-slate-200"></div>

                <!-- Vuexy Profile Dropdown Trigger -->
                <div class="relative" x-data="{ userMenu: false }">
                    <button @click="userMenu = !userMenu"
                        class="flex items-center gap-3 p-1 rounded-lg hover:bg-slate-100 transition-colors focus:outline-none">
                        <div class="relative">
                            <div
                                class="w-9 h-9 rounded-full bg-[#7367F0] text-white flex items-center justify-center font-bold text-sm shadow-md shadow-[#7367F0]/30">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span
                                class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-[#28C76F] border-2 border-white rounded-full"></span>
                        </div>
                        <div class="hidden sm:block text-left">
                            <div class="text-xs font-semibold text-[#4B465C] leading-tight">{{ Auth::user()->name }}
                            </div>
                            <div class="text-[10px] text-[#7367F0] font-bold uppercase tracking-wider">
                                {{ Auth::user()->role_id == 1 ? 'Superadmin' : (Auth::user()->role_id == 2 ? 'Bendahara RW' : (Auth::user()->role_id == 5 ? 'Bendahara RT' : (Auth::user()->role_id == 3 ? 'Admin RT' : 'Warga'))) }}
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 hidden sm:block" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <!-- User Dropdown Menu -->
                    <div x-show="userMenu" @click.away="userMenu = false" x-transition
                        class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-vuexy border border-slate-200/80 py-2 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-semibold text-[#4B465C]">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2 px-4 py-2 text-xs text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Pengaturan Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-2 px-4 py-2 text-xs text-[#EA5455] hover:bg-[#EA5455]/10 transition-colors text-left">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>