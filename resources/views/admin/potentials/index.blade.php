@extends('admin.layouts.admin')

@section('title', 'Potensi Desa')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Potensi Desa</h1>
    <a href="{{ route('admin.potentials.create') }}" class="btn-sage">+ Tambah</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($potentials as $item)
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        @if($item->foto)
        <img src="{{ asset('storage/' . $item->foto) }}" class="w-full h-48 object-cover">
        @else
        <div class="w-full h-48 bg-gradient-to-br from-sage/20 to-cream flex items-center justify-center text-5xl">{{ $item->ikon ?? '🌟' }}</div>
        @endif
        <div class="p-4">
            <span class="px-3 py-1 bg-sage/10 text-sage-dark rounded-full text-xs font-medium">{{ $item->kategori }}</span>
            <h3 class="font-bold text-gray-800 mt-2">{{ $item->judul }}</h3>
            <p class="text-gray-500 text-sm mt-1">{{ Str::limit($item->deskripsi, 100) }}</p>
            <div class="flex justify-end space-x-3 mt-4 pt-3 border-t">
                <a href="{{ route('admin.potentials.edit', $item) }}" class="text-blue-600 hover:text-blue-800 text-sm">Edit</a>
                <form action="{{ route('admin.potentials.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@if($potentials->count() == 0)
<div class="text-center py-12 text-gray-500">Belum ada data potensi desa.</div>
@endif
@endsection