<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Manage-RT') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- FontAwesome for Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Fallback Tailwind CDN if Vite/NPM is not running -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Poppins"', 'sans-serif'],
                        },
                        colors: {
                            blueforest: {
                                900: '#152238',
                                800: '#1e3a5f',
                                700: '#29527a',
                                600: '#396a9e',
                                500: '#4a82c2',
                            }
                        }
                    }
                }
            }
        </script>
    </head>
    <body class="font-sans text-gray-800 min-h-screen flex flex-col items-center justify-start selection:bg-indigo-200 selection:text-indigo-900 overflow-x-hidden overflow-y-auto relative bg-blueforest-900 m-0 p-0 scroll-smooth">
        
        <style>
            @keyframes gentle-sway {
                0%, 100% { transform: rotate(-1deg); }
                50% { transform: rotate(1deg); }
            }
            .sway-slow { animation: gentle-sway 6s ease-in-out infinite; transform-origin: bottom center; }
            .sway-fast { animation: gentle-sway 4s ease-in-out infinite; transform-origin: bottom center; }
            
            /* Custom Scrollbar for Modal if needed */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.2); border-radius: 10px; }
        </style>

        <!-- Static Vector Forest Background -->
        <div class="fixed inset-0 z-0 pointer-events-none w-full h-full bg-gradient-to-b from-blueforest-700 via-blueforest-600 to-blueforest-500">
            <!-- Background Trees (Light Blue) -->
            <svg class="absolute bottom-0 w-full h-[70vh] opacity-60" preserveAspectRatio="none" viewBox="0 0 1000 400" xmlns="http://www.w3.org/2000/svg">
                <path d="M50,400 L50,150 L40,150 L45,100 L30,100 L50,20 L70,100 L55,100 L60,150 L50,150 Z" fill="#4a82c2" />
                <path d="M150,400 L150,100 L140,100 L145,50 L130,50 L150,0 L170,50 L155,50 L160,100 L150,100 Z" fill="#4a82c2" />
                <path d="M250,400 L250,180 L235,180 L245,120 L230,120 L250,40 L270,120 L255,120 L265,180 L250,180 Z" fill="#4a82c2" />
                <path d="M400,400 L400,120 L385,120 L395,60 L380,60 L400,0 L420,60 L405,60 L415,120 L400,120 Z" fill="#4a82c2" />
                <path d="M600,400 L600,160 L585,160 L595,90 L580,90 L600,20 L620,90 L605,90 L615,160 L600,160 Z" fill="#4a82c2" />
                <path d="M750,400 L750,130 L735,130 L745,70 L730,70 L750,0 L770,70 L755,70 L765,130 L750,130 Z" fill="#4a82c2" />
                <path d="M850,400 L850,190 L835,190 L845,130 L830,130 L850,50 L870,130 L855,130 L865,190 L850,190 Z" fill="#4a82c2" />
                <path d="M950,400 L950,110 L935,110 L945,50 L930,50 L950,0 L970,50 L955,50 L965,110 L950,110 Z" fill="#4a82c2" />
            </svg>

            <!-- Midground Trees (Medium Blue) -->
            <svg class="absolute bottom-0 w-full h-[85vh] opacity-80" preserveAspectRatio="none" viewBox="0 0 1000 500" xmlns="http://www.w3.org/2000/svg">
                <!-- Trees with branches -->
                <path d="M100,500 L95,200 L70,250 L75,200 L90,150 L60,180 L70,120 L95,100 L90,50 L110,80 L105,130 L130,100 L120,160 L140,140 L115,220 L130,270 L105,250 Z" fill="#29527a" class="sway-slow"/>
                <path d="M300,500 L290,150 L250,220 L270,160 L280,80 L240,130 L260,60 L295,40 L310,70 L340,30 L320,100 L350,150 L310,180 L330,250 Z" fill="#29527a" />
                <path d="M500,500 L490,220 L450,280 L470,200 L480,120 L440,170 L460,90 L495,60 L510,100 L540,60 L520,140 L550,200 L510,230 L530,300 Z" fill="#29527a" class="sway-fast"/>
                <path d="M700,500 L690,100 L650,170 L670,110 L680,40 L640,90 L660,20 L695,0 L710,50 L740,10 L720,80 L750,130 L710,150 L730,220 Z" fill="#29527a" />
                <path d="M900,500 L895,180 L870,230 L875,180 L890,130 L860,160 L870,100 L895,80 L890,30 L910,60 L905,110 L930,80 L920,140 L940,120 L915,200 L930,250 L905,230 Z" fill="#29527a" class="sway-slow"/>
            </svg>

            <!-- Foreground Trees & Deer (Dark Blue) -->
            <svg class="absolute bottom-0 w-full h-[95vh]" preserveAspectRatio="none" viewBox="0 0 1000 600" xmlns="http://www.w3.org/2000/svg">
                <!-- Left thick trees -->
                <path d="M-20,600 L-10,100 L20,80 L40,150 L10,250 L30,600 Z" fill="#152238" />
                <path d="M180,600 L160,200 L120,280 L140,180 L150,80 L100,150 L130,50 L170,20 L190,80 L230,30 L200,120 L250,180 L195,220 L230,320 L195,600 Z" fill="#152238" />
                
                <!-- Right thick trees -->
                <path d="M820,600 L800,150 L760,230 L780,130 L790,30 L740,100 L770,0 L810,-30 L830,30 L870,-20 L840,70 L890,130 L835,170 L870,270 L835,600 Z" fill="#152238" />
                <path d="M980,600 L970,50 L1020,30 L1050,100 L1000,200 L1010,600 Z" fill="#152238" />
                
                <!-- Grass at the bottom -->
                <path d="M0,600 L0,550 Q10,500 20,570 Q30,520 40,580 Q50,530 60,560 Q70,490 80,570 Q90,520 100,580 Q110,510 120,590 Q130,540 140,570 Q150,490 160,580 Q170,530 180,570 Q190,480 200,560 Q210,540 220,580 Q230,500 240,590 Q250,520 260,570 Q270,490 280,580 Q290,510 300,570 Q310,530 320,590 Q330,480 340,570 Q350,520 360,580 Q370,500 380,560 Q390,540 400,580 Q410,490 420,570 Q430,520 440,580 Q450,500 460,590 Q470,530 480,570 Q490,480 500,580 Q510,520 520,570 Q530,500 540,580 Q550,540 560,560 Q570,490 580,580 Q590,510 600,570 Q610,530 620,590 Q630,490 640,570 Q650,510 660,580 Q670,500 680,570 Q690,540 700,590 Q710,500 720,560 Q730,520 740,580 Q750,490 760,570 Q770,530 780,590 Q790,500 800,570 Q810,540 820,580 Q830,490 840,560 Q850,520 860,580 Q870,500 880,570 Q890,530 900,590 Q910,480 920,570 Q930,540 940,580 Q950,500 960,560 Q970,520 980,590 Q990,490 1000,570 L1000,600 Z" fill="#152238" />

                <!-- Deer Silhouette in Center Left -->
                <g transform="translate(-80, 0)">
                    <path d="M360,580 C360,580 340,480 350,450 C360,420 390,420 400,430 C410,440 430,440 450,450 C470,460 490,500 480,580 C480,580 470,590 460,580 C450,570 460,500 450,500 C440,500 430,550 420,580 C410,590 390,580 400,560 C410,540 400,480 390,480 C380,480 380,560 375,580 C370,600 360,580 360,580 Z" fill="#152238" />
                    <path d="M350,450 C340,430 330,410 335,390 C340,370 355,360 360,370 C365,380 365,400 370,410 C375,420 390,420 400,430 Z" fill="#152238" />
                    <path d="M335,390 C325,380 310,360 315,350 C320,340 335,350 340,360 C345,370 345,380 335,390 Z" fill="#152238" /> <!-- Antlers part 1 -->
                    <path d="M340,370 C335,350 330,330 340,320 C350,310 355,330 350,340 C345,350 345,360 340,370 Z" fill="#152238" /> <!-- Antlers part 2 -->
                    <path d="M360,370 C365,350 370,330 380,325 C390,320 385,340 375,350 C365,360 365,370 360,370 Z" fill="#152238" /> <!-- Antlers part 3 -->
                </g>
            </svg>
        </div>

        <!-- Top Navigation Navbar -->
        <nav class="fixed top-0 w-full px-8 py-6 flex justify-between items-center z-50 bg-blueforest-900/50 backdrop-blur-sm border-b border-white/10 transition-all duration-300">
            <div class="text-white font-bold text-2xl tracking-wider">
                <a href="/">ManageRT</a>
            </div>
            <div class="hidden md:flex space-x-8 items-center text-white/90 text-sm font-medium">
                <a href="/#home" class="hover:text-white transition-colors border-b-2 border-transparent hover:border-white pb-1">Home</a>
                <a href="/#about" class="hover:text-white transition-colors border-b-2 border-transparent hover:border-white pb-1">About</a>
                <a href="/#services" class="hover:text-white transition-colors border-b-2 border-transparent hover:border-white pb-1">Services</a>
                <a href="/#contact" class="hover:text-white transition-colors border-b-2 border-transparent hover:border-white pb-1">Contact</a>
                <a href="{{ route('login') }}" class="px-6 py-2 border border-white rounded hover:bg-white hover:text-blueforest-900 transition-colors ml-4">Login</a>
            </div>
        </nav>

        <!-- Main Modal Container -->
        <div class="relative z-10 w-full flex-grow pt-24">
            {{ $slot }}
        </div>
    </body>
</html>
