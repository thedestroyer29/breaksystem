@extends('layouts.app')

@section('content')
<div class="bg-light min-vh-100 py-5">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold">Manage Products</h1>

            <a href="{{ route('products.create') }}" 
               class="btn btn-dark rounded-pill px-4 py-2">
                Add Product
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Product List --}}
        @forelse($products as $product)
            <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
                <div class="row align-items-center">

                    {{-- Product Image --}}
                    <div class="col-md-3 text-center">
                        <img 
                            src="{{ asset('storage/' . $product->image) }}" 
                            alt="{{ $product->name }}"
                            class="img-fluid rounded-4 border"
                            style="width:200px; height:200px; object-fit:cover;"
                        >
                    </div>

                    {{-- Product Info --}}
                    <div class="col-md-6">
                        <h3 class="fw-bold mb-2">
                            {{ $product->name }}
                        </h3>

                        <h4 class="text-primary fw-bold mb-3">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h4>

                        <p class="mb-1">
                            <strong>Category:</strong> {{ $product->category }}
                        </p>

                        <p class="mb-1">
                            <strong>Stock:</strong> {{ $product->stock }}
                        </p>

                        @if($product->desc)
                            <p class="text-muted mt-2">
                                {{ $product->desc }}
                            </p>
                        @endif
                    </div>

                    {{-- Action Buttons --}}
                    <div class="col-md-3 text-end">
                        <a href="{{ route('products.edit', $product->id) }}" 
                           class="btn btn-dark rounded-pill px-4 me-2">
                            Edit
                        </a>

                        <form 
                            action="{{ route('products.destroy', $product->id) }}" 
                            method="POST" 
                            class="d-inline"
                        >
                            @csrf
                            @method('DELETE')

                            <button 
                                type="submit" 
                                class="btn btn-danger rounded-pill px-4"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')"
                            >
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        @empty
            <div class="alert alert-secondary rounded-4">
                Belum ada produk.
            </div>
        @endforelse

    </div>
</div>
@endsection