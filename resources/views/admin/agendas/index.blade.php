@extends('admin.layouts.admin')

@section('title', 'Agenda')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Agenda Desa</h1>
    <a href="{{ route('admin.agendas.create') }}" class="btn-sage">+ Tambah</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Judul</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Tanggal</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Lokasi</th>
                <th class="text-left px-6 py-3 text-sm font-medium text-gray-500">Status</th>
                <th class="text-right px-6 py-3 text-sm font-medium text-gray-500">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($agendas as $item)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $item->judul }}</td>
                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('DD MMM YYYY') }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $item->lokasi ?? '-' }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium
                        @if($item->status == 'akan_datang') bg-blue-100 text-blue-700
                        @elseif($item->status == 'berlangsung') bg-green-100 text-green-700
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ $item->status == 'akan_datang' ? 'Akan Datang' : ($item->status == 'berlangsung' ? 'Berlangsung' : 'Selesai') }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.agendas.edit', $item) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                    <form action="{{ route('admin.agendas.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($agendas->count() == 0)
    <div class="text-center py-12 text-gray-500">Belum ada agenda.</div>
    @endif
</div>
@endsection