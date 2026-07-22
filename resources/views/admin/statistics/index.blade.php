@extends('admin.layouts.admin')

@section('title', 'Statistik')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Statistik Desa</h1>
    <a href="{{ route('admin.statistics.create') }}" class="btn-sage">+ Tambah</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Kategori</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Label</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Nilai</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Satuan</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Tahun</th>
                <th class="text-right px-6 py-3 text-sm font-medium text-gray-500">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($statistics as $stat)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4"><span class="px-3 py-1 bg-sage/10 text-sage-dark rounded-full text-xs font-medium">{{ $stat->kategori }}</span></td>
                <td class="px-6 py-4 font-medium text-gray-800">{{ $stat->label }}</td>
                <td class="px-6 py-4 text-gray-600">{{ number_format($stat->nilai) }}</td>
                <td class="px-6 py-4 text-gray-500 text-sm">{{ $stat->satuan ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $stat->tahun ?? '-' }}</td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.statistics.edit', $stat) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                    <form action="{{ route('admin.statistics.destroy', $stat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($statistics->count() == 0)
    <div class="text-center py-12 text-gray-500">Belum ada data statistik.</div>
    @endif
</div>
@endsection