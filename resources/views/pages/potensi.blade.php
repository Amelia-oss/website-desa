@extends('layouts.app')

@section('title', 'Potensi Desa')

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Potensi Desa</h1>
        <p class="text-cream">Potensi dan sumber daya {{ $profil->nama_desa ?? 'Website Desa' }}</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($potentials->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($potentials as $item)
            <div class="card group">
                @if($item->foto)
                <div class="h-56 overflow-hidden">
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                @else
                <div class="h-56 bg-gradient-to-br from-sage/20 to-cream flex items-center justify-center">
                    <span class="text-6xl">{{ $item->ikon ?? '🌟' }}</span>
                </div>
                @endif
                <div class="p-6">
                    <span class="inline-block px-3 py-1 bg-sage/10 text-sage-dark rounded-full text-xs font-medium mb-3">{{ $item->kategori }}</span>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">{{ $item->judul }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $item->deskripsi }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Belum ada data potensi desa.</p>
        </div>
        @endif
    </div>
</section>
@endsection