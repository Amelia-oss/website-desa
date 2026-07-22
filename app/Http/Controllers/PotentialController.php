<?php

namespace App\Http\Controllers;

use App\Models\Potential;

class PotentialController extends Controller
{
    public function index()
    {
        $potentials = Potential::where('is_active', true)->get();
        return view('pages.potensi', compact('potentials'));
    }
}
