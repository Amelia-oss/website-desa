@extends('admin.layouts.admin')

@section('title', $official->exists ? 'Edit Perangkat' : 'Tambah Perangkat')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $official->exists ? 'Edit Perangkat Desa' : 'Tambah Perangkat Desa' }}</h1>

    <form action="{{ $official->exists ? route('admin.officials.update', $official) : route('admin.officials.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm p-8 space-y-4">
        @csrf
        @if($official->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
            <input type="text" name="nama" value="{{ old('nama', $official->nama) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
            <input type="text" name="jabatan" value="{{ old('jabatan', $official->jabatan) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
            <input type="text" name="nip" value="{{ old('nip', $official->nip) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
            <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            @if($official->foto)<p class="text-sm text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah foto.</p>@endif
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('deskripsi', $official->deskripsi) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
            <input type="number" name="urutan" value="{{ old('urutan', $official->urutan ?? 0) }}" class="w-32 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('admin.officials.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
            <button type="submit" class="btn-sage">{{ $official->exists ? 'Update' : 'Simpan' }}</button>
        </div>
    </form>
</div>
@endsection