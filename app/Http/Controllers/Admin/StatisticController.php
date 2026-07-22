<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function index()
    {
        $statistics = Statistic::latest()->get();
        return view('admin.statistics.index', compact('statistics'));
    }

    public function create()
    {
        $statistic = new Statistic;
        return view('admin.statistics.form', compact('statistic'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori' => 'required|string|max:100',
            'label' => 'required|string|max:255',
            'nilai' => 'required|numeric',
            'satuan' => 'nullable|string|max:50',
            'tahun' => 'nullable|integer|min:1900|max:2100',
        ]);

        Statistic::create($data);

        return redirect()->route('admin.statistics.index')->with('success', 'Statistik berhasil ditambahkan.');
    }

    public function edit(Statistic $statistic)
    {
        return view('admin.statistics.form', compact('statistic'));
    }

    public function update(Request $request, Statistic $statistic)
    {
        $data = $request->validate([
            'kategori' => 'required|string|max:100',
            'label' => 'required|string|max:255',
            'nilai' => 'required|numeric',
            'satuan' => 'nullable|string|max:50',
            'tahun' => 'nullable|integer|min:1900|max:2100',
        ]);

        $statistic->update($data);

        return redirect()->route('admin.statistics.index')->with('success', 'Statistik berhasil diperbarui.');
    }

    public function destroy(Statistic $statistic)
    {
        $statistic->delete();
        return redirect()->route('admin.statistics.index')->with('success', 'Statistik berhasil dihapus.');
    }
}
