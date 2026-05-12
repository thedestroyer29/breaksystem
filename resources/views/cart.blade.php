@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Keranjang Belanja</h2>
    
    @if($cartItems->isEmpty())
        <div class="alert alert-light border p-5 text-center rounded-4">
            <p class="text-muted">Keranjang kamu masih kosong.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-dark rounded-pill">Mulai Belanja</a>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th class="text-center">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/' . $item->product->image) }}" width="60" class="rounded me-3">
                                <span class="fw-bold">{{ $item->product->name }}</span>
                            </div>
                        </td>
                        <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">1 Pcs</span></td>
                        <td class="text-center">
                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-close" aria-label="Close" onclick="return confirm('Hapus produk?')"></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <h4 class="fw-bold">Total: Rp {{ number_format($cartItems->sum('total_price'), 0, ',', '.') }}</h4>
                <a href="{{ route('checkout') }}" class="btn btn-dark btn-lg px-5 rounded-pill fw-bold">Lanjut ke Checkout</a>
            </div>
        </div>
    @endif
</div>
@endsection