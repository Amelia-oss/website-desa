@extends('admin.layouts.admin')

@section('title', $potential->exists ? 'Edit Potensi' : 'Tambah Potensi')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $potential->exists ? 'Edit Potensi Desa' : 'Tambah Potensi Desa' }}</h1>

    <form action="{{ $potential->exists ? route('admin.potentials.update', $potential) : route('admin.potentials.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm p-8 space-y-4">
        @csrf
        @if($potential->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
            <input type="text" name="judul" value="{{ old('judul', $potential->judul) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
                <option value="">Pilih Kategori</option>
                @foreach(['wisata', 'pertanian', 'perikanan', 'kerajinan', 'kuliner', 'sumber_daya', 'lainnya'] as $k)
                <option value="{{ $k }}" {{ old('kategori', $potential->kategori) == $k ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $k)) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('deskripsi', $potential->deskripsi) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
            <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            @if($potential->foto)<p class="text-sm text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah foto.</p>@endif
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Ikon (emoji)</label>
            <input type="text" name="ikon" value="{{ old('ikon', $potential->ikon) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none" placeholder="🌟 🏖️ 🌾">
        </div>
        <div class="flex items-center">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $potential->is_active) ? 'checked' : '' }} class="w-4 h-4 text-sage focus:ring-sage rounded">
            <label class="ml-2 text-sm text-gray-700">Aktif</label>
        </div>
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('admin.potentials.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
            <button type="submit" class="btn-sage">{{ $potential->exists ? 'Update' : 'Simpan' }}</button>
        </div>
    </form>
</div>
@endsection