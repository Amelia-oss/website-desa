<?php

namespace App\Http\Controllers;

use App\Models\Statistic;

class StatistikController extends Controller
{
    public function index()
    {
        $statistics = Statistic::all();
        return view('pages.statistik', compact('statistics'));
    }
}
