@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<h1 class="text-center text-white fs-4 fw-bold mb-1" style="font-family:'Syne',sans-serif;">
    Reset Password
</h1>
<p class="text-center text-muted small mb-4">Choose a new password for your account</p>

@if($errors->any())
<div class="alert alert-danger rounded-3 small">
    <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="mb-3">
        <label class="form-label text-light small">Email Address</label>
        <input type="email" name="email" value="{{ old('email', $request->email) }}"
            class="form-control @error('email') is-invalid @enderror"
            required autofocus>
    </div>

    <div class="mb-3">
        <label class="form-label text-light small">New Password</label>
        <input type="password" name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="••••••••" required>
    </div>

    <div class="mb-4">
        <label class="form-label text-light small">Confirm New Password</label>
        <input type="password" name="password_confirmation"
            class="form-control" placeholder="••••••••" required>
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="bi bi-key me-2"></i>Reset Password
    </button>
</form>
@endsection
