<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiteStar.by - Professional Web Development Studio')</title>
    <meta name="description" content="@yield('description', 'SiteStar.by - Professional website creation quickly, qualitatively and at affordable prices!')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span class="text-2xl font-bold text-gray-900">Site<span class="text-blue-600">Star</span>.by</span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition-colors {{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('prices') }}" class="text-gray-700 hover:text-blue-600 transition-colors {{ request()->routeIs('prices') ? 'text-blue-600 font-semibold' : '' }}">
                        Prices
                    </a>
                    <a href="{{ route('portfolio') }}" class="text-gray-700 hover:text-blue-600 transition-colors {{ request()->routeIs('portfolio') ? 'text-blue-600 font-semibold' : '' }}">
                        Portfolio
                    </a>
                    <a href="{{ route('contact') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Contact Us
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-600 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-4 pt-2 pb-4 space-y-2">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    Home
                </a>
                <a href="{{ route('prices') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('prices') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    Prices
                </a>
                <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('portfolio') ? 'bg-blue-50 text-blue-600 font-semibold' : '' }}">
                    Portfolio
                </a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg bg-blue-600 text-white text-center hover:bg-blue-700">
                    Contact Us
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span class="text-2xl font-bold text-white">Site<span class="text-blue-500">Star</span>.by</span>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Professional web development studio providing high-quality website creation, SEO optimization, and digital marketing services.
                    </p>
                    <p class="text-sm text-gray-500">
                        © {{ date('Y') }} SiteStar.by Web Design Studio. All rights reserved.
                    </p>
                </div>

                <div>
                    <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-500 transition-colors">Home</a></li>
                        <li><a href="{{ route('prices') }}" class="hover:text-blue-500 transition-colors">Prices</a></li>
                        <li><a href="{{ route('portfolio') }}" class="hover:text-blue-500 transition-colors">Portfolio</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-blue-500 transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-semibold mb-4">Contact</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <a href="tel:+375291725872" class="hover:text-blue-500 transition-colors">+375 29 172-58-72</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
