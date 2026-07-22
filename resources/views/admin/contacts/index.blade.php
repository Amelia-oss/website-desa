@extends('admin.layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Pesan Masuk</h1>
</div>

<div class="space-y-4">
    @foreach($contacts as $item)
    <div class="bg-white rounded-xl shadow-sm p-6 {{ $item->dibaca ? '' : 'border-l-4 border-sage' }}">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="font-bold text-gray-800">{{ $item->nama }}</h3>
                <div class="flex items-center space-x-4 text-sm text-gray-500 mt-1">
                    <span>✉️ {{ $item->email }}</span>
                    @if($item->telepon)<span>📞 {{ $item->telepon }}</span>@endif
                </div>
            </div>
            <div class="text-right text-sm text-gray-400">
                <p>{{ $item->created_at->isoFormat('DD MMM YYYY HH:mm') }}</p>
                @if(!$item->dibaca)
                <form action="{{ route('admin.contacts.markread', $item) }}" method="POST" class="mt-2">@csrf
                    <button type="submit" class="text-sage hover:text-sage-dark text-sm font-medium">Tandai sudah dibaca</button>
                </form>
                @else
                <span class="text-green-600 text-xs">✓ Sudah dibaca</span>
                @endif
            </div>
        </div>
        <div class="mt-4 p-4 bg-gray-50 rounded-lg">
            <p class="text-gray-700">{{ $item->pesan }}</p>
        </div>
        <div class="mt-4 flex justify-end">
            <form action="{{ route('admin.contacts.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@if($contacts->count() == 0)
<div class="text-center py-12 text-gray-500">Belum ada pesan masuk.</div>
@endif
@endsection