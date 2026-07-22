<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.kontak');
    }

    public function kirim(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'pesan' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->route('kontak')->with('success', 'Pesan berhasil dikirim! Kami akan menghubungi Anda segera.');
    }
}
