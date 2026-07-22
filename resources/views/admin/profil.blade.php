@extends('admin.layouts.admin')

@section('title', 'Profil Desa')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Profil Desa</h1>

    <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm p-8 space-y-4">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Desa <span class="text-red-500">*</span></label>
                <input type="text" name="nama_desa" value="{{ old('nama_desa', $profil->nama_desa) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                <input type="text" name="kode_pos" value="{{ old('kode_pos', $profil->kode_pos) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
            <textarea name="alamat" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('alamat', $profil->alamat) }}</textarea>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                <input type="text" name="kecamatan" value="{{ old('kecamatan', $profil->kecamatan) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kabupaten</label>
                <input type="text" name="kabupaten" value="{{ old('kabupaten', $profil->kabupaten) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                <input type="text" name="provinsi" value="{{ old('provinsi', $profil->provinsi) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
        </div>

        <hr class="my-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sejarah Desa</label>
            <textarea name="sejarah" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('sejarah', $profil->sejarah) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Visi</label>
            <textarea name="visi" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('visi', $profil->visi) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Misi</label>
            <textarea name="misi" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('misi', $profil->misi) }}</textarea>
        </div>

        <hr class="my-4">

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $profil->telepon) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $profil->email) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp (nomor, tanpa +)</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $profil->whatsapp) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none" placeholder="62812xxxxxx">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                <input type="url" name="website" value="{{ old('website', $profil->website) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                <input type="file" name="logo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
                @if($profil->logo)<p class="text-sm text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah.</p>@endif
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hero Image</label>
                <input type="file" name="hero_image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
                @if($profil->hero_image)<p class="text-sm text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah.</p>@endif
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Embed Google Maps (iframe)</label>
            <textarea name="map_embed" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none" placeholder="<iframe src=...></iframe>">{{ old('map_embed', $profil->map_embed) }}</textarea>
            <p class="text-xs text-gray-400 mt-1">Copy paste embed iframe dari Google Maps.</p>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="btn-sage">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection