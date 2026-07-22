<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Official;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfficialController extends Controller
{
    public function index()
    {
        $officials = Official::orderBy('urutan')->get();
        return view('admin.officials.index', compact('officials'));
    }

    public function create()
    {
        $official = new Official;
        return view('admin.officials.form', compact('official'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'nip' => 'nullable|string|max:30',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('officials', 'public');
        }

        Official::create($data);

        return redirect()->route('admin.officials.index')->with('success', 'Perangkat desa berhasil ditambahkan.');
    }

    public function edit(Official $official)
    {
        return view('admin.officials.form', compact('official'));
    }

    public function update(Request $request, Official $official)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'nip' => 'nullable|string|max:30',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('foto')) {
            if ($official->foto) Storage::disk('public')->delete($official->foto);
            $data['foto'] = $request->file('foto')->store('officials', 'public');
        }

        $official->update($data);

        return redirect()->route('admin.officials.index')->with('success', 'Perangkat desa berhasil diperbarui.');
    }

    public function destroy(Official $official)
    {
        if ($official->foto) Storage::disk('public')->delete($official->foto);
        $official->delete();

        return redirect()->route('admin.officials.index')->with('success', 'Perangkat desa berhasil dihapus.');
    }
}
