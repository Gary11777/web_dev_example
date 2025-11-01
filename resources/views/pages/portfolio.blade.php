@extends('layouts.app')

@section('title', 'Portfolio - SiteStar.by')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Portfolio</h1>
                <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                    Showcasing our recent projects and successful web development solutions
                </p>
            </div>
        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">E-Commerce Platform</h3>
                        <p class="text-gray-600 mb-4">
                            Full-featured online store with shopping cart, payment integration, and admin dashboard.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Laravel</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Vue.js</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Tailwind CSS</span>
                        </div>
                        <a href="#" class="text-blue-600 font-semibold hover:text-blue-700">View Details →</a>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-purple-400 to-purple-600"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Business Website</h3>
                        <p class="text-gray-600 mb-4">
                            Modern corporate website with responsive design, contact forms, and service pages.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Laravel</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Tailwind CSS</span>
                        </div>
                        <a href="#" class="text-blue-600 font-semibold hover:text-blue-700">View Details →</a>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-green-400 to-green-600"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Web Application</h3>
                        <p class="text-gray-600 mb-4">
                            Custom web application with user authentication, data management, and reporting features.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Laravel</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Vue.js</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">MySQL</span>
                        </div>
                        <a href="#" class="text-blue-600 font-semibold hover:text-blue-700">View Details →</a>
                    </div>
                </div>

                <!-- Project 4 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-orange-400 to-orange-600"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Blog Platform</h3>
                        <p class="text-gray-600 mb-4">
                            Content management system with blog features, categories, tags, and comment system.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Laravel</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Tailwind CSS</span>
                        </div>
                        <a href="#" class="text-blue-600 font-semibold hover:text-blue-700">View Details →</a>
                    </div>
                </div>

                <!-- Project 5 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-pink-400 to-pink-600"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Dashboard Application</h3>
                        <p class="text-gray-600 mb-4">
                            Administrative dashboard with analytics, data visualization, and user management.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Laravel</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Vue.js</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Charts.js</span>
                        </div>
                        <a href="#" class="text-blue-600 font-semibold hover:text-blue-700">View Details →</a>
                    </div>
                </div>

                <!-- Project 6 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gradient-to-br from-indigo-400 to-indigo-600"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">API Development</h3>
                        <p class="text-gray-600 mb-4">
                            RESTful API development with documentation, authentication, and third-party integrations.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Laravel</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">REST API</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Documentation</span>
                        </div>
                        <a href="#" class="text-blue-600 font-semibold hover:text-blue-700">View Details →</a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <p class="text-gray-600 mb-6">Interested in working with us?</p>
                <a href="{{ route('contact') }}"
                    class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                    Start Your Project
                </a>
            </div>
        </div>
    </section>
@endsection