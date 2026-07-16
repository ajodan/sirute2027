<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-soft-text bg-gradient-to-br from-[#eef2f3] to-[#8e9eab] bg-fixed selection:bg-soft-primary selection:text-white">
        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content -->
            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden md:ml-60">
                <!-- Top Navbar -->
                @include('layouts.navigation')

                <!-- Page Content -->
                <main class="w-full grow p-6">
                    @if (isset($header))
                        <header class="mb-6 bg-white/60 backdrop-blur-md rounded-xl p-4 shadow-sm border border-white/50">
                            {{ $header }}
                        </header>
                    @endif
                    
                    {{ $slot }}
                </main>
            </div>
        </div>
        @stack('scripts')
        
        <style>
            /* Custom Scrollbar for Light Theme */
            ::-webkit-scrollbar { width: 8px; height: 8px; }
            ::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.2); border-left: 1px solid rgba(255, 255, 255, 0.3); }
            ::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.5); border-radius: 4px; }
            ::-webkit-scrollbar-thumb:hover { background: #60a5fa; }
        </style>
    </body>
</html>
