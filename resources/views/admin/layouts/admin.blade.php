<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin {{ $profil->nama_desa ?? 'Website Desa' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex">
    <aside class="w-64 bg-sage-dark text-white flex-shrink-0 hidden md:block">
        <div class="p-6">
            <h2 class="text-xl font-bold">Admin Panel</h2>
            <p class="text-cream text-sm mt-1">{{ $profil->nama_desa ?? 'Website Desa' }}</p>
        </div>
        <nav class="mt-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">📊</span> Dashboard
            </a>
            <a href="{{ route('admin.profil') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.profil') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">🏠</span> Profil Desa
            </a>
            <a href="{{ route('admin.officials.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.officials*') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">👥</span> Perangkat Desa
            </a>
            <a href="{{ route('admin.statistics.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.statistics*') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">📈</span> Statistik
            </a>
            <a href="{{ route('admin.potentials.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.potentials*') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">🌟</span> Potensi Desa
            </a>
            <a href="{{ route('admin.agendas.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.agendas*') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">📅</span> Agenda
            </a>
            <a href="{{ route('admin.berita.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.berita*') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">📰</span> Berita
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.galleries*') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">🖼️</span> Galeri
            </a>
            <a href="{{ route('admin.contacts.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20 transition-colors {{ request()->routeIs('admin.contacts*') ? 'bg-sage/20 border-l-4 border-white' : '' }}">
                <span class="mr-3">📬</span> Pesan Masuk
            </a>
            <a href="{{ route('auth.logout') }}" class="flex items-center px-6 py-3 hover:bg-red-500/20 transition-colors mt-8 text-cream" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="mr-3">🚪</span> Keluar
            </a>
        </nav>
        <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="hidden">@csrf</form>
    </aside>

    <div class="flex-1 flex flex-col min-h-screen">
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between md:justify-end">
            <button id="mobile-menu-btn" class="md:hidden text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="flex items-center space-x-2">
                <span class="text-gray-600">{{ auth()->user()->name }}</span>
                <div class="w-8 h-8 bg-sage rounded-full flex items-center justify-center text-white text-sm font-bold">{{ substr(auth()->user()->name, 0, 1) }}</div>
            </div>
        </header>
        <main class="flex-1 p-6">
            @if(session('success'))
            <div id="toast" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
            @endif
            @yield('content')
        </main>
    </div>

    <div id="mobile-sidebar" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/50" onclick="toggleMobileSidebar()"></div>
        <aside class="absolute left-0 top-0 h-full w-64 bg-sage-dark text-white">
            <div class="p-6 flex justify-between items-center">
                <h2 class="text-xl font-bold">Menu</h2>
                <button onclick="toggleMobileSidebar()" class="text-white">&times;</button>
            </div>
            <nav>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">📊 Dashboard</a>
                <a href="{{ route('admin.profil') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">🏠 Profil Desa</a>
                <a href="{{ route('admin.officials.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">👥 Perangkat Desa</a>
                <a href="{{ route('admin.statistics.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">📈 Statistik</a>
                <a href="{{ route('admin.potentials.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">🌟 Potensi Desa</a>
                <a href="{{ route('admin.agendas.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">📅 Agenda</a>
                <a href="{{ route('admin.berita.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">📰 Berita</a>
                <a href="{{ route('admin.galleries.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">🖼️ Galeri</a>
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center px-6 py-3 hover:bg-sage/20">📬 Pesan Masuk</a>
                <a href="{{ route('auth.logout') }}" class="flex items-center px-6 py-3 mt-8 text-cream" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">🚪 Keluar</a>
            </nav>
        </aside>
    </div>

    <script>
    function toggleMobileSidebar() {
        document.getElementById('mobile-sidebar').classList.toggle('hidden');
    }
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('mobile-menu-btn');
        if (btn) btn.addEventListener('click', toggleMobileSidebar);
    });
    </script>
    @stack('scripts')
</body>
</html>