<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        $news = Berita::where('is_published', true)->orderBy('published_at', 'desc')->get();
        return view('pages.berita', compact('news'));
    }

    public function detail($slug)
    {
        $news = Berita::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('pages.berita-detail', compact('news'));
    }
}
