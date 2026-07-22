@extends('layouts.app')

@section('title', $news->judul)

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('berita') }}" class="text-cream hover:text-white mb-4 inline-block">← Kembali ke Berita</a>
        <h1 class="text-3xl md:text-4xl font-bold mt-4">{{ $news->judul }}</h1>
        <div class="flex items-center text-cream/80 text-sm mt-4 space-x-4">
            @if($news->penulis)<span>Oleh: {{ $news->penulis }}</span>@endif
            <span>{{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->isoFormat('DD MMMM YYYY') : '' }}</span>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($news->gambar)
        <div class="rounded-xl overflow-hidden shadow-lg mb-8">
            <img src="{{ asset('storage/' . $news->gambar) }}" alt="{{ $news->judul }}" class="w-full h-auto">
        </div>
        @endif
        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
            {!! nl2br(e($news->konten)) !!}
        </div>
        <div class="mt-12 pt-8 border-t">
            <a href="{{ route('berita') }}" class="btn-sage-outline">← Berita Lainnya</a>
        </div>
    </div>
</section>
@endsection