@extends('layouts.main')

@section('title', $title ?? 'Under Construction')

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">{{ $title ?? 'Under Construction' }}</h1>
            <p class="text-lg md:text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
                {{ $message ?? 'We\'re working on something amazing. Please check back soon!' }}
            </p>
        </div>
    </div>
    
    <!-- Wave Shape Divider -->
    <div class="relative h-16 md:h-24">
        <svg class="absolute bottom-0 w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#F9FAFB" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-5xl mx-auto">
        <!-- Under Construction Content -->
        <div class="flex flex-col md:flex-row items-center justify-center gap-8 md:gap-16">
            <!-- Animation -->
            <div class="w-full md:w-1/2 relative">
                <div class="construction-animation">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" class="w-full h-auto">
                        <!-- Gear 1 -->
                        <g class="gear-rotate">
                            <circle cx="70" cy="90" r="40" fill="#2563EB" opacity="0.2" />
                            <path d="M70,50 L70,40 L80,40 L80,50 L70,50 Z M70,130 L70,140 L80,140 L80,130 L70,130 Z M50,90 L40,90 L40,100 L50,100 L50,90 Z M100,90 L110,90 L110,100 L100,100 L100,90 Z M55,65 L45,55 L52,48 L62,58 L55,65 Z M85,115 L95,125 L102,118 L92,108 L85,115 Z M85,65 L95,55 L102,62 L92,72 L85,65 Z M55,115 L45,125 L52,132 L62,122 L55,115 Z" fill="#2563EB" />
                            <circle cx="70" cy="90" r="15" fill="#F9FAFB" />
                            <circle cx="70" cy="90" r="10" fill="#2563EB" />
                        </g>
                        
                        <!-- Gear 2 -->
                        <g class="gear-rotate-reverse">
                            <circle cx="130" cy="90" r="35" fill="#2563EB" opacity="0.2" />
                            <path d="M130,55 L130,45 L140,45 L140,55 L130,55 Z M130,125 L130,135 L140,135 L140,125 L130,125 Z M110,90 L100,90 L100,100 L110,100 L110,90 Z M160,90 L170,90 L170,100 L160,100 L160,90 Z M115,70 L105,60 L112,53 L122,63 L115,70 Z M145,110 L155,120 L162,113 L152,103 L145,110 Z M145,70 L155,60 L162,67 L152,77 L145,70 Z M115,110 L105,120 L112,127 L122,117 L115,110 Z" fill="#2563EB" />
                            <circle cx="130" cy="90" r="12" fill="#F9FAFB" />
                            <circle cx="130" cy="90" r="8" fill="#2563EB" />
                        </g>
                        
                        <!-- Construction Elements -->
                        <g class="construction-elements">
                            <!-- Worker -->
                            <circle cx="100" cy="150" r="20" fill="#3B82F6" />
                            <circle cx="100" cy="110" r="15" fill="#F9FAFB" />
                            <path d="M85,150 L115,150 L115,170 L85,170 Z" fill="#1D4ED8" />
                            <path d="M95,130 L105,130 L105,150 L95,150 Z" fill="#2563EB" />
                            <circle cx="95" cy="105" r="2" fill="#1F2937" />
                            <circle cx="105" cy="105" r="2" fill="#1F2937" />
                            <path d="M97,115 C98,118 102,118 103,115" fill="none" stroke="#1F2937" stroke-width="1.5" />
                            
                            <!-- Hard hat -->
                            <path d="M85,100 C85,90 115,90 115,100" fill="#FBBF24" stroke="#F59E0B" stroke-width="1" />
                        </g>
                    </svg>
                </div>
                
                <!-- Progress Bar -->
                <div class="mt-8 mb-4">
                    <div class="w-full bg-gray-200 rounded-full h-4 dark:bg-gray-700">
                        <div class="progress-bar bg-blue-600 h-4 rounded-full"></div>
                    </div>
                    <p class="text-sm text-gray-500 mt-2 text-center">Development progress: <span class="progress-text font-medium">0%</span></p>
                </div>
            </div>
            
            <div class="w-full md:w-1/2 text-center md:text-left">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">We're Building Something Awesome!</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-white">Exciting Content Coming Soon</h3>
                            <p class="mt-2 text-gray-600 dark:text-gray-300">We're working hard to create valuable content that will help you stay updated.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-white">Fresh Design & User Experience</h3>
                            <p class="mt-2 text-gray-600 dark:text-gray-300">We're designing an intuitive and engaging experience for you to enjoy.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-white">Feature-Rich Updates</h3>
                            <p class="mt-2 text-gray-600 dark:text-gray-300">Our team is implementing innovative features to enhance your browsing experience.</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8">
                    <a href="/" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="mr-2 -ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Return to Home
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Newsletter Section -->
        <div class="mt-16 bg-blue-50 dark:bg-gray-800 rounded-lg shadow-lg p-8">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Get Notified When We Launch</h3>
                <p class="mt-2 text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                    Subscribe to our newsletter and be the first to know when our new features go live. 
                    No spam, just important updates.
                </p>
                
                <form class="mt-6 flex flex-col sm:flex-row justify-center">
                    <input type="email" placeholder="Your email address" class="px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 flex-1 max-w-md" />
                    <button type="submit" class="mt-3 sm:mt-0 sm:ml-3 px-6 py-3 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        Notify Me
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes gear-rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    @keyframes gear-rotate-reverse {
        from { transform: rotate(0deg); }
        to { transform: rotate(-360deg); }
    }
    
    @keyframes progress-animation {
        0% { width: 5%; }
        25% { width: 25%; }
        50% { width: 40%; }
        75% { width: 65%; }
        100% { width: 75%; }
    }
    
    .gear-rotate {
        animation: gear-rotate 10s linear infinite;
        transform-origin: 70px 90px;
    }
    
    .gear-rotate-reverse {
        animation: gear-rotate-reverse 7s linear infinite;
        transform-origin: 130px 90px;
    }
    
    .construction-elements {
        animation: bounce 2s ease-in-out infinite alternate;
    }
    
    .progress-bar {
        width: 0%;
        animation: progress-animation 3s ease-in-out forwards;
    }
    
    @keyframes bounce {
        from { transform: translateY(0); }
        to { transform: translateY(-5px); }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            updateProgress();
        }, 500);
    });
    
    function updateProgress() {
        const progressBar = document.querySelector('.progress-bar');
        const progressText = document.querySelector('.progress-text');
        let progress = 0;
        
        const interval = setInterval(() => {
            progress += 1;
            
            if (progress <= 75) {
                progressBar.style.width = `${progress}%`;
                progressText.textContent = `${progress}%`;
            } else {
                clearInterval(interval);
            }
        }, 30);
    }
</script>
@endsection 