@extends('layouts.app')

@section('title', 'Galeri Desa')

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Galeri Desa</h1>
        <p class="text-cream">Dokumentasi kegiatan {{ $profil->nama_desa ?? 'Website Desa' }}</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($galleries->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($galleries as $item)
            <div class="card group cursor-pointer" onclick="openModal('{{ asset('storage/' . $item->gambar) }}', '{{ $item->judul }}')">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors duration-300 flex items-center justify-center">
                        <span class="text-white opacity-0 group-hover:opacity-100 transition-opacity text-3xl">🔍</span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800">{{ $item->judul }}</h3>
                    @if($item->kategori)<span class="text-xs text-sage">{{ $item->kategori }}</span>@endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Belum ada galeri.</p>
        </div>
        @endif
    </div>
</section>

<div id="lightbox-modal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center" onclick="closeModal()">
    <button class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300" onclick="closeModal()">&times;</button>
    <div class="max-w-4xl max-h-screen p-4" onclick="event.stopPropagation()">
        <img id="modal-image" src="" alt="" class="max-w-full max-h-[80vh] object-contain mx-auto rounded-lg">
        <p id="modal-caption" class="text-white text-center mt-4 text-lg"></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(src, caption) {
    document.getElementById('modal-image').src = src;
    document.getElementById('modal-caption').textContent = caption;
    document.getElementById('lightbox-modal').classList.remove('hidden');
    document.getElementById('lightbox-modal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}
function closeModal() {
    document.getElementById('lightbox-modal').classList.add('hidden');
    document.getElementById('lightbox-modal').classList.remove('flex');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});
</script>
@endpush