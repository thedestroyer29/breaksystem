@extends('layouts.app')

@section('content')
<div class="bg-light min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>

                    <h2 class="fw-bold mb-2">Thank you, your order has been placed!</h2>
                    <p class="text-muted mb-4">Pesanan Anda sedang kami proses. Mohon tunggu konfirmasi admin.</p>

                    <div class="row text-start justify-content-center mb-4">
                        <div class="col-md-6 bg-light p-3 rounded-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Status:</span>
                                <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Order Date:</span>
                                <span class="fw-bold">{{ date('F d, Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('history') }}" class="btn btn-dark px-4 py-2 rounded-pill">
                            <i class="bi bi-clock-history me-2"></i>Lihat Riwayat Pembelian
                        </a>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                            Kembali Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection