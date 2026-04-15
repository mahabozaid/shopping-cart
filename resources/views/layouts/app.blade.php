<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel HMVC') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>

<body class="h-full flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <nav class="container mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}"
                    class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">
                    ModuShop
                </a>
                <div class="hidden md:flex gap-6">
                    <a href="{{ route('home') }}"
                        class="text-slate-600 hover:text-blue-600 font-medium tracking-wide">Products</a>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <a href="{{ route('cart.index') }}"
                    class="relative p-2 text-slate-600 hover:text-blue-600 transition-colors">
                    <svg class="w-6 h-6 border-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    <span
                        class="absolute top-0 right-0 h-4 w-4 bg-red-500 text-white text-[10px] flex items-center justify-center rounded-full">
                        {{ count(session('cart_items', [])) }}
                    </span>
                </a>

                @auth
                    <div class="flex items-center gap-6">
                        <span class="text-slate-600 font-medium hidden md:block">
                            Welcome, <span
                                class="font-bold text-slate-900 underline decoration-blue-500 decoration-2 underline-offset-4">{{ auth()->user()->name }}</span>
                        </span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-slate-900 text-white px-5 py-2 rounded-xl font-bold hover:bg-slate-800 transition-all shadow-sm">Logout</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="text-slate-600 hover:text-blue-600 font-medium transition-colors">Login</a>
                    <a href="{{ route('register') }}"
                        class="bg-blue-600 text-white px-5 py-2 rounded-xl font-medium hover:bg-blue-700 transition-all shadow-sm">Sign
                        Up</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-grow">
        @if(session('success'))
            <div class="container mx-auto px-4 mt-4">
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative flex items-center justify-between"
                    role="alert">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-12 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="text-slate-500">&copy; {{ date('Y') }} ModuShop - Clean HMVC Modular Architecture Demo.</p>
        </div>
    </footer>
</body>

</html>