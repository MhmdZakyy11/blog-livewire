<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(3deg); }
            }
            @keyframes gradient-shift {
                0%, 100% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
            }
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }
            .animate-gradient {
                background-size: 200% 200%;
                animation: gradient-shift 10s ease infinite;
            }
            .pattern-dots {
                background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
                background-size: 20px 20px;
            }
        </style>
    </head>
    <body class="font-['Inter'] antialiased">
        <div class="min-h-screen flex flex-col lg:grid lg:grid-cols-2">
            <!-- Left Column: Branding & Visuals (Hidden on Mobile) -->
            <div class="hidden lg:flex relative flex-col justify-between bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 animate-gradient text-white p-12 overflow-hidden">
                <!-- Decorative Pattern -->
                <div class="absolute inset-0 pattern-dots opacity-30"></div>
                
                <!-- Floating Shapes -->
                <div class="absolute top-20 left-20 w-32 h-32 bg-white/10 rounded-full blur-2xl animate-float"></div>
                <div class="absolute bottom-20 right-20 w-40 h-40 bg-pink-300/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
                <div class="absolute top-1/2 left-1/3 w-24 h-24 bg-purple-300/20 rounded-full blur-2xl animate-float" style="animation-delay: 4s;"></div>
                
                <div class="relative z-10 space-y-6 max-w-lg">
                    <div class="space-y-2">
                        <div class="inline-block px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm font-semibold">
                        </div>
                    </div>
                    <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight leading-tight">
                        Wujudkan Ide Kreatifmu dalam <span class="text-yellow-300">DevJournal</span>
                    </h1>
                    <p class="text-xl text-white/90 leading-relaxed">
                        Tulis, berbagi, dan jelajahi ribuan cerita menarik dari komunitas penulis dan pembaca di seluruh Indonesia.
                    </p>
                    <div class="flex items-center space-x-8 pt-4">
                       
                    </div>
                </div>
                
                <div class="relative z-10 flex items-center justify-between text-sm text-white/70">
                    <div>© {{ date('Y') }} DevJournal. Semua hak dilindungi.</div>
                    <div class="flex items-center space-x-4">
                        <a href="#" class="hover:text-white transition-colors">Privasi</a>
                        <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>

            <!-- Right Column: Form -->
            <div class="flex-1 flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-12 relative overflow-hidden">
                <!-- Decorative Elements for Mobile -->
                <div class="lg:hidden absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500"></div>
                
                <div class="w-full max-w-md">
                    <div class="bg-white rounded-2xl shadow-xl p-8 sm:p-10 border border-gray-200/50 backdrop-blur-sm">
                        {{ $slot }}
                    </div>
                    
                    <!-- Footer for Mobile -->
                    <div class="lg:hidden mt-8 text-center text-sm text-gray-600">
                        © {{ date('Y') }} {{ config('app.name', 'DevJournal') }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
