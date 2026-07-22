@extends('layouts.app')

@section('title', 'Statistik Desa')

@push('styles')
<style>
    .stat-card:hover { transform: translateY(-4px); }
</style>
@endpush

@section('content')
<section class="bg-gradient-to-br from-sage to-sage-dark text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Statistik Desa</h1>
        <p class="text-cream">Data statistik {{ $profil->nama_desa ?? 'Website Desa' }}</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $groupedStats = $statistics->groupBy('kategori');
        @endphp

        @if($groupedStats->count() > 0)
            @foreach($groupedStats as $kategori => $items)
            <div class="mb-16">
                <h2 class="text-2xl font-bold text-sage-dark mb-8 capitalize">{{ $kategori }}</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                    @foreach($items as $item)
                    <div class="card p-6 text-center stat-card transition-all duration-300">
                        <div class="text-3xl font-bold text-sage mb-1">{{ number_format($item->nilai) }}</div>
                        <div class="text-gray-600 text-sm font-medium">{{ $item->label }}</div>
                        @if($item->satuan)<div class="text-xs text-gray-400">{{ $item->satuan }}</div>@endif
                    </div>
                    @endforeach
                </div>

                <div class="card p-6">
                    <canvas id="chart-{{ Str::slug($kategori) }}" class="w-full h-64"></canvas>
                </div>
            </div>
            @endforeach
        @else
            <div class="text-center py-12">
                <p class="text-gray-500">Belum ada data statistik.</p>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if($groupedStats->count() > 0)
        @foreach($groupedStats as $kategori => $items)
        (function() {
            const ctx = document.getElementById('chart-{{ Str::slug($kategori) }}');
            if (!ctx) return;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($items->pluck('label')->toArray()) !!},
                    datasets: [{
                        label: '{{ ucfirst($kategori) }}',
                        data: {!! json_encode($items->pluck('nilai')->toArray()) !!},
                        backgroundColor: 'rgba(138, 154, 91, 0.7)',
                        borderColor: '#8A9A5B',
                        borderWidth: 2,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        })();
        @endforeach
    @endif
});
</script>
@endpush