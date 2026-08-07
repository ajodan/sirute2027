<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#f8f7fa]">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ManageRT') }} - Vuexy Admin</title>

        <!-- Fonts: Public Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#4B465C] bg-[#F8F7FA] min-h-screen selection:bg-[#7367F0] selection:text-white">
        <div class="flex h-screen overflow-hidden bg-[#F8F7FA]">
            <!-- Vuexy Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Workspace Container -->
            <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden md:ml-64 bg-[#F8F7FA]">
                <!-- Vuexy Top Navbar -->
                @include('layouts.navigation')

                <!-- Page Main Content Area -->
                <main class="w-full grow px-4 sm:px-6 lg:px-8 py-6">
                    @if (session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-[#28C76F]/10 border border-[#28C76F]/30 text-[#28C76F] flex items-center justify-between shadow-vuexy-sm">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-[#28C76F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="text-sm font-medium">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 p-4 rounded-xl bg-[#EA5455]/10 border border-[#EA5455]/30 text-[#EA5455] flex items-center justify-between shadow-vuexy-sm">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-[#EA5455]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="text-sm font-medium">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    @if (isset($header))
                        <header class="mb-6 bg-white rounded-xl p-5 shadow-vuexy-sm border border-slate-200/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                {{ $header }}
                            </div>
                        </header>
                    @endif
                    
                    {{ $slot }}
                </main>

                <!-- Vuexy Footer -->
                <footer class="mt-auto py-4 px-6 bg-white border-t border-slate-200/60 text-xs text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-2">
                    <div>
                        © {{ date('Y') }} <span class="font-semibold text-[#7367F0]">ManageRT</span> • Designed with Vuexy Theme
                    </div>
                    <div class="flex items-center gap-4 text-slate-400">
                        <span>Sistem Informasi Rukun Tetangga</span>
                    </div>
                </footer>
            </div>
        </div>

        @stack('scripts')

        <!-- Global 5x Photo Zoom on Mouse Hover -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let zoomBox = document.getElementById('warga-photo-zoom-box');
                if (!zoomBox) {
                    zoomBox = document.createElement('div');
                    zoomBox.id = 'warga-photo-zoom-box';
                    zoomBox.className = 'fixed z-[99999] pointer-events-none hidden transition-all duration-200 ease-out transform scale-95 opacity-0';
                    zoomBox.innerHTML = `
                        <div class="p-2 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border-2 border-indigo-500/40 flex flex-col items-center">
                            <img id="warga-photo-zoom-img" src="" class="w-56 h-56 object-cover rounded-xl shadow-md border border-indigo-100">
                            <span class="text-[10px] font-extrabold text-indigo-700 mt-2 px-2.5 py-0.5 bg-indigo-50 rounded-full border border-indigo-100 flex items-center gap-1">
                                🔍 Foto Warga (Zoom 5x)
                            </span>
                        </div>
                    `;
                    document.body.appendChild(zoomBox);
                }

                const zoomImg = document.getElementById('warga-photo-zoom-img');

                function getTargetImage(e) {
                    return e.target.closest('.warga-photo-zoom, img[src*="uploads/warga_photos"]');
                }

                document.addEventListener('mouseover', function(e) {
                    const target = getTargetImage(e);
                    if (target && target.src) {
                        zoomImg.src = target.src;
                        zoomBox.classList.remove('hidden');
                        requestAnimationFrame(() => {
                            zoomBox.classList.remove('scale-95', 'opacity-0');
                            zoomBox.classList.add('scale-100', 'opacity-100');
                        });
                        positionZoom(e);
                    }
                });

                document.addEventListener('mousemove', function(e) {
                    const target = getTargetImage(e);
                    if (target) {
                        positionZoom(e);
                    }
                });

                document.addEventListener('mouseout', function(e) {
                    const target = getTargetImage(e);
                    if (target) {
                        zoomBox.classList.remove('scale-100', 'opacity-100');
                        zoomBox.classList.add('scale-95', 'opacity-0');
                        setTimeout(() => {
                            if (zoomBox.classList.contains('opacity-0')) {
                                zoomBox.classList.add('hidden');
                            }
                        }, 150);
                    }
                });

                function positionZoom(e) {
                    const padding = 20;
                    let left = e.clientX + padding;
                    let top = e.clientY - 110;

                    if (left + 250 > window.innerWidth) {
                        left = e.clientX - 260;
                    }
                    if (top < 10) top = 10;
                    if (top + 270 > window.innerHeight) {
                        top = window.innerHeight - 280;
                    }

                    zoomBox.style.left = left + 'px';
                    zoomBox.style.top = top + 'px';
                }
            });
        </script>
    </body>
</html>

