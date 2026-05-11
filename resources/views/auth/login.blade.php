@extends('layouts.app')

@section('content')
<div class="container-fluid vh-100 d-flex justify-content-center align-items-center bg-light">
    <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary">Welcome Back</h3>
                    <p class="text-muted">Please sign in to your account</p>
                </div>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-lg bg-light border-0 px-4 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus style="border-radius: 10px;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg bg-light border-0 px-4 @error('password') is-invalid @enderror" required style="border-radius: 10px;">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm" style="border-radius: 10px; background-color: #7B1FA2; border: none;">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
