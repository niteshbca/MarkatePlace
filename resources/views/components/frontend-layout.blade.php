<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Marketplace') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-50 flex flex-col min-h-screen">
        
        <!-- Navbar -->
        <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center">
                            <span class="font-bold text-2xl text-blue-600 tracking-tight">Marketplace.</span>
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 hover:text-blue-600 font-medium">Dashboard</a>
                                <a href="{{ route('products.create') }}" class="ml-4 px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold rounded-full shadow-sm text-sm transition transition-all duration-200 shadow-md">
                                    Sell Output
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-gray-700 font-medium hover:text-blue-600 underline">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 font-medium hover:text-blue-600 underline">Register</a>
                                @endif
                                <a href="{{ route('login') }}" class="ml-4 px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold rounded-full text-sm shadow-md hover:shadow-lg transition">
                                    + Sell
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white mt-12 py-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between">
                <div class="mb-6 md:mb-0">
                    <span class="font-bold text-2xl tracking-tight text-white">Marketplace.</span>
                    <p class="text-gray-400 mt-2 text-sm">The best place to buy and sell locally.</p>
                </div>
                <div class="flex space-x-12">
                    <div>
                        <h4 class="font-semibold mb-3">Popular Cities</h4>
                        <ul class="text-sm text-gray-400 space-y-2">
                            <li><a href="/city/mumbai" class="hover:text-white">Mumbai</a></li>
                            <li><a href="/city/pune" class="hover:text-white">Pune</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-3">About Us</h4>
                        <ul class="text-sm text-gray-400 space-y-2">
                            <li><a href="#" class="hover:text-white">Contact</a></li>
                            <li><a href="#" class="hover:text-white">Terms</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} Marketplace. All rights reserved.
            </div>
        </footer>
    </body>
</html>
