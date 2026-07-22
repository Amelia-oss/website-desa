@extends('admin.layouts.admin')

@section('title', 'Perangkat Desa')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Perangkat Desa</h1>
    <a href="{{ route('admin.officials.create') }}" class="btn-sage">+ Tambah</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Foto</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Nama</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Jabatan</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">NIP</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Urutan</th>
                <th class="text-right px-6 py-3 text-sm font-medium text-gray-500">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($officials as $official)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    @if($official->foto)
                    <img src="{{ asset('storage/' . $official->foto) }}" class="w-10 h-10 rounded-full object-cover">
                    @else
                    <div class="w-10 h-10 bg-sage/10 rounded-full flex items-center justify-center text-sage font-bold">{{ substr($official->nama, 0, 1) }}</div>
                    @endif
                </td>
                <td class="px-6 py-4 font-medium text-gray-800">{{ $official->nama }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $official->jabatan }}</td>
                <td class="px-6 py-4 text-gray-500 text-sm">{{ $official->nip ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $official->urutan }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.officials.edit', $official) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                    <form action="{{ route('admin.officials.destroy', $official) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($officials->count() == 0)
    <div class="text-center py-12 text-gray-500">Belum ada data perangkat desa.</div>
    @endif
</div>
@endsection