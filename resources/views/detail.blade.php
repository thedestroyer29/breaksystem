@extends('layouts.app')

@section('content')
<div class="bg-light min-vh-100 py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
        </nav>

        <div class="row g-5">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white p-2">
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         class="img-fluid rounded-3" 
                         alt="{{ $product->name }}"
                         style="width: 100%; height: 500px; object-fit: cover;">
                </div>
            </div>

            <div class="col-md-6">
                <div class="ps-md-4">
                    <span class="badge bg-dark px-3 py-2 rounded-pill mb-3 shadow-sm">{{ $product->category }}</span>
                    <h1 class="fw-bold display-5 mb-2 text-dark">{{ $product->name }}</h1>
                    
                    <h2 class="text-dark fw-bold mb-4 display-6">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </h2>
                    
                    <hr class="my-4 opacity-10">
                    
                    <h5 class="fw-bold mb-3 text-dark">Deskripsi Produk</h5>
                    <p class="text-muted lh-lg mb-4" style="text-align: justify;">
                        {{ $product->desc ?: 'Tidak ada deskripsi detail untuk produk ini.' }}
                    </p>

                    <div class="d-flex align-items-center gap-3 mb-5">
                        <div class="bg-white border rounded-pill px-4 py-2 shadow-sm">
                            <span class="text-muted small">Tersedia: </span>
                            <span class="fw-bold text-dark">{{ $product->stock }} Pcs</span>
                        </div>
                    </div>

                    <div class="d-grid gap-3 d-md-flex">
                        @auth
                            @if(Auth::user()->email == 'admin@gmail.com')
                               
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-lg px-5 py-3 rounded-pill fw-bold flex-grow-1 shadow">
                                    <i class="bi bi-pencil-square me-2"></i> Edit Produk
                                </a>
                            @else
                              
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-dark btn-lg px-5 py-3 rounded-pill fw-bold w-100 shadow">
                                    <i class="bi bi-cart-plus me-2"></i> Tambah ke Keranjang
                                </button>
                            </form>
                            @endif
                        @else
                            
                            <a href="{{ route('login') }}" class="btn btn-dark btn-lg px-5 py-3 rounded-pill fw-bold flex-grow-1 shadow">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Login untuk Membeli
                            </a>
                        @endauth

                        <a href="{{ route('shop.index') }}" class="btn btn-outline-dark btn-lg px-4 py-3 rounded-pill fw-semibold">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection