@extends('layouts.main')

@section('title', $student->name)

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">{{ $student->name }}</h1>
            <div class="inline-flex items-center justify-center space-x-2 text-sm md:text-base">
                <span class="bg-blue-700/50 backdrop-blur-sm px-3 py-1 rounded-full">{{ $student->role }}</span>
                <span>•</span>
                <span>{{ $student->department->name }}</span>
                <span>•</span>
                <span>{{ $student->grade->name }}</span>
            </div>
        </div>
    </div>
    
    <!-- Wave Shape Divider -->
    <div class="relative h-16">
        <svg class="absolute bottom-0 w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#ffffff" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>
@endsection

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
            <div class="md:flex">
                <!-- Profile Image -->
                <div class="md:w-1/3">
                    <div class="aspect-w-1 aspect-h-1 h-full">
                        @if($student->image)
                            <img src="{{ asset('storage/' . $student->image) }}" alt="{{ $student->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center py-16">
                                <span class="text-6xl text-white font-bold">{{ substr($student->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Profile Info -->
                <div class="p-6 md:w-2/3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">NIS</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->nis }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Nama</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->name }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Jenis Kelamin</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->gender }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Peran</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->role }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Jurusan</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->department->name }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Kelas</h3>
                            <p class="text-gray-800 dark:text-white font-medium">{{ $student->grade->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-6 text-center">
            <a href="{{ route('profile.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="mr-2 -ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Profil
            </a>
        </div>
    </div>
</div>

{{-- News Section --}}
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <h2 class="text-2xl font-bold mb-4 text-blue-700 dark:text-blue-300">Keterlibatan dalam Berita / Kegiatan Rayon</h2>
            @if($student->news->count() > 0)
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($student->news as $news)
                        <li class="py-4">
                            <a href="{{ route('news.show', $news->slug) }}" class="block hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg p-3 transition">
                                <div class="flex items-center">
                                    @if($news->image)
                                        <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-16 h-16 object-cover rounded mr-4">
                                    @endif
                                    <div>
                                        <div class="text-lg font-semibold text-gray-800 dark:text-white">{{ $news->title }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-300">{{ $news->category }} &bull; {{ $news->published_at ? $news->published_at->format('d M Y') : '-' }}</div>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-gray-500 dark:text-gray-400 italic">Belum pernah terlibat dalam berita atau kegiatan rayon.</div>
            @endif
        </div>
    </div>
</div>
@endsection 