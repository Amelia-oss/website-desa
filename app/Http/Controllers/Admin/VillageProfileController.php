<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VillageProfileController extends Controller
{
    public function edit()
    {
        $profil = VillageProfile::firstOrCreate(['id' => 1]);
        return view('admin.profil', compact('profil'));
    }

    public function update(Request $request)
    {
        $profil = VillageProfile::firstOrCreate(['id' => 1]);

        $data = $request->validate([
            'nama_desa' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',
            'sejarah' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'map_embed' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            if ($profil->logo) Storage::disk('public')->delete($profil->logo);
            $data['logo'] = $request->file('logo')->store('profil', 'public');
        }
        if ($request->hasFile('hero_image')) {
            if ($profil->hero_image) Storage::disk('public')->delete($profil->hero_image);
            $data['hero_image'] = $request->file('hero_image')->store('profil', 'public');
        }

        $profil->update($data);

        return redirect()->route('admin.profil')->with('success', 'Profil desa berhasil diperbarui.');
    }
}
