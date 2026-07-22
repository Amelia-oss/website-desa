<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Potential;
use App\Models\Statistic;

class HomeController extends Controller
{
    public function index()
    {
        $statistik = Statistic::all();
        $agenda = Agenda::where('status', '!=', 'selesai')->orderBy('tanggal')->limit(3)->get();
        $potensi = Potential::where('is_active', true)->limit(3)->get();
        $berita = Berita::where('is_published', true)->orderBy('published_at', 'desc')->limit(3)->get();

        return view('pages.home', compact('statistik', 'agenda', 'potensi', 'berita'));
    }
}
