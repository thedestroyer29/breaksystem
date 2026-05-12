@extends('layouts.app')

@section('content')
<div class="bg-light min-vh-100 py-5">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold mb-1">Manage Orders</h1>
                <p class="text-muted mb-0">
                    Kelola transaksi dan pengiriman di sini.
                </p>
            </div>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Orders List --}}
        @forelse($orders as $order)
            <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
                <div class="row align-items-center">

                    {{-- Customer Info --}}
                    <div class="col-md-3">
                        <h5 class="fw-bold mb-2">
                            {{ $order->user->name ?? 'Guest' }}
                        </h5>

                        <p class="text-muted mb-1">
                            {{ $order->address }}
                        </p>

                        <small class="text-secondary">
                            Order ID: #{{ $order->id }}
                        </small>
                    </div>

                    {{-- Product Info --}}
                    <div class="col-md-4">
                        <h5 class="fw-bold mb-2">
                            {{ $order->product->name ?? 'Deleted Product' }}
                        </h5>

                        <p class="mb-1">
                            <strong>Quantity:</strong> {{ $order->quantity }} pcs
                        </p>

                        <h5 class="text-primary fw-bold mt-3">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </h5>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-2">
                        @if($order->status == 'completed')
                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                Selesai
                            </span>

                        @elseif($order->status == 'processing')
                            <span class="badge bg-primary px-3 py-2 rounded-pill">
                                Diproses
                            </span>

                        @else
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                Pending
                            </span>
                        @endif
                    </div>

                    {{-- Action --}}
                    <div class="col-md-3 text-end">

                        @if($order->status == 'processing' || $order->status == 'pending')
                            <form 
                                action="{{ route('admin.orders.confirm', $order->id) }}" 
                                method="POST"
                            >
                                @csrf

                                <button 
                                    type="submit" 
                                    class="btn btn-dark rounded-pill px-4"
                                >
                                    Konfirmasi
                                </button>
                            </form>
                        @else
                            <button 
                                class="btn btn-success rounded-pill px-4"
                                disabled
                            >
                                Completed
                            </button>
                        @endif

                    </div>

                </div>
            </div>

        @empty
            <div class="alert alert-secondary rounded-4">
                Belum ada pesanan masuk.
            </div>
        @endforelse

    </div>
</div>
@endsection