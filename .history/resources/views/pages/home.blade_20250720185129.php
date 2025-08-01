@extends('layouts.main')

@section('title', 'Home')

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <!-- Hero Content -->
            <div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Tajur 6 – The Future Starts Here
                </h1>
                <p class="text-lg md:text-xl mb-8 text-blue-100">
                    Shaping bright minds, building strong character, and aiming for the stars — because at Tajur 6, learning isn't just about schoolwork, it's about growing into future leaders.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#about" class="bg-white text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-md font-medium text-lg transition duration-300">
                        Our Profile
                    </a>
                    <a href="#contact" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-600 px-6 py-3 rounded-md font-medium text-lg transition duration-300">
                        Contact Us
                    </a>
                </div>
            </div>
            
            <!-- Hero Animation -->
            <div class="hidden lg:flex lg:justify-center lg:items-center">
                <div class="relative w-full max-w-md">
                    <lottie-player 
                        src="https://assets2.lottiefiles.com/packages/lf20_1cazwtnc.json" 
                        background="transparent" 
                        speed="1" 
                        style="width: 100%;" 
                        loop 
                        autoplay>
                    </lottie-player>
                </div>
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
@endsection

@section('content')
<!-- About Section -->
<section id="about" class="py-12 md:py-20">
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 dark:text-white">Welcome to Tajur 6</h2>
        <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
            Providing quality education and nurturing young talents since 1985
        </p>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h3 class="text-2xl font-bold mb-4 text-blue-600 dark:text-blue-400">Our Vision</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6">
                    To be a leading educational institution that produces graduates who excel academically, 
                    demonstrate strong character, and are prepared to contribute positively to society.
                </p>
                
                <h3 class="text-2xl font-bold mb-4 text-blue-600 dark:text-blue-400">Our Mission</h3>
                <ul class="list-disc pl-5 text-gray-600 dark:text-gray-300 space-y-2">
                    <li>Provide a safe and supportive learning environment</li>
                    <li>Deliver high-quality education through innovative teaching methods</li>
                    <li>Foster character development and leadership skills</li>
                    <li>Encourage critical thinking and problem-solving abilities</li>
                    <li>Promote community engagement and social responsibility</li>
                </ul>
            </div>
            
            <div class="rounded-lg overflow-hidden shadow-lg">
                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                     alt="School building" 
                     class="w-full h-auto">
            </div>
        </div>
    </div>
</section>

<!-- Academic Programs -->
<section class="py-12 md:py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 dark:text-white">Academic Excellence</h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Discover our comprehensive academic programs designed to develop well-rounded students
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Program 1 -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
                <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Core Curriculum</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Our curriculum meets and exceeds national standards, focusing on mathematics, science, language arts, social studies, and physical education.
                </p>
            </div>
            
            <!-- Program 2 -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
                <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Extracurricular Activities</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    We offer a wide range of after-school programs including sports, arts, music, robotics, and academic clubs to develop students' talents and interests.
                </p>
            </div>
            
            <!-- Program 3 -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
                <div class="bg-blue-100 dark:bg-blue-900 rounded-full p-3 w-16 h-16 flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-white">Student Support</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Our dedicated counselors and support staff ensure every student receives the guidance and resources they need to succeed academically and personally.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Latest Achievements -->
<section class="py-12 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800 dark:text-white">Latest Achievements</h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Celebrating the success of our students and school community
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Achievement 1 -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md overflow-hidden">
                <div class="h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Science competition" 
                         class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <span class="text-sm text-blue-600 dark:text-blue-400 font-medium">Science</span>
                    <h3 class="text-xl font-semibold my-2 text-gray-800 dark:text-white">National Science Olympiad Winners</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Our students secured first place in the National Science Olympiad, demonstrating exceptional knowledge and innovation.
                    </p>
                </div>
            </div>
            
            <!-- Achievement 2 -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md overflow-hidden">
                <div class="h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1540479859555-17af45c78602?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Sports event" 
                         class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <span class="text-sm text-blue-600 dark:text-blue-400 font-medium">Sports</span>
                    <h3 class="text-xl font-semibold my-2 text-gray-800 dark:text-white">Regional Basketball Champions</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Our basketball team claimed the regional championship title after an undefeated season, showcasing teamwork and determination.
                    </p>
                </div>
            </div>
            
            <!-- Achievement 3 -->
            <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md overflow-hidden">
                <div class="h-48 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1492538368677-f6e0afe31dcc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                         alt="Art exhibition" 
                         class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <span class="text-sm text-blue-600 dark:text-blue-400 font-medium">Arts</span>
                    <h3 class="text-xl font-semibold my-2 text-gray-800 dark:text-white">Student Art Exhibition</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Our annual student art exhibition received widespread acclaim, with several pieces selected for display at the National Gallery.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-10">
            <a href="{{ route('news.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                View All News
                <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-12 md:py-20 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Our School at a Glance</h2>
            <p class="text-lg text-blue-100 max-w-3xl mx-auto">
                Building a community of learners, achievers, and future leaders
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">500+</div>
                <p class="text-blue-100">Students</p>
            </div>
            
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">50+</div>
                <p class="text-blue-100">Dedicated Teachers</p>
            </div>
            
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">20+</div>
                <p class="text-blue-100">Extracurricular Activities</p>
            </div>
            
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">95%</div>
                <p class="text-blue-100">Graduation Rate</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section id="contact" class="py-12 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="p-8 md:p-12">
                    <h2 class="text-3xl font-bold mb-4 text-gray-800 dark:text-white">Ready to Join Our School?</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-6">
                        We're excited to welcome new students to our community. Get in touch with us to schedule a visit or learn more about our admission process.
                    </p>
                    <form>
                        <div class="mb-4">
                            <input type="text" placeholder="Full Name" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="mb-4">
                            <input type="email" placeholder="Email Address" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="mb-4">
                            <input type="tel" placeholder="Phone Number" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="mb-6">
                            <textarea placeholder="Message" rows="4" class="w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-md transition duration-300">
                            Send Message
                        </button>
                    </form>
                </div>
                <div class="hidden md:block relative">
                    <img src="https://images.unsplash.com/photo-1627556704290-2b1f5853ff78?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" 
                         alt="School campus" 
                         class="absolute inset-0 h-full w-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection 