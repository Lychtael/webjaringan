<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'NetworkGarden' }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono&family=Fraunces:opsz,wght@9..144,700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .mono { font-family: 'JetBrains Mono', monospace; }
        .serif { font-family: 'Fraunces', serif; }
        
        /* Smooth scroll untuk navigasi garden */
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-[#fdfcfb] text-[#37352f] antialiased">

    <nav class="max-w-[1440px] mx-auto px-8 md:px-16 lg:px-24 py-10 flex justify-between items-center">
        <a href="/" class="text-2xl font-bold tracking-tight hover:text-green-800 transition">
            NetworkGarden<span class="text-green-600">_</span>
        </a>
        
        <div class="flex items-center space-x-8">
            <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-500">
                <a href="/" class="hover:text-black transition">Notes</a>
                <a href="#" class="hover:text-black transition">Toolkit</a>
                <a href="#" class="hover:text-black transition">Socials</a>
            </div>

            <div class="flex items-center space-x-6 border-l pl-8 border-gray-200">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-green-700 hover:underline">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-400 hover:text-red-600 transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-black transition">Login</a>
                    <a href="{{ route('register') }}" class="text-sm px-5 py-2 bg-[#1a1a1a] text-white rounded-full hover:bg-green-800 transition">Join</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="max-w-[1440px] mx-auto px-8 md:px-16 lg:px-24 py-24 mt-20 border-t border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="text-left">
                <p class="text-lg font-semibold text-[#1a1a1a]">NetworkGarden_</p>
                <p class="text-sm text-gray-400 mt-1">Gudang catatan oprek jaringan & digital garden casual.</p>
            </div>
            
            <div class="text-sm text-gray-400">
                Dibuat dengan ☕ dan kabel LAN. Follow me on 
                <a href="https://youtube.com/..." class="text-[#1a1a1a] font-medium underline decoration-green-300 hover:decoration-green-600 transition">YouTube</a>
            </div>
        </div>
        
        <div class="mt-12 pt-8 border-t border-gray-50 text-center">
            <p class="text-[10px] uppercase tracking-widest text-gray-300">© {{ date('Y') }} KANJUT</p>
        </div>
    </footer>

</body>
</html>