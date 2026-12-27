@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<h1 class="text-center text-white fs-4 fw-bold mb-1" style="font-family:'Syne',sans-serif;">
    Forgot Password?
</h1>
<p class="text-center text-muted small mb-4">
    No worries — enter your email and we'll send a reset link.
</p>

@if(session('status'))
<div class="alert alert-success rounded-3 small">
    <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger rounded-3 small">
    <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-4">
        <label class="form-label text-light small">Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="you@example.com" required autofocus>
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="bi bi-send me-2"></i>Email Reset Link
    </button>

    <p class="text-center text-muted small mt-4 mb-0">
        <a href="{{ route('login') }}" class="text-decoration-none" style="color:var(--accent);">
            Back to login
        </a>
    </p>
</form>
@endsection
