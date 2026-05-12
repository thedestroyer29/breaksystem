@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mt-5">
                <h3 class="fw-bold text-center mb-4">Sign In</h3>

                @if(session()->has('success'))
                    <div class="alert alert-success border-0 shadow-sm rounded-3">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session()->has('loginError'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('loginError') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="/login" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-pill px-3" placeholder="name@example.com" autofocus required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-bold">Login</button>
                </form>
                
                <div class="mt-4 text-center">
                    <small class="text-muted">Don't have an account? <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-none">Register</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection