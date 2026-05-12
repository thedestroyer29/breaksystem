@extends('layouts.app')

@section('content')
<div class="bg-light min-vh-100">
    <div class="container py-5">
        <div class="rounded-4 overflow-hidden position-relative shadow-sm mb-5 bg-dark" style="height: 350px;">
            <img src="localstorage/banner.jpg" 
                 class="w-100 opacity-50" style="height: 100%; object-fit: cover;" alt="Banner">
            
            <div class="position-absolute top-50 start-0 translate-middle-y ps-5 text-white">
                <h1 class="display-4 fw-bold">Year Promo!</h1>
                <p class="fs-4">Diskon spesial hingga 50% hanya untukmu.</p>
                <a href="#products" class="btn btn-light btn-lg px-4 fw-bold rounded-pill">Belanja Sekarang</a>
            </div>
        </div>

        <div id="products" class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0">
                {{ request('category') ? 'Kategori: ' . request('category') : 'Produk Terbaru' }}
            </h2>
            
            <div class="dropdown">
                <button class="btn btn-outline-dark dropdown-toggle rounded-pill px-4" data-bs-toggle="dropdown">
                    <i class="bi bi-filter"></i> {{ request('category') ?: 'Pilih Kategori' }}
                </button>
                <ul class="dropdown-menu shadow border-0">
                    <li><a class="dropdown-item" href="{{ route('shop.index') }}">Semua Produk</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('shop.index', ['category' => 'Pakaian']) }}">Pakaian</a></li>
                    <li><a class="dropdown-item" href="{{ route('shop.index', ['category' => 'Sepatu']) }}">Sepatu</a></li>
                    <li><a class="dropdown-item" href="{{ route('shop.index', ['category' => 'Aksesoris']) }}">Aksesoris</a></li>
                </ul>
            </div>
        </div>

        <div class="row">
            @forelse($products as $product)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden product-card">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="card-img-top" 
                                 style="height: 280px; object-fit: cover;" 
                                 alt="{{ $product->name }}">
                        </div>
                        
                        <div class="card-body">
                            <h5 class="fw-bold mb-1 text-truncate">{{ $product->name }}</h5>
                            <p class="text-muted small mb-2">{{ Str::limit($product->desc, 50) }}</p>
                            
                            <h5 class="text-dark fw-bold mb-3">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </h5>
                            
                            <a href="{{ route('detail', $product->id) }}" class="btn btn-dark w-100 rounded-pill fw-bold">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="py-5">
                        <span class="display-1 text-muted opacity-25">📦</span>
                        <p class="text-muted fs-5 mt-3">Tidak ada produk ditemukan di kategori "{{ request('category') }}"</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-dark rounded-pill mt-2">Lihat Semua Produk</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection