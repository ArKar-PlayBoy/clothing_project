<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CHROME // HEARTS</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Courier+Prime:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #000;
        }
        ::-webkit-scrollbar-thumb {
            background: #333;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Selection Color */
        ::selection {
            background: #fff;
            color: #000;
        }

        body {
            transition: background-color 0.5s ease, color 0.5s ease;
        }
    </style>
</head>
<body class="bg-gray-900 text-white font-sans antialiased min-h-screen flex flex-col">

    <!-- Noise Texture Overlay -->
    <div class="fixed inset-0 pointer-events-none opacity-[0.03] bg-noise z-50"></div>

    <!-- Navigation -->
    <nav x-data="{ scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 50)"
         :class="{ 'bg-gray-900/90 backdrop-blur-md border-b border-gray-700': scrolled, 
                   'bg-transparent': !scrolled }"
         class="fixed w-full z-40 transition-all duration-500 ease-in-out">
        <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
            
            <!-- Left Menu -->
            <div class="hidden md:flex items-center space-x-8 font-mono text-xs tracking-widest-xl">
                <a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white uppercase transition-colors">Shop</a>
                <a href="{{ route('collections.index') }}" class="text-gray-300 hover:text-white uppercase transition-colors">Collections</a>
            </div>

            <!-- Logo (Center) -->
            <a href="{{ route('home') }}" 
               class="text-white font-display text-4xl tracking-widest hover:opacity-80 transition-opacity absolute left-1/2 transform -translate-x-1/2">
                CHROME
            </a>

            <!-- Right Menu -->
            <div class="flex items-center space-x-6 font-mono text-xs tracking-widest-xl">

                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-white uppercase transition-colors">Account</a>
                    @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                        <a href="{{ route('admin.products.index') }}" class="text-red-600 hover:text-red-400 transition-colors uppercase">[ADMIN]</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white uppercase transition-colors">Login</a>
                @endauth

                <a href="{{ route('cart.index') }}" class="text-gray-300 hover:text-white hover:opacity-70 transition-opacity flex items-center gap-2">
                    <span class="uppercase">Cart</span>
                    <span class="bg-white text-black px-1.5 py-0.5 text-[10px] font-bold">
                        {{ Auth::user()?->cartItems()->sum('quantity') ?? 0 }}
                    </span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-24">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                 class="fixed top-24 right-6 z-50 bg-white text-black px-6 py-4 font-mono text-xs border border-gray-200 shadow-xl uppercase tracking-wider">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                 class="fixed top-24 right-6 z-50 bg-red-600 text-white px-6 py-4 font-mono text-xs border border-red-800 shadow-xl uppercase tracking-wider">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 border-gray-700 border-t mt-20 py-16 transition-colors duration-500">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-white opacity-20 hover:opacity-100 font-display text-6xl mb-8 tracking-widest transition-opacity duration-700 select-none">CHROME HEARTS</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 font-mono text-xs tracking-widest uppercase mb-12">
                <div class="space-y-4">
                    <a href="#" class="block hover:opacity-50 transition-opacity">Instagram</a>
                    <a href="#" class="block hover:opacity-50 transition-opacity">Twitter</a>
                </div>
                <div class="space-y-4">
                    <p>Los Angeles, CA</p>
                    <p>EST. 1988</p>
                </div>
                <div class="space-y-4">
                    <a href="#" class="block hover:opacity-50 transition-opacity">Terms</a>
                    <a href="#" class="block hover:opacity-50 transition-opacity">Privacy</a>
                </div>
            </div>

            <div class="text-gray-400 text-[10px] font-mono tracking-widest">
                &copy; {{ date('Y') }} CHROME HEARTS. ALL RIGHTS RESERVED.
            </div>
        </div>
    </footer>

</body>
</html>
