@extends('layouts.main')

@section('title', 'Berita')

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Berita Terbaru</h1>
            <p class="text-lg md:text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
                Dapatkan informasi terkini tentang kegiatan, acara, dan pengumuman penting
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
        
        <!-- Berita Unggulan -->
        @if($featuredNews->count() > 0)
        <div class="mb-16">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-8">Berita Unggulan</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($featuredNews as $featured)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden transition-transform duration-300 hover:transform hover:scale-105">
                    @if($featured->image)
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ asset('storage/' . $featured->image) }}" alt="{{ $featured->title }}" class="w-full h-full object-cover">
                        <div class="absolute top-0 right-0 bg-blue-600 text-white px-3 py-1 m-2 rounded-full text-xs font-semibold">
                            Unggulan
                        </div>
                    </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
                            <span>{{ $featured->category }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $featured->published_at->format('d M Y') }}</span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">
                            <a href="{{ route('news.show', $featured->slug) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                {{ $featured->title }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-3">
                            {{ Str::limit(strip_tags($featured->content), 150) }}
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                        {{ substr($featured->user->name ?? 'A', 0, 1) }}
                                    </span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                                        {{ $featured->user->name ?? 'Anonim' }}
                                    </p>
                                </div>
                            </div>
                            
                            <a href="{{ route('news.show', $featured->slug) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-medium">
                                Baca selengkapnya →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Berita Terbaru -->
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-8">Berita Terbaru</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($latestNews as $news)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden transition-all duration-300 hover:shadow-lg">
                    @if($news->image)
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:transform hover:scale-110">
                    </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
                            <span>{{ $news->category }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $news->published_at->format('d M Y') }}</span>
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-3">
                            <a href="{{ route('news.show', $news->slug) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                {{ $news->title }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2">
                            {{ Str::limit(strip_tags($news->content), 100) }}
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                        {{ substr($news->user->name ?? 'A', 0, 1) }}
                                    </span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">
                                        {{ $news->user->name ?? 'Anonim' }}
                                    </p>
                                </div>
                            </div>
                            
                            <a href="{{ route('news.show', $news->slug) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-medium text-sm">
                                Baca selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-10">
                {{ $latestNews->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 