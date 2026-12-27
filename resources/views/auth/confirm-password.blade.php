@extends('layouts.auth')

@section('title', 'Confirm Password')

@section('content')
<div class="text-center mb-3">
    <i class="bi bi-shield-lock" style="font-size:2.5rem;color:var(--accent);"></i>
</div>
<h1 class="text-center text-white fs-4 fw-bold mb-1" style="font-family:'Syne',sans-serif;">
    Confirm Password
</h1>
<p class="text-center text-muted small mb-4">
    This is a secure area. Please confirm your password before continuing.
</p>

@if($errors->any())
<div class="alert alert-danger rounded-3 small">
    <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <div class="mb-4">
        <label class="form-label text-light small">Password</label>
        <input type="password" name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="••••••••" required autofocus>
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="bi bi-unlock me-2"></i>Confirm
    </button>
</form>
@endsection
