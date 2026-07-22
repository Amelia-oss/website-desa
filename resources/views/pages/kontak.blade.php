@extends('layouts.app')

@section('title', 'Kontak & Lokasi')

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Kontak & Lokasi</h1>
        <p class="text-cream">Hubungi {{ $profil->nama_desa ?? 'Website Desa' }}</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-2xl font-bold text-sage-dark mb-6">Informasi Kontak</h2>
                <div class="space-y-6">
                    @if($profil->alamat)
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-sage/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-xl">📍</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Alamat</h3>
                            <p class="text-gray-600">{{ $profil->alamat }}</p>
                        </div>
                    </div>
                    @endif

                    @if($profil->whatsapp)
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-xl">💬</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">WhatsApp</h3>
                            <a href="https://wa.me/{{ $profil->whatsapp }}" target="_blank" class="text-green-600 hover:text-green-700 font-medium inline-flex items-center">
                                {{ $profil->whatsapp }}
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($profil->email)
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-xl">✉️</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Email</h3>
                            <a href="mailto:{{ $profil->email }}" class="text-blue-600 hover:text-blue-700">{{ $profil->email }}</a>
                        </div>
                    </div>
                    @endif

                    @if($profil->telepon)
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-xl">📞</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Telepon</h3>
                            <a href="tel:{{ $profil->telepon }}" class="text-purple-600 hover:text-purple-700">{{ $profil->telepon }}</a>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="mt-8 flex flex-wrap gap-4">
                    @if($profil->whatsapp)
                    <a href="https://wa.me/{{ $profil->whatsapp }}" target="_blank" class="inline-flex items-center bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition-colors font-medium">
                        <span class="mr-2">💬</span> WhatsApp
                    </a>
                    @endif
                    @if($profil->email)
                    <a href="mailto:{{ $profil->email }}" class="inline-flex items-center bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition-colors font-medium">
                        <span class="mr-2">✉️</span> Email
                    </a>
                    @endif
                    @if($profil->telepon)
                    <a href="tel:{{ $profil->telepon }}" class="inline-flex items-center bg-purple-500 text-white px-6 py-3 rounded-lg hover:bg-purple-600 transition-colors font-medium">
                        <span class="mr-2">📞</span> Telepon
                    </a>
                    @endif
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-sage-dark mb-6">Kirim Pesan</h2>
                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
                @endif
                <form action="{{ route('kontak.kirim') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none transition-all" placeholder="Masukkan nama Anda">
                        @error('nama')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none transition-all" placeholder="Masukkan email Anda">
                        @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon (opsional)</label>
                        <input type="text" name="telepon" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none transition-all" placeholder="Masukkan nomor telepon">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                        <textarea name="pesan" required rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none transition-all" placeholder="Tulis pesan Anda"></textarea>
                        @error('pesan')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn-sage w-full">Kirim Pesan</button>
                </form>
            </div>
        </div>

        @if($profil->map_embed)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-sage-dark mb-6">Lokasi Desa</h2>
            <div class="rounded-xl overflow-hidden shadow-lg">
                {!! $profil->map_embed !!}
            </div>
        </div>
        @endif
    </div>
</section>
@endsection