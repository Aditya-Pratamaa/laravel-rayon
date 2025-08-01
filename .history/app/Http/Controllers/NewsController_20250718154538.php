<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return view('pages.under-construction', [
            'title' => 'News',
            'message' => 'Our News section is coming soon!'
        ]);
    }
} 