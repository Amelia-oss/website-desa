@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Perangkat Desa</p>
                <p class="text-3xl font-bold text-sage-dark mt-1">{{ $stats['officials'] }}</p>
            </div>
            <div class="w-12 h-12 bg-sage/10 rounded-full flex items-center justify-center text-2xl">👥</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Berita</p>
                <p class="text-3xl font-bold text-sage-dark mt-1">{{ $stats['berita'] }}</p>
            </div>
            <div class="w-12 h-12 bg-sage/10 rounded-full flex items-center justify-center text-2xl">📰</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pesan Masuk</p>
                <p class="text-3xl font-bold text-sage-dark mt-1">{{ $stats['contacts'] }}</p>
            </div>
            <div class="w-12 h-12 bg-sage/10 rounded-full flex items-center justify-center text-2xl">📬</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Agenda</p>
                <p class="text-3xl font-bold text-sage-dark mt-1">{{ $stats['agendas'] }}</p>
            </div>
            <div class="w-12 h-12 bg-sage/10 rounded-full flex items-center justify-center text-2xl">📅</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Pesan Masuk Terbaru</h3>
        @if($recentContacts->count() > 0)
        <div class="space-y-4">
            @foreach($recentContacts as $contact)
            <div class="flex items-start space-x-3 p-3 {{ $contact->dibaca ? '' : 'bg-sage/5 rounded-lg' }}">
                <div class="w-10 h-10 bg-sage/10 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sage">{{ substr($contact->nama, 0, 1) }}</div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-800">{{ $contact->nama }}</p>
                    <p class="text-sm text-gray-500 truncate">{{ $contact->pesan }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $contact->created_at->diffForHumans() }}</p>
                </div>
                @if(!$contact->dibaca)
                <span class="w-2 h-2 bg-sage rounded-full flex-shrink-0 mt-2"></span>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-8">Belum ada pesan masuk</p>
        @endif
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Agenda Mendatang</h3>
        @if($upcomingAgendas->count() > 0)
        <div class="space-y-4">
            @foreach($upcomingAgendas as $agenda)
            <div class="flex items-center space-x-4 p-3 border-b border-gray-100 last:border-0">
                <div class="text-center flex-shrink-0">
                    <div class="text-xl font-bold text-sage">{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d') }}</div>
                    <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($agenda->tanggal)->isoFormat('MMM') }}</div>
                </div>
                <div class="flex-1">
                    <p class="font-medium text-gray-800">{{ $agenda->judul }}</p>
                    <p class="text-sm text-gray-500">{{ $agenda->lokasi ? '📍 ' . $agenda->lokasi : '' }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-8">Tidak ada agenda mendatang</p>
        @endif
    </div>
</div>
@endsection