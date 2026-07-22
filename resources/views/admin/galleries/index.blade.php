@extends('admin.layouts.admin')

@section('title', 'Galeri')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Galeri</h1>
    <a href="{{ route('admin.galleries.create') }}" class="btn-sage">+ Tambah</a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($galleries as $item)
    <div class="bg-white rounded-xl shadow-sm overflow-hidden group">
        <div class="relative">
            <img src="{{ asset('storage/' . $item->gambar) }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
            @if(!$item->is_active)
            <div class="absolute top-2 right-2 bg-yellow-500 text-white px-2 py-1 rounded text-xs">Nonaktif</div>
            @endif
        </div>
        <div class="p-4">
            <h3 class="font-medium text-gray-800">{{ $item->judul }}</h3>
            @if($item->kategori)<span class="text-xs text-sage">{{ $item->kategori }}</span>@endif
            <div class="flex justify-end space-x-3 mt-3 pt-3 border-t">
                <a href="{{ route('admin.galleries.edit', $item) }}" class="text-blue-600 hover:text-blue-800 text-sm">Edit</a>
                <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@if($galleries->count() == 0)
<div class="text-center py-12 text-gray-500">Belum ada galeri.</div>
@endif
@endsection