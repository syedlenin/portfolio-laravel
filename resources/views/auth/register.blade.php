@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<h1 class="text-center text-white fs-4 fw-bold mb-1" style="font-family:'Syne',sans-serif;">
    Create Account
</h1>
<p class="text-center text-muted small mb-4">Set up your admin access</p>

@if($errors->any())
<div class="alert alert-danger rounded-3 small">
    <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label text-light small">Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Jane Doe" required autofocus>
    </div>

    <div class="mb-3">
        <label class="form-label text-light small">Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="you@example.com" required>
    </div>

    <div class="mb-3">
        <label class="form-label text-light small">Password</label>
        <input type="password" name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="••••••••" required>
    </div>

    <div class="mb-4">
        <label class="form-label text-light small">Confirm Password</label>
        <input type="password" name="password_confirmation"
            class="form-control" placeholder="••••••••" required>
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="bi bi-person-plus me-2"></i>Create Account
    </button>

    <p class="text-center text-muted small mt-4 mb-0">
        Already have an account?
        <a href="{{ route('login') }}" class="text-decoration-none" style="color:var(--accent);">Sign in</a>
    </p>
</form>
@endsection
