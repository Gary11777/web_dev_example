@extends('layouts.app')

@section('title', 'About Us - SiteStar.by')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">About SiteStar.by</h1>
                <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                    Professional web development studio dedicated to creating exceptional digital experiences
                </p>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-lg max-w-none">
                <h2 class="text-3xl font-bold mb-6">Who We Are</h2>
                <p class="text-gray-600 mb-6">
                    SiteStar.by is a professional web development studio specializing in creating modern, responsive
                    websites and web applications. We combine technical expertise with creative design to deliver solutions
                    that not only look great but also perform exceptionally.
                </p>

                <h2 class="text-3xl font-bold mb-6 mt-12">Our Mission</h2>
                <p class="text-gray-600 mb-6">
                    Our mission is to help businesses establish a strong online presence through high-quality web
                    development services. We believe in building long-term relationships with our clients by delivering
                    solutions that exceed expectations.
                </p>

                <h2 class="text-3xl font-bold mb-6 mt-12">Our Approach</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                    <div>
                        <h3 class="text-xl font-semibold mb-3">Client-Centered</h3>
                        <p class="text-gray-600">
                            We work closely with our clients to understand their needs and deliver solutions that align with
                            their business goals.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-3">Quality First</h3>
                        <p class="text-gray-600">
                            We maintain the highest standards in code quality, design, and user experience in every project
                            we undertake.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-3">Modern Technologies</h3>
                        <p class="text-gray-600">
                            We use cutting-edge technologies and best practices to ensure your website is built for the
                            future.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-3">Ongoing Support</h3>
                        <p class="text-gray-600">
                            We provide continued support and maintenance to ensure your website remains up-to-date and
                            secure.
                        </p>
                    </div>
                </div>

                <h2 class="text-3xl font-bold mb-6 mt-12">Technologies We Use</h2>
                <div class="flex flex-wrap gap-4 mb-12">
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">Laravel</span>
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">Vue.js</span>
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">Tailwind CSS</span>
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">PHP</span>
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">JavaScript</span>
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">MySQL</span>
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">Vite</span>
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">RESTful APIs</span>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('contact') }}"
                    class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                    Get in Touch
                </a>
            </div>
        </div>
    </section>
@endsection