<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Potential;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PotentialController extends Controller
{
    public function index()
    {
        $potentials = Potential::latest()->get();
        return view('admin.potentials.index', compact('potentials'));
    }

    public function create()
    {
        $potential = new Potential;
        return view('admin.potentials.form', compact('potential'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'ikon' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('potentials', 'public');
        }

        Potential::create($data);

        return redirect()->route('admin.potentials.index')->with('success', 'Potensi desa berhasil ditambahkan.');
    }

    public function edit(Potential $potential)
    {
        return view('admin.potentials.form', compact('potential'));
    }

    public function update(Request $request, Potential $potential)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'ikon' => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto')) {
            if ($potential->foto) Storage::disk('public')->delete($potential->foto);
            $data['foto'] = $request->file('foto')->store('potentials', 'public');
        }

        $potential->update($data);

        return redirect()->route('admin.potentials.index')->with('success', 'Potensi desa berhasil diperbarui.');
    }

    public function destroy(Potential $potential)
    {
        if ($potential->foto) Storage::disk('public')->delete($potential->foto);
        $potential->delete();
        return redirect()->route('admin.potentials.index')->with('success', 'Potensi desa berhasil dihapus.');
    }
}
