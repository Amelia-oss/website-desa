@extends('layouts.app')

@section('title', 'Agenda Desa')

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Agenda Desa</h1>
        <p class="text-cream">Kegiatan dan acara {{ $profil->nama_desa ?? 'Website Desa' }}</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($agendas->count() > 0)
        <div class="space-y-6">
            @foreach($agendas as $item)
            <div class="card p-6 flex flex-col md:flex-row gap-6">
                <div class="flex-shrink-0 text-center bg-sage/5 rounded-xl p-4 md:w-32">
                    <div class="text-3xl font-bold text-sage">{{ \Carbon\Carbon::parse($item->tanggal)->format('d') }}</div>
                    <div class="text-sm text-gray-500 font-medium">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('MMM YYYY') }}</div>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $item->judul }}</h3>
                    <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-3">
                        @if($item->lokasi)<span>📍 {{ $item->lokasi }}</span>@endif
                        @if($item->waktu)<span>🕐 {{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }} WIB</span>@endif
                    </div>
                    @if($item->deskripsi)<p class="text-gray-600">{{ $item->deskripsi }}</p>@endif
                </div>
                <div class="flex-shrink-0">
                    <span class="inline-block px-4 py-2 rounded-full text-sm font-medium
                        @if($item->status == 'akan_datang') bg-blue-100 text-blue-700
                        @elseif($item->status == 'berlangsung') bg-green-100 text-green-700
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ $item->status == 'akan_datang' ? 'Akan Datang' : ($item->status == 'berlangsung' ? 'Berlangsung' : 'Selesai') }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Belum ada agenda desa.</p>
        </div>
        @endif
    </div>
</section>
@endsection