<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F8F7FA]">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ManageRT') }} - Portal</title>

        <!-- Fonts: Public Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#4B465C] bg-[#F8F7FA] min-h-screen flex items-center justify-center p-4 selection:bg-[#7367F0] selection:text-white relative overflow-x-hidden">
        
        <!-- Vuexy Decorative Soft Gradient Circles -->
        <div class="fixed -top-24 -left-24 w-96 h-96 bg-[#7367F0]/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="fixed -bottom-24 -right-24 w-96 h-96 bg-[#28C76F]/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Auth Card Container -->
        <div class="w-full max-w-md my-8 relative z-10">
            <!-- Brand Logo Header -->
            <div class="text-center mb-6">
                <a href="/" class="inline-flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#7367F0] to-[#8F85F3] flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-[#7367F0]/30 group-hover:scale-105 transition-transform">
                        M
                    </div>
                    <span class="text-2xl font-bold text-[#4B465C] tracking-tight">Manage<span class="text-[#7367F0]">RT</span></span>
                </a>
            </div>

            <!-- Main Auth Content Slot -->
            <div class="bg-white rounded-2xl shadow-vuexy border border-slate-200/80 p-8 sm:p-10 transition-all">
                {{ $slot }}
            </div>

            <!-- Footer Note -->
            <div class="text-center mt-6 text-xs text-slate-400">
                © {{ date('Y') }} ManageRT • Powered by Vuexy Theme
            </div>
        </div>
    </body>
</html>

