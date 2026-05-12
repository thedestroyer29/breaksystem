@extends('layouts.app')

@section('content')
<div class="bg-light min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 p-4">

                    <h2 class="fw-bold mb-4">
                        Edit Product
                    </h2>

                    {{-- Error Validation --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form 
                        action="{{ route('products.update', $product->id) }}" 
                        method="POST" 
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PUT')

                        {{-- Product Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Produk
                            </label>

                            <input 
                                type="text" 
                                name="name" 
                                class="form-control"
                                value="{{ old('name', $product->name) }}"
                                required
                            >
                        </div>

                        {{-- Category --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kategori
                            </label>

                            <select 
                                name="category" 
                                class="form-select"
                                required
                            >
                                <option value="Pakaian"
                                    {{ $product->category == 'Pakaian' ? 'selected' : '' }}>
                                    Pakaian
                                </option>

                                <option value="Sepatu"
                                    {{ $product->category == 'Sepatu' ? 'selected' : '' }}>
                                    Sepatu
                                </option>

                                <option value="Aksesoris"
                                    {{ $product->category == 'Aksesoris' ? 'selected' : '' }}>
                                    Aksesoris
                                </option>
                            </select>
                        </div>

                        {{-- Price & Stock --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Harga
                                </label>

                                <input 
                                    type="number" 
                                    name="price" 
                                    class="form-control"
                                    value="{{ old('price', $product->price) }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Stock
                                </label>

                                <input 
                                    type="number" 
                                    name="stock" 
                                    class="form-control"
                                    value="{{ old('stock', $product->stock) }}"
                                    required
                                >
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Deskripsi
                            </label>

                            <textarea 
                                name="desc" 
                                rows="4"
                                class="form-control"
                            >{{ old('desc', $product->desc) }}</textarea>
                        </div>

                        {{-- Current Image --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">
                                Gambar Saat Ini
                            </label>

                            <img 
                                src="{{ asset('storage/' . $product->image) }}"
                                class="rounded border"
                                width="150"
                            >
                        </div>

                        {{-- Upload New Image --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Ganti Gambar
                            </label>

                            <input 
                                type="file" 
                                name="image" 
                                class="form-control"
                            >
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button 
                                type="submit" 
                                class="btn btn-dark rounded-pill px-4"
                            >
                                Update Product
                            </button>

                            <a 
                                href="{{ route('products.index') }}" 
                                class="btn btn-outline-secondary rounded-pill px-4"
                            >
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection