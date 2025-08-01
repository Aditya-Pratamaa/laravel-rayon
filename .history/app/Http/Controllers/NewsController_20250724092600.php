<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the news.
     */
    public function index()
    {
        // Cek apakah ada berita yang dipublikasikan
        $publishedNewsCount = News::where('status', 'published')->count();
        
        if ($publishedNewsCount > 0) {
            // Jika ada berita yang dipublikasikan, tampilkan halaman berita
            $featuredNews = News::where('status', 'published')
                ->where('featured', true)
                ->latest('published_at')
                ->take(3)
                ->get();
                
            $latestNews = News::where('status', 'published')
                ->latest('published_at')
                ->paginate(9);
                
            return view('pages.news.index', compact('featuredNews', 'latestNews'));
        } else {
            // Jika tidak ada berita yang dipublikasikan, tampilkan halaman under construction
            return view('pages.under-construction', [
                'title' => 'News',
                'message' => 'Our News section is coming soon!'
            ]);
        }
    }

    /**
     * Display the specified news.
     */
    public function show($slug)
    {
        $news = News::where('slug', $slug)
            ->where('status', 'published')
            ->with('student')
            ->firstOrFail();
            
        $relatedNews = News::where('status', 'published')
            ->where('id', '!=', $news->id)
            ->where(function ($query) use ($news) {
                $query->where('category', $news->category)
                    ->orWhere('user_id', $news->user_id);
            })
            ->latest('published_at')
            ->take(3)
            ->get();
            
        return view('pages.news.show', compact('news', 'relatedNews'));
    }
} 