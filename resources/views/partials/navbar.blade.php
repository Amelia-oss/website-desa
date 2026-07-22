<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    @if($profil && $profil->logo)
                        <img src="{{ asset('storage/' . $profil->logo) }}" alt="Logo" class="h-10 w-10 object-cover rounded-full">
                    @else
                        <div class="h-10 w-10 bg-sage rounded-full flex items-center justify-center text-white font-bold">D</div>
                    @endif
                    <span class="text-xl font-bold text-sage-dark">{{ $profil->nama_desa ?? 'Website Desa' }}</span>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">Beranda</a>
                <a href="{{ route('profil') }}" class="nav-link {{ request()->routeIs('profil') ? 'nav-link-active' : '' }}">Profil</a>
                <a href="{{ route('struktur') }}" class="nav-link {{ request()->routeIs('struktur') ? 'nav-link-active' : '' }}">Struktur</a>
                <a href="{{ route('statistik') }}" class="nav-link {{ request()->routeIs('statistik') ? 'nav-link-active' : '' }}">Statistik</a>
                <a href="{{ route('potensi') }}" class="nav-link {{ request()->routeIs('potensi') ? 'nav-link-active' : '' }}">Potensi</a>
                <a href="{{ route('agenda') }}" class="nav-link {{ request()->routeIs('agenda') ? 'nav-link-active' : '' }}">Agenda</a>
                <a href="{{ route('berita') }}" class="nav-link {{ request()->routeIs('berita*') ? 'nav-link-active' : '' }}">Berita</a>
                <a href="{{ route('galeri') }}" class="nav-link {{ request()->routeIs('galeri') ? 'nav-link-active' : '' }}">Galeri</a>
                <a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'nav-link-active' : '' }}">Kontak</a>
            </div>

            <div class="md:hidden flex items-center">
                <button id="mobile-menu-btn" class="text-gray-700 hover:text-sage focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 py-3 space-y-3">
            <a href="{{ route('home') }}" class="block nav-link">Beranda</a>
            <a href="{{ route('profil') }}" class="block nav-link">Profil</a>
            <a href="{{ route('struktur') }}" class="block nav-link">Struktur</a>
            <a href="{{ route('statistik') }}" class="block nav-link">Statistik</a>
            <a href="{{ route('potensi') }}" class="block nav-link">Potensi</a>
            <a href="{{ route('agenda') }}" class="block nav-link">Agenda</a>
            <a href="{{ route('berita') }}" class="block nav-link">Berita</a>
            <a href="{{ route('galeri') }}" class="block nav-link">Galeri</a>
            <a href="{{ route('kontak') }}" class="block nav-link">Kontak</a>
        </div>
    </div>
</nav>