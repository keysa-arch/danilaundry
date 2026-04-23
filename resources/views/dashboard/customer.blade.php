@extends('adminlte::page')

@section('title', 'Dashboard Customer')

@section('content')

<div class="container-fluid py-3">

{{-- Header --}}

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Dashboard</h5>
    <small class="text-muted">
      {{ \Carbon\Carbon::now()->format('d M Y') }}
    </small>
  </div>

{{-- Statistik --}}
@php
$transaksis = $transaksis ?? collect();
@endphp

  <div class="row text-center mb-4">
    <div class="col-md-4">
      <div class="border rounded p-3">
        <h6 class="text-muted mb-1">Total Pesanan</h6>
        <h5>{{ $transaksis->count() }}</h5>
      </div>
    </div>

```
<div class="col-md-4">
  <div class="border rounded p-3">
    <h6 class="text-muted mb-1">Total Bayar</h6>
    <h5>Rp {{ number_format($transaksis->sum('total'),0,',','.') }}</h5>
  </div>
</div>

<div class="col-md-4">
  <div class="border rounded p-3">
    <h6 class="text-muted mb-1">Diproses</h6>
    <h5>{{ $transaksis->where('status','process')->count() }}</h5>
  </div>
</div>
```

  </div>

{{-- Tombol --}}

  <div class="mb-3 text-end">
    <a href="{{ route('customer.transaksi.create') }}" class="btn btn-primary btn-sm">
      + Transaksi
    </a>
  </div>

{{-- Tabel --}}

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-sm mb-0">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Service</th>
            <th>Kg</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
          </tr>
        </thead>

```
    <tbody>
      @forelse ($transaksis as $i => $trx)
      <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $trx->service->name ?? '-' }}</td>
        <td>{{ $trx->qty }}</td>
        <td>Rp {{ number_format($trx->total,0,',','.') }}</td>
        <td>
          <span class="badge bg-secondary">
            {{ ucfirst($trx->status) }}
          </span>
        </td>
        <td>{{ $trx->created_at->format('d-m-Y') }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="6" class="text-center py-3">
          Belum ada data
        </td>
      </tr>
      @endforelse
    </tbody>

  </table>
</div>
```

  </div>

</div>

@stop
