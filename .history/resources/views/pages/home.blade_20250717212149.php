@extends('layouts.main')

@section('title', 'Home')

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <!-- Hero Content -->
            <div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Transform Your Business with Digital Solutions
                </h1>
                <p class="text-lg md:text-xl mb-8 text-blue-100">
                    We help businesses grow and succeed in the digital world with our innovative solutions and expert services.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#services" class="bg-white text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-md font-medium text-lg transition duration-300">
                        Our Services
                    </a>
                    <a href="#contact" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-600 px-6 py-3 rounded-md font-medium text-lg transition duration-300">
                        Contact Us
                    </a>
                </div>
            </div>
            
            <!-- Hero Animation -->
            <div class="hidden lg:flex lg:justify-center lg:items-center">
                <div id="lottie-container" class="w-full max-w-md"></div>
            </div>
        </div>
    </div>
    
    <!-- Wave Shape Divider -->
    <div class="relative h-16 md:h-24 lg:h-32">
        <svg class="absolute bottom-0 w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#F9FAFB" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>

<!-- Lottie Animation Script -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('lottie-container');
        if (container) {
            const player = document.createElement('lottie-player');
            player.setAttribute('src', 'https://lottie.host/30305-back-to-school/30305-back-to-school.json');
            player.setAttribute('background', 'transparent');
            player.setAttribute('speed', '1');
            player.setAttribute('loop', 'true');
            player.setAttribute('autoplay', 'true');
            player.style.width = '100%';
            player.style.height = '100%';
            container.appendChild(player);
        }
    });
</script>
@endsection

@section('content')
<!-- Features Section -->
<section id="features" class="py-12 md:py-20">
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 dark:text-white">Why Choose Us</h2>
        <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
            We deliver exceptional value through our expertise, dedication, and innovative approach to every project.
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Feature 1 -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
            <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Innovative Solutions</h3>
            <p class="text-gray-600 dark:text-gray-300">
                We stay ahead of the curve with cutting-edge technologies and creative approaches to solve complex problems.
            </p>
        </div>
        
        <!-- Feature 2 -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
            <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Reliable Security</h3>
            <p class="text-gray-600 dark:text-gray-300">
                We implement robust security measures to protect your data and ensure peace of mind for your business.
            </p>
        </div>
        
        <!-- Feature 3 -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
            <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Fast Performance</h3>
            <p class="text-gray-600 dark:text-gray-300">
                We optimize every aspect of our solutions to deliver lightning-fast performance and exceptional user experiences.
            </p>
        </div>
    </div>
</section>
@endsection 