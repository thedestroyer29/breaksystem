@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Checkout</h2>
    <form action="{{ route('place.order') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-7">
                <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
                    <h5 class="fw-bold mb-3">Billing Address</h5>
                    <textarea name="address" class="form-control mb-4" rows="4" placeholder="Alamat Lengkap" required></textarea>
                    
                    <h5 class="fw-bold mb-3">Payment Method</h5>
                    <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="Bank Transfer" checked> Bank Transfer</div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="E-Wallet"> E-Wallet</div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-light">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between h5 fw-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-3 mt-3 rounded-pill fw-bold">Place Order</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection