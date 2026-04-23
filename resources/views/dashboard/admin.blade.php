@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content')

<div class="container py-4">

```
{{-- Header --}}
<div class="d-flex justify-content-between mb-4">
    <h6 class="mb-0">Admin Dashboard</h6>
    <small class="text-muted">
        {{ \Carbon\Carbon::now()->format('d M Y') }}
    </small>
</div>

{{-- Statistik --}}
<div class="row text-center mb-4">
    <div class="col">
        <small class="text-muted">Transaksi</small>
        <div>{{ \App\Models\Transaksi::count() }}</div>
    </div>
    <div class="col">
        <small class="text-muted">Member</small>
        <div>{{ \App\Models\Member::count() }}</div>
    </div>
</div>

{{-- Grafik --}}
<div class="card mb-4">
    <div class="card-body">
        <canvas id="chart" height="90"></canvas>
    </div>
</div>

{{-- Transaksi Terbaru --}}
<div class="card mb-4">
    <div class="card-body p-2">

        @php
            $notifs = \App\Models\Transaksi::latest()->take(5)->get();
        @endphp

        @forelse ($notifs as $n)
            <div class="d-flex justify-content-between small border-bottom py-2">
                <span>{{ $n->service->name ?? 'Transaksi' }}</span>
                <span class="text-muted">
                    Rp {{ number_format($n->total,0,',','.') }}
                </span>
            </div>
        @empty
            <div class="text-center text-muted py-2">
                Tidak ada data
            </div>
        @endforelse

    </div>
</div>

{{-- Menu --}}
<div class="row text-center">
    <div class="col">
        <a href="{{ route('transaksi.index') }}" class="text-decoration-none">Transaksi</a>
    </div>
    <div class="col">
        <a href="{{ route('laporan.index') }}" class="text-decoration-none">Laporan</a>
    </div>
    <div class="col">
        <a href="{{ route('service.index') }}" class="text-decoration-none">Service</a>
    </div>
</div>
```

</div>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
@php
    $labels = [];
    $data = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = \Carbon\Carbon::now()->subDays($i);
        $labels[] = $date->format('d M');
        $data[] = \App\Models\Transaksi::whereDate('created_at', $date)->count();
    }
@endphp

new Chart(document.getElementById('chart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            data: {!! json_encode($data) !!},
            borderWidth: 2,
            fill: false
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

@stop
