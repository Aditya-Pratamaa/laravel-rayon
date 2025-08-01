@extends('layouts.main')

@section('title', $news->title)

@section('hero')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="text-center">
            <div class="mb-6 flex items-center justify-center space-x-4 text-sm">
                <span>{{ $news->category }}</span>
                <span>•</span>
                <span>{{ $news->published_at->format('d F Y') }}</span>
                <span>•</span>
                <span>Oleh {{ $news->user->name ?? 'Anonim' }}</span>
            </div>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-6">{{ $news->title }}</h1>
        </div>
    </div>
    
    <!-- Wave Shape Divider -->
    <div class="relative h-16 md:h-24">
        <svg class="absolute bottom-0 w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#ffffff" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>
@endsection

@section('content')
<div class="py-12 bg-white dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Content -->
        <article class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
            @if($news->image)
            <div class="mb-8 rounded-lg overflow-hidden shadow-lg">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-auto">
            </div>
            @endif
            
            <div class="news-content text-gray-800 dark:text-gray-200">
                {!! $news->content !!}
            </div>

            <!-- Students Involved -->
            <div class="mt-12">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9-4a4 4 0 11-8 0 4 4 0 018 0zm6 4v2a2 2 0 01-2 2h-4a2 2 0 01-2-2v-2a2 2 0 012-2h4a2 2 0 012 2zM7 16v2a2 2 0 002 2h4a2 2 0 002-2v-2"/>
                    </svg>
                    Siswa yang Terlibat
                </h2>
            
                @if($news->students && $news->students->count())
                    <div class="flex flex-wrap gap-4">
                        @foreach($news->students as $student)
                            <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg px-4 py-3 flex items-center gap-3 shadow-sm hover:shadow-md transition hover:scale-[1.02]">
                                <div class="h-10 w-10 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-lg font-semibold flex items-center justify-center shadow-sm">
                                    {{ mb_substr($student->name, 0, 1) }}
                                </div>
                                <div class="text-sm leading-snug">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $student->name }}</div>
                                    <div class="flex flex-wrap gap-1 mt-1 text-[0.75rem]">
                                        <div class="bg-white/70 dark:bg-white/10 px-2 py-0.5 rounded text-gray-800 dark:text-gray-200">
                                        <span class="bg-white/70 dark:bg-white/10 px-2 py-0.5 rounded text-gray-800 dark:text-gray-200">{{ $student->role }}</span>
                                        <span class="bg-white/70 dark:bg-white/10 px-2 py-0.5 rounded text-gray-800 dark:text-gray-200">{{ $student->department->name ?? '-' }}</span>
                                        <span class="bg-white/70 dark:bg-white/10 px-2 py-0.5 rounded text-gray-800 dark:text-gray-200">{{ $student->grade->name ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-gray-600 dark:text-gray-300 italic bg-gray-50 dark:bg-gray-700 rounded-md px-3 py-2 shadow mt-2 text-sm">
                        Tidak ada siswa yang terlibat pada berita ini.
                    </div>
                @endif
            </div>
            
            
            
            <!-- Author Info -->
            @if($news->user)
            <div class="mt-12 p-6 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xl font-bold">
                            {{ substr($news->user->name, 0, 1) }}
                        </span>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ $news->user->name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Penulis</p>
                    </div>
                </div>
            </div>
            @endif
        </article>
        
        <!-- Share Buttons -->
        <div class="mt-8 flex items-center justify-center space-x-4 bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
            <span class="text-gray-700 dark:text-gray-300">Bagikan:</span>
            <a href="#" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                </svg>
            </a>
            <a href="#" class="text-blue-400 hover:text-blue-600 dark:text-blue-300 dark:hover:text-blue-200">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                </svg>
            </a>
            <a href="#" class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
        
        <!-- Related News -->
        @if($relatedNews->count() > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-8">Berita Terkait</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedNews as $related)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden transition-all duration-300 hover:shadow-lg">
                    @if($related->image)
                    <div class="h-40 overflow-hidden">
                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                    
                    <div class="p-4">
                        <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-2">
                            <span>{{ $related->category }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $related->published_at->format('d M Y') }}</span>
                        </div>
                        
                        <h3 class="text-md font-bold text-gray-800 dark:text-white mb-2">
                            <a href="{{ route('news.show', $related->slug) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                {{ $related->title }}
                            </a>
                        </h3>
                        
                        <a href="{{ route('news.show', $related->slug) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-medium text-sm">
                            Baca selengkapnya
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Back to News -->
        <div class="mt-10 text-center">
            <a href="{{ route('news.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="mr-2 -ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Berita
            </a>
        </div>
    </div>
</div>

<style>
    .news-content {
        line-height: 1.8;
    }
    
    .news-content h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
        color: #1e40af;
    }
    
    .news-content h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-top: 1.75rem;
        margin-bottom: 0.75rem;
        color: #2563eb;
    }
    
    .news-content p {
        margin-bottom: 1.25rem;
        color: #1f2937;
    }
    
    .news-content ul, .news-content ol {
        margin-left: 1.5rem;
        margin-bottom: 1.25rem;
        color: #1f2937;
    }
    
    .news-content li {
        margin-bottom: 0.5rem;
    }
    
    .news-content img {
        border-radius: 0.5rem;
        margin: 1.5rem 0;
    }
    
    .news-content blockquote {
        border-left: 4px solid #3b82f6;
        padding-left: 1rem;
        font-style: italic;
        color: #4b5563;
        margin: 1.5rem 0;
        background-color: #f3f4f6;
        padding: 1rem;
        border-radius: 0 0.25rem 0.25rem 0;
    }
    
    .news-content a {
        color: #2563eb;
        text-decoration: underline;
    }
    
    .news-content a:hover {
        color: #1d4ed8;
    }
    
    @media (prefers-color-scheme: dark) {
        .news-content h2 {
            color: #93c5fd;
        }
        
        .news-content h3 {
            color: #bfdbfe;
        }
        
        .news-content p {
            color: #e5e7eb;
        }
        
        .news-content ul, .news-content ol {
            color: #e5e7eb;
        }
        
        .news-content blockquote {
            color: #d1d5db;
            background-color: #374151;
        }
        
        .news-content a {
            color: #60a5fa;
        }
        
        .news-content a:hover {
            color: #93c5fd;
        }
    }
</style>
@endsection 