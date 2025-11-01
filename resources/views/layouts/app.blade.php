<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SiteStar.by - Professional Web Development Studio')</title>
    <meta name="description"
        content="@yield('description', 'SiteStar.by - Professional web development services. We create modern, responsive websites and web applications using Laravel, Vue.js, and Tailwind CSS.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900 antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <span class="text-2xl font-bold text-blue-600">SiteStar.by</span>
                    </a>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}"
                        class="text-gray-700 hover:text-blue-600 transition-colors {{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : '' }}">Home</a>
                    <a href="{{ route('about') }}"
                        class="text-gray-700 hover:text-blue-600 transition-colors {{ request()->routeIs('about') ? 'text-blue-600 font-semibold' : '' }}">About</a>
                    <a href="{{ route('services') }}"
                        class="text-gray-700 hover:text-blue-600 transition-colors {{ request()->routeIs('services') ? 'text-blue-600 font-semibold' : '' }}">Services</a>
                    <a href="{{ route('portfolio') }}"
                        class="text-gray-700 hover:text-blue-600 transition-colors {{ request()->routeIs('portfolio') ? 'text-blue-600 font-semibold' : '' }}">Portfolio</a>
                    <a href="{{ route('contact') }}"
                        class="text-gray-700 hover:text-blue-600 transition-colors {{ request()->routeIs('contact') ? 'text-blue-600 font-semibold' : '' }}">Contact</a>
                </div>
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-md">Home</a>
                <a href="{{ route('about') }}"
                    class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-md">About</a>
                <a href="{{ route('services') }}"
                    class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-md">Services</a>
                <a href="{{ route('portfolio') }}"
                    class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-md">Portfolio</a>
                <a href="{{ route('contact') }}"
                    class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-md">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">SiteStar.by</h3>
                    <p class="text-gray-400">Professional web development studio creating modern and efficient web
                        solutions for your business.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}"
                                class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('about') }}"
                                class="text-gray-400 hover:text-white transition-colors">About</a></li>
                        <li><a href="{{ route('services') }}"
                                class="text-gray-400 hover:text-white transition-colors">Services</a></li>
                        <li><a href="{{ route('portfolio') }}"
                                class="text-gray-400 hover:text-white transition-colors">Portfolio</a></li>
                        <li><a href="{{ route('contact') }}"
                                class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Email: info@sitestar.by</li>
                        <li>Website: www.sitestar.by</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} SiteStar.by. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Mobile menu script -->
    <script>
        document.getElementById('mobile-menu-button')?.addEventListener('click', function () {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>

</html>