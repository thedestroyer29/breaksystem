@foreach($products as $product)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top">
            <div class="card-body text-center">
                <h5 class="fw-bold">{{ $product->name }}</h5>
                <p class="text-muted">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                <a href="{{ route('shop.detail', $product->id) }}" class="btn btn-dark w-100">View Product</a>
            </div>
        </div>
    </div>
@endforeach