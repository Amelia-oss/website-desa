@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-sage to-sage-dark text-white py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Selamat Datang di {{ $profil->nama_desa ?? 'Website Desa' }}
            </h1>
            <p class="text-xl text-cream max-w-3xl mx-auto mb-8">
                {{ $profil->kecamatan ? 'Kecamatan ' . $profil->kecamatan : '' }}
                {{ $profil->kabupaten ? ', Kabupaten ' . $profil->kabupaten : '' }}
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('profil') }}" class="bg-white text-sage-dark px-8 py-3 rounded-lg font-semibold hover:bg-cream transition-colors">
                    Profil Desa
                </a>
                <a href="{{ route('kontak') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white/10 transition-colors">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    {{-- Statistik Highlight --}}
    @if($statistik->count() > 0)
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="section-title">Statistik Desa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @php
                    $highlightStats = $statistik->groupBy('kategori')->map(function ($items) {
                        return $items->first();
                    });
                @endphp
                @foreach($highlightStats->take(4) as $stat)
                <div class="card p-6 text-center">
                    <div class="text-4xl font-bold text-sage mb-2">{{ number_format($stat->nilai) }}</div>
                    <div class="text-gray-600 font-medium">{{ $stat->label }}</div>
                    @if($stat->satuan)<div class="text-sm text-gray-400">{{ $stat->satuan }}</div>@endif
                </div>
                @endforeach
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('statistik') }}" class="btn-sage-outline">Lihat Statistik Lengkap</a>
            </div>
        </div>
    </section>
    @endif

    {{-- Sambutan --}}
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                @if($profil->hero_image)
                <div class="rounded-xl overflow-hidden shadow-lg">
                    <img src="{{ asset('storage/' . $profil->hero_image) }}" alt="{{ $profil->nama_desa }}" class="w-full h-96 object-cover">
                </div>
                @endif
                <div>
                    <h2 class="text-3xl font-bold text-sage-dark mb-6">Tentang Desa</h2>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $profil->sejarah ?? 'Desa ini merupakan desa yang penuh potensi dan sedang berkembang.' }}
                    </p>
                    <a href="{{ route('profil') }}" class="btn-sage inline-block mt-6">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Agenda Terbaru --}}
    @if($agenda->count() > 0)
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="section-title">Agenda Terbaru</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($agenda as $item)
                <div class="card">
                    <div class="p-6">
                        <div class="flex items-center text-sage text-sm mb-3">
                            <span>📅</span>
                            <span class="ml-2">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('DD MMMM YYYY') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $item->judul }}</h3>
                        @if($item->lokasi)<p class="text-gray-500 text-sm mb-2">📍 {{ $item->lokasi }}</p>@endif
                        @if($item->waktu)<p class="text-gray-500 text-sm mb-2">🕐 {{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }}</p>@endif
                        <span class="inline-block mt-3 px-3 py-1 rounded-full text-xs font-medium
                            @if($item->status == 'akan_datang') bg-blue-100 text-blue-700
                            @elseif($item->status == 'berlangsung') bg-green-100 text-green-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('agenda') }}" class="btn-sage-outline">Lihat Semua Agenda</a>
            </div>
        </div>
    </section>
    @endif

    {{-- Potensi Desa --}}
    @if($potensi->count() > 0)
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="section-title">Potensi Desa</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($potensi as $item)
                <div class="card group">
                    @if($item->foto)
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $item->judul }}</h3>
                        <span class="inline-block px-3 py-1 bg-sage/10 text-sage-dark rounded-full text-xs font-medium mb-3">{{ $item->kategori }}</span>
                        <p class="text-gray-600 text-sm">{{ Str::limit($item->deskripsi, 120) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('potensi') }}" class="btn-sage-outline">Lihat Semua Potensi</a>
            </div>
        </div>
    </section>
    @endif

    {{-- Berita Terbaru --}}
    @if($berita->count() > 0)
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="section-title">Berita Terbaru</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($berita as $item)
                <div class="card group">
                    @if($item->gambar)
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    @endif
                    <div class="p-6">
                        <p class="text-sm text-gray-400 mb-2">{{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->isoFormat('DD MMM YYYY') : '' }}</p>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $item->judul }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit(strip_tags($item->konten), 120) }}</p>
                        <a href="{{ route('berita.detail', $item->slug) }}" class="text-sage font-medium hover:text-sage-dark">Baca Selengkapnya →</a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('berita') }}" class="btn-sage-outline">Lihat Semua Berita</a>
            </div>
        </div>
    </section>
    @endif
@endsection