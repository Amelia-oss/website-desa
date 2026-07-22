@extends('admin.layouts.admin')

@section('title', $agenda->exists ? 'Edit Agenda' : 'Tambah Agenda')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $agenda->exists ? 'Edit Agenda' : 'Tambah Agenda' }}</h1>

    <form action="{{ $agenda->exists ? route('admin.agendas.update', $agenda) : route('admin.agendas.store') }}" method="POST" class="bg-white rounded-xl shadow-sm p-8 space-y-4">
        @csrf
        @if($agenda->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
            <input type="text" name="judul" value="{{ old('judul', $agenda->judul) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $agenda->tanggal ? \Carbon\Carbon::parse($agenda->tanggal)->format('Y-m-d') : '') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Waktu</label>
                <input type="time" name="waktu" value="{{ old('waktu', $agenda->waktu ? \Carbon\Carbon::parse($agenda->waktu)->format('H:i') : '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
            <input type="text" name="lokasi" value="{{ old('lokasi', $agenda->lokasi) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none" placeholder="Kantor Desa / Balai Desa">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
                <option value="akan_datang" {{ old('status', $agenda->status) == 'akan_datang' ? 'selected' : '' }}>Akan Datang</option>
                <option value="berlangsung" {{ old('status', $agenda->status) == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                <option value="selesai" {{ old('status', $agenda->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('admin.agendas.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
            <button type="submit" class="btn-sage">{{ $agenda->exists ? 'Update' : 'Simpan' }}</button>
        </div>
    </form>
</div>
@endsection