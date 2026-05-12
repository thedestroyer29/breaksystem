@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Riwayat Pembelian</h2>
    
    @forelse($historyItems as $item)
        <div class="card border-0 shadow-sm mb-3 rounded-4 p-3">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img src="{{ asset('storage/' . $item->product->image) }}" class="img-fluid rounded">
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold mb-1">{{ $item->product->name }}</h5>
                    <small class="text-muted">Dibeli pada: {{ $item->updated_at->format('d M Y, H:i') }}</small>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="text-dark fw-bold d-block mb-1">Rp {{ number_format($item->total_price, 0, ',', '.') }}</span>
                    
                    @if($item->status == 'completed')
                        <span class="badge bg-success px-3 rounded-pill">Selesai</span>
                    @else
                        <span class="badge bg-warning text-dark px-3 rounded-pill">Menunggu Konfirmasi Admin</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <p class="text-muted">Belum ada riwayat transaksi.</p>
        </div>
    @endforelse
</div>
@endsection
