@extends('admin.layouts.admin')

@section('title', $statistic->exists ? 'Edit Statistik' : 'Tambah Statistik')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $statistic->exists ? 'Edit Statistik' : 'Tambah Statistik' }}</h1>

    <form action="{{ $statistic->exists ? route('admin.statistics.update', $statistic) : route('admin.statistics.store') }}" method="POST" class="bg-white rounded-xl shadow-sm p-8 space-y-4">
        @csrf
        @if($statistic->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
            <select name="kategori" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
                <option value="">Pilih Kategori</option>
                @foreach(['penduduk', 'pendidikan', 'pekerjaan', 'wilayah', 'ekonomi', 'sosial', 'lainnya'] as $k)
                <option value="{{ $k }}" {{ old('kategori', $statistic->kategori) == $k ? 'selected' : '' }}>{{ ucfirst($k) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Label <span class="text-red-500">*</span></label>
            <input type="text" name="label" value="{{ old('label', $statistic->label) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai <span class="text-red-500">*</span></label>
            <input type="number" step="0.01" name="nilai" value="{{ old('nilai', $statistic->nilai) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
            <input type="text" name="satuan" value="{{ old('satuan', $statistic->satuan) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none" placeholder="Jiwa, Ha, RW, RT, dll">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
            <input type="number" name="tahun" value="{{ old('tahun', $statistic->tahun) }}" class="w-32 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-sage focus:border-sage outline-none">
        </div>
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('admin.statistics.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
            <button type="submit" class="btn-sage">{{ $statistic->exists ? 'Update' : 'Simpan' }}</button>
        </div>
    </form>
</div>
@endsection