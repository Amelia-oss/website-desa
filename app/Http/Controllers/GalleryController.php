<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::where('is_active', true)->latest()->get();
        return view('pages.galeri', compact('galleries'));
    }
}
