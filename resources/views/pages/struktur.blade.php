@extends('layouts.app')

@section('title', 'Struktur Pemerintahan')

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Struktur Pemerintahan</h1>
        <p class="text-cream">Perangkat Desa {{ $profil->nama_desa ?? 'Website Desa' }}</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($officials->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($officials as $official)
            <div class="card text-center p-6">
                @if($official->foto)
                <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-sage/20">
                    <img src="{{ asset('storage/' . $official->foto) }}" alt="{{ $official->nama }}" class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-sage/10 flex items-center justify-center">
                    <span class="text-4xl text-sage font-bold">{{ substr($official->nama, 0, 1) }}</span>
                </div>
                @endif
                <h3 class="text-lg font-bold text-gray-800">{{ $official->nama }}</h3>
                <p class="text-sage font-medium text-sm">{{ $official->jabatan }}</p>
                @if($official->nip)<p class="text-gray-400 text-xs mt-1">NIP. {{ $official->nip }}</p>@endif
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Belum ada data perangkat desa.</p>
        </div>
        @endif
    </div>
</section>
@endsection