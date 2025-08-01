@extends('layouts.main')

@section('title', $student->name)

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <div class="w-full md:w-1/3 flex justify-center">
                @if($student->image)
                    <div class="rounded-full overflow-hidden border-4 border-white shadow-lg w-48 h-48">
                        <img src="{{ asset('storage/' . $student->image) }}" alt="{{ $student->name }}" class="w-full h-full object-cover object-center">
                    </div>
                @else
                    <div class="rounded-full overflow-hidden border-4 border-white shadow-lg w-48 h-48 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                        <span class="text-6xl text-white font-bold">{{ substr($student->name, 0, 1) }}</span>
                    </div>
                @endif
            </div>
            
            <div class="w-full md:w-2/3 text-center md:text-left">
                <div class="inline-block bg-blue-700 text-white px-4 py-1 rounded-full text-sm font-semibold mb-4">
                    {{ $student->role }}
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $student->name }}</h1>
                <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                    <div class="bg-blue-700/50 backdrop-blur-sm px-4 py-2 rounded-lg">
                        <span class="text-sm text-blue-100">NIS</span>
                        <p class="font-semibold">{{ $student->nis }}</p>
                    </div>
                    <div class="bg-blue-700/50 backdrop-blur-sm px-4 py-2 rounded-lg">
                        <span class="text-sm text-blue-100">Department</span>
                        <p class="font-semibold">{{ $student->department->name ?? 'Not Assigned' }}</p>
                    </div>
                    <div class="bg-blue-700/50 backdrop-blur-sm px-4 py-2 rounded-lg">
                        <span class="text-sm text-blue-100">Grade</span>
                        <p class="font-semibold">{{ $student->grade->name ?? 'Not Assigned' }}</p>
                    </div>
                    <div class="bg-blue-700/50 backdrop-blur-sm px-4 py-2 rounded-lg">
                        <span class="text-sm text-blue-100">Gender</span>
                        <p class="font-semibold">{{ $student->gender }}</p>
                    </div>
                </div>
            </div>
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
        <!-- Profile Details -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden mb-8">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 border-b border-gray-200 dark:border-gray-700 pb-3">
                    Profile Information
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Personal Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Personal Information</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</label>
                                <div class="mt-1 text-gray-900 dark:text-white">{{ $student->name }}</div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Student ID (NIS)</label>
                                <div class="mt-1 text-gray-900 dark:text-white">{{ $student->nis }}</div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Gender</label>
                                <div class="mt-1 text-gray-900 dark:text-white">{{ $student->gender }}</div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Role</label>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $student->role }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Academic Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Academic Information</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Department</label>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $student->department->name ?? 'Not Assigned' }}
                                    </span>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Grade</label>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        {{ $student->grade->name ?? 'Not Assigned' }}
                                    </span>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Joined Date</label>
                                <div class="mt-1 text-gray-900 dark:text-white">{{ $student->created_at->format('F d, Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('profile.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-300">
                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Profiles
            </a>
        </div>
    </div>
</div>
@endsection 