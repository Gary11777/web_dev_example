@extends('layouts.app')

@section('title', 'Portfolio - SiteStar.by')
@section('description', 'View our portfolio of successful website projects. Quality websites for businesses across Belarus.')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold mb-6">Our Portfolio</h1>
        <p class="text-xl text-blue-100 max-w-3xl mx-auto">
            Discover the websites we've created for businesses across various industries
        </p>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl sm:text-5xl font-bold text-blue-600 mb-2">50+</div>
                <div class="text-gray-600 font-medium">Projects Completed</div>
            </div>
            <div>
                <div class="text-4xl sm:text-5xl font-bold text-blue-600 mb-2">45+</div>
                <div class="text-gray-600 font-medium">Happy Clients</div>
            </div>
            <div>
                <div class="text-4xl sm:text-5xl font-bold text-blue-600 mb-2">10+</div>
                <div class="text-gray-600 font-medium">Years Experience</div>
            </div>
            <div>
                <div class="text-4xl sm:text-5xl font-bold text-blue-600 mb-2">100%</div>
                <div class="text-gray-600 font-medium">Client Satisfaction</div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'Real Estate', 'desc' => 'Property Agency Website', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'colors' => 'from-blue-500 to-indigo-600'],
                ['title' => 'E-Commerce', 'desc' => 'Online Store', 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z', 'colors' => 'from-green-500 to-emerald-600'],
                ['title' => 'Education', 'desc' => 'Educational Platform', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'colors' => 'from-purple-500 to-pink-600'],
                ['title' => 'Restaurant', 'desc' => 'Restaurant Website', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'colors' => 'from-orange-500 to-red-600'],
                ['title' => 'Consulting', 'desc' => 'Business Consulting', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z', 'colors' => 'from-cyan-500 to-blue-600'],
                ['title' => 'Healthcare', 'desc' => 'Medical Center', 'icon' => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'colors' => 'from-yellow-500 to-orange-600'],
            ] as $item)
            <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-2">
                <div class="h-64 bg-gradient-to-br {{ $item['colors'] }} flex items-center justify-center">
                    <div class="text-center text-white p-8">
                        <svg class="w-20 h-20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                        </svg>
                        <h3 class="text-2xl font-bold">{{ $item['title'] }}</h3>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $item['desc'] }}</h3>
                    <p class="text-gray-600 mb-4">Modern website with responsive design and SEO optimization.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">Design</span>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">SEO</span>
                        <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-3 py-1 rounded-full">Responsive</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-blue-600 to-indigo-700">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-6">Ready to Start Your Project?</h2>
        <p class="text-xl text-blue-100 mb-8">Let's create something amazing together</p>
        <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4">
            <a href="tel:+375291725872" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-blue-50 transition-all transform hover:scale-105 shadow-xl">
                Call Now: +375 29 172-58-72
            </a>
            <a href="{{ route('contact') }}" class="bg-blue-500/30 backdrop-blur-sm text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-blue-500/50 transition-all border-2 border-white/30">
                Contact Us
            </a>
        </div>
    </div>
</section>
@endsection
