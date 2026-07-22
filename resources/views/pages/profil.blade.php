@extends('layouts.app')

@section('title', 'Profil Desa')

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Profil Desa</h1>
        <p class="text-cream">{{ $profil->nama_desa ?? 'Website Desa' }}</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-start">
            @if($profil->hero_image)
            <div class="rounded-xl overflow-hidden shadow-lg">
                <img src="{{ asset('storage/' . $profil->hero_image) }}" alt="{{ $profil->nama_desa }}" class="w-full h-96 object-cover">
            </div>
            @endif
            <div>
                <h2 class="text-3xl font-bold text-sage-dark mb-6">Sejarah Desa</h2>
                <div class="text-gray-600 leading-relaxed mb-8">
                    {{ $profil->sejarah ?? 'Belum ada data sejarah desa.' }}
                </div>

                <h2 class="text-3xl font-bold text-sage-dark mb-6">Visi & Misi</h2>
                @if($profil->visi)
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-sage mb-3">Visi</h3>
                    <p class="text-gray-600 italic">"{{ $profil->visi }}"</p>
                </div>
                @endif
                @if($profil->misi)
                <div>
                    <h3 class="text-xl font-semibold text-sage mb-3">Misi</h3>
                    <p class="text-gray-600">{{ $profil->misi }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="section-title">Data Desa</h2>
        <div class="max-w-3xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if($profil->kecamatan)
                <div class="flex justify-between p-4 bg-cream rounded-lg">
                    <span class="font-medium text-gray-700">Kecamatan</span>
                    <span class="text-gray-600">{{ $profil->kecamatan }}</span>
                </div>
                @endif
                @if($profil->kabupaten)
                <div class="flex justify-between p-4 bg-cream rounded-lg">
                    <span class="font-medium text-gray-700">Kabupaten</span>
                    <span class="text-gray-600">{{ $profil->kabupaten }}</span>
                </div>
                @endif
                @if($profil->provinsi)
                <div class="flex justify-between p-4 bg-cream rounded-lg">
                    <span class="font-medium text-gray-700">Provinsi</span>
                    <span class="text-gray-600">{{ $profil->provinsi }}</span>
                </div>
                @endif
                @if($profil->kode_pos)
                <div class="flex justify-between p-4 bg-cream rounded-lg">
                    <span class="font-medium text-gray-700">Kode Pos</span>
                    <span class="text-gray-600">{{ $profil->kode_pos }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection