@extends('layouts.main')

@section('title', $student->name)

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">{{ $student->name }}</h1>
            <p class="text-lg md:text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
                {{ $student->role }} | {{ $student->department->name }} | {{ $student->grade->name }}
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Left Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                    <!-- Profile Image -->
                    <div class="aspect-w-1 aspect-h-1">
                        @if($student->image)
                            <img src="{{ asset('storage/' . $student->image) }}" alt="{{ $student->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                <span class="text-6xl text-white font-bold">{{ substr($student->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Profile Info -->
                    <div class="p-6">
                        <div class="mb-4">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">NIS</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->nis }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Peran</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->role }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Jurusan</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->department->name }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Kelas</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->grade->name }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Jenis Kelamin</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->gender == 'Male' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Tanggal Lahir</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->birthdate ? date('d F Y', strtotime($student->birthdate)) : 'Tidak tersedia' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="md:col-span-2">
                <!-- About Me -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Tentang Saya</h2>
                    <div class="prose prose-blue max-w-none dark:prose-invert">
                        <p>{{ $student->bio ?? 'Tidak ada informasi bio tersedia.' }}</p>
                    </div>
                </div>
                
                <!-- Achievements -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Prestasi</h2>
                    
                    @if($student->achievements && count(json_decode($student->achievements)) > 0)
                        <ul class="space-y-4">
                            @foreach(json_decode($student->achievements) as $achievement)
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 mt-1">
                                        <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-gray-800 dark:text-white">{{ $achievement }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-600 dark:text-gray-300">Belum ada prestasi yang ditambahkan.</p>
                    @endif
                </div>
                
                <!-- Interests -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Minat & Hobi</h2>
                    
                    @if($student->interests && count(json_decode($student->interests)) > 0)
                        <div class="flex flex-wrap gap-2">
                            @foreach(json_decode($student->interests) as $interest)
                                <span class="bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 px-3 py-1 rounded-full text-sm">
                                    {{ $interest }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-600 dark:text-gray-300">Belum ada minat atau hobi yang ditambahkan.</p>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-10 text-center">
            <a href="{{ route('profile.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="mr-2 -ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Profil
            </a>
        </div>
    </div>
</div>
@endsection 