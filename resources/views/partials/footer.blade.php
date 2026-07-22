<footer class="bg-sage-dark text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4">{{ $profil->nama_desa ?? 'Website Desa' }}</h3>
                <p class="text-cream text-sm leading-relaxed">
                    Website resmi desa untuk informasi pelayanan, potensi, dan kegiatan desa.
                </p>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Kontak</h3>
                <ul class="space-y-2 text-sm text-cream">
                    @if($profil)
                        @if($profil->alamat)<li class="flex items-start space-x-2">
                            <span>📍</span><span>{{ $profil->alamat }}</span>
                        </li>@endif
                        @if($profil->telepon)<li class="flex items-center space-x-2">
                            <span>📞</span><span>{{ $profil->telepon }}</span>
                        </li>@endif
                        @if($profil->email)<li class="flex items-center space-x-2">
                            <span>✉️</span><span>{{ $profil->email }}</span>
                        </li>@endif
                        @if($profil->whatsapp)<li class="flex items-center space-x-2">
                            <span>💬</span><a href="https://wa.me/{{ $profil->whatsapp }}" target="_blank" class="hover:underline">{{ $profil->whatsapp }}</a>
                        </li>@endif
                    @endif
                </ul>
            </div>
            <div>
                <h3 class="text-xl font-bold mb-4">Link Cepat</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('profil') }}" class="text-cream hover:text-white">Profil Desa</a></li>
                    <li><a href="{{ route('berita') }}" class="text-cream hover:text-white">Berita Desa</a></li>
                    <li><a href="{{ route('agenda') }}" class="text-cream hover:text-white">Agenda Desa</a></li>
                    <li><a href="{{ route('kontak') }}" class="text-cream hover:text-white">Hubungi Kami</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-sage-light/30 mt-8 pt-8 text-center text-sm text-cream">
            <p>&copy; {{ date('Y') }} {{ $profil->nama_desa ?? 'Website Desa' }}. All rights reserved.</p>
        </div>
    </div>
</footer>