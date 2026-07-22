@extends('admin.layouts.admin')

@section('title', $gallery->exists ? 'Edit Galeri' : 'Tambah Galeri')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $gallery->exists ? 'Edit Galeri' : 'Tambah Galeri' }}</h1>

    <form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm p-8 space-y-4">
        @csrf
        @if($gallery->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
            <input type="text" name="judul" value="{{ old('judul', $gallery->judul) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar <span class="text-red-500">*</span></label>
            <input type="file" name="gambar" accept="image/*" {{ $gallery->exists ? '' : 'required' }} class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            @if($gallery->gambar)<p class="text-sm text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah.</p>@endif
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $gallery->kategori) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none" placeholder="Kegiatan, Wisata, dll">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
        </div>
        <div class="flex items-center">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $gallery->is_active) ? 'checked' : '' }} class="w-4 h-4 text-sage focus:ring-sage rounded">
            <label class="ml-2 text-sm text-gray-700">Aktif</label>
        </div>
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('admin.galleries.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
            <button type="submit" class="btn-sage">{{ $gallery->exists ? 'Update' : 'Simpan' }}</button>
        </div>
    </form>
</div>
@endsection