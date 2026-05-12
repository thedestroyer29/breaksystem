@extends('layouts.app')

@section('content')
<div class="bg-light min-vh-100 py-5">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card border-0 shadow-sm rounded-4 p-4">

                    {{-- Header --}}
                    <div class="mb-4">
                        <h1 class="fw-bold mb-1">
                            Add New Product
                        </h1>

                        <p class="text-muted mb-0">
                            Tambahkan produk baru ke dalam katalog toko.
                        </p>
                    </div>

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 border-0 shadow-sm">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form 
                        action="{{ route('products.store') }}" 
                        method="POST" 
                        enctype="multipart/form-data"
                    >
                        @csrf

                        {{-- Product Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Produk
                            </label>

                            <input 
                                type="text" 
                                name="name" 
                                class="form-control rounded-3"
                                placeholder="Contoh: Sepatu Sneakers"
                                value="{{ old('name') }}"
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
                                class="form-select rounded-3"
                                required
                            >
                                <option value="" disabled selected>
                                    Pilih Kategori
                                </option>

                                <option value="Pakaian">
                                    Pakaian
                                </option>

                                <option value="Sepatu">
                                    Sepatu
                                </option>

                                <option value="Aksesoris">
                                    Aksesoris
                                </option>
                            </select>
                        </div>

                        {{-- Price & Stock --}}
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Harga (Rp)
                                </label>

                                <input 
                                    type="number" 
                                    name="price" 
                                    class="form-control rounded-3"
                                    placeholder="150000"
                                    value="{{ old('price') }}"
                                    required
                                >

                                <small class="text-muted">
                                    Masukkan angka tanpa titik.
                                </small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Stock Barang
                                </label>

                                <input 
                                    type="number" 
                                    name="stock" 
                                    class="form-control rounded-3"
                                    placeholder="10"
                                    value="{{ old('stock') }}"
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
                                class="form-control rounded-3"
                                placeholder="Jelaskan detail produk..."
                            >{{ old('desc') }}</textarea>
                        </div>

                        {{-- Product Image --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Foto Produk
                            </label>

                            <input 
                                type="file" 
                                name="image" 
                                class="form-control rounded-3"
                                required
                            >
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">

                            <button 
                                type="submit" 
                                class="btn btn-dark rounded-pill px-5 py-2 fw-bold"
                            >
                                Simpan Produk
                            </button>

                            <a 
                                href="{{ route('products.index') }}" 
                                class="btn btn-outline-secondary rounded-pill px-4 py-2"
                            >
                                Batal
                            </a>

                        </div>

                    </form>

                </div>

            </div>
        </div>

    </div>
</div>
@endsection