<?php

namespace App\Http\Controllers;

use App\Models\Official;

class OfficialController extends Controller
{
    public function index()
    {
        $officials = Official::orderBy('urutan')->get();
        return view('pages.struktur', compact('officials'));
    }
}
