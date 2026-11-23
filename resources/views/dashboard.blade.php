<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-soft-900 border border-white/50 overflow-hidden shadow-glass sm:rounded-lg">
                <div class="p-6 text-slate-800">
                    <p class="mb-4">admin@blokc.web.id:~# ./status_check.sh</p>
                    <p class="mb-4 text-soft-text">[{{ date('Y-m-d H:i:s') }}] System initialized successfully.</p>
                    <p class="mb-2">> Welcome back, <span class="font-bold">{{ Auth::user()->name }}</span>.</p>
                    <p class="mb-2">> Access Level: <span
                            class="uppercase font-bold">{{ Auth::user()->role_id == 1 ? 'SUPERADMIN' : (Auth::user()->role_id == 2 ? 'BENDAHARA' : (Auth::user()->role_id == 3 ? 'ADMIN' : 'WARGA')) }}</span>
                    </p>
                    <p class="mb-2">> Select an operation from the sidebar menu to proceed.</p>
                    <p class="mt-6 animate-pulse">_</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>