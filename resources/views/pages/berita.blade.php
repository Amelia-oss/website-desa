@extends('layouts.app')

@section('title', 'Berita Desa')

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Berita Desa</h1>
        <p class="text-cream">Informasi dan berita {{ $profil->nama_desa ?? 'Website Desa' }}</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($news->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($news as $item)
            <div class="card group">
                @if($item->gambar)
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                @endif
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-400 mb-3">
                        <span>{{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->isoFormat('DD MMM YYYY') : '' }}</span>
                        @if($item->penulis)<span class="mx-2">•</span><span>{{ $item->penulis }}</span>@endif
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2">{{ $item->judul }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ strip_tags($item->konten) }}</p>
                    <a href="{{ route('berita.detail', $item->slug) }}" class="text-sage font-medium hover:text-sage-dark inline-flex items-center">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Belum ada berita.</p>
        </div>
        @endif
    </div>
</section>
@endsection