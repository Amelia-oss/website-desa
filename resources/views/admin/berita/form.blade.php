@extends('admin.layouts.admin')

@section('title', $beritum->exists ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $beritum->exists ? 'Edit Berita' : 'Tambah Berita' }}</h1>

    <form action="{{ $beritum->exists ? route('admin.berita.update', $beritum) : route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm p-8 space-y-4">
        @csrf
        @if($beritum->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
            <input type="text" name="judul" value="{{ old('judul', $beritum->judul) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Konten <span class="text-red-500">*</span></label>
            <textarea name="konten" rows="12" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('konten', $beritum->konten) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis', $beritum->penulis) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                <input type="file" name="gambar" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
                @if($beritum->gambar)<p class="text-sm text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah.</p>@endif
            </div>
        </div>
        <div class="flex items-center space-x-6">
            <div class="flex items-center">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $beritum->is_published) ? 'checked' : '' }} class="w-4 h-4 text-sage focus:ring-sage rounded">
                <label class="ml-2 text-sm text-gray-700">Publikasikan</label>
            </div>
        </div>
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('admin.berita.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
            <button type="submit" class="btn-sage">{{ $beritum->exists ? 'Update' : 'Simpan' }}</button>
        </div>
    </form>
</div>
@endsection