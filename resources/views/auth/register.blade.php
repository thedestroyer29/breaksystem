@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
                <h3 class="fw-bold text-center mb-4">Create Account</h3>

                <form action="/register" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control rounded-pill px-3 @error('name') is-invalid @enderror" placeholder="Your Name" value="{{ old('name') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-pill px-3 @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3 @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-pill px-3" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-bold shadow-sm">Register Now</button>
                </form>
                
                <div class="mt-4 text-center">
                    <small class="text-muted">Already have an account? <a href="/login" class="text-dark fw-bold text-decoration-none">Sign In</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection