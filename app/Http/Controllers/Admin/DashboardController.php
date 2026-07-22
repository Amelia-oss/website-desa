<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Contact;
use App\Models\Official;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'officials' => Official::count(),
            'berita' => Berita::count(),
            'contacts' => Contact::count(),
            'agendas' => Agenda::count(),
        ];
        $recentContacts = Contact::latest()->limit(5)->get();
        $upcomingAgendas = Agenda::where('status', '!=', 'selesai')->orderBy('tanggal')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentContacts', 'upcomingAgendas'));
    }
}
