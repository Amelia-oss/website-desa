@extends('admin.layouts.admin')

@section('title', 'Berita')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Berita Desa</h1>
    <a href="{{ route('admin.berita.create') }}" class="btn-sage">+ Tambah</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Gambar</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Judul</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Penulis</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Status</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Tanggal</th>
                <th class="text-right px-6 py-3 text-sm font-medium text-gray-500">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($berita as $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" class="w-16 h-12 object-cover rounded">
                    @else
                    <div class="w-16 h-12 bg-gray-100 rounded flex items-center justify-center text-gray-400 text-xs">No img</div>
                    @endif
                </td>
                <td class="px-6 py-4 font-medium text-gray-800">{{ $item->judul }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $item->penulis ?? '-' }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $item->is_published ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $item->is_published ? 'Published' : 'Draft' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-500 text-sm">{{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->isoFormat('DD MMM YYYY') : '-' }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.berita.edit', $item) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                    <form action="{{ route('admin.berita.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($berita->count() == 0)
    <div class="text-center py-12 text-gray-500">Belum ada berita.</div>
    @endif
</div>
@endsection