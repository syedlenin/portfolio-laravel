@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')
<div class="text-center mb-3">
    <i class="bi bi-envelope-paper" style="font-size:2.5rem;color:var(--accent);"></i>
</div>
<h1 class="text-center text-white fs-4 fw-bold mb-1" style="font-family:'Syne',sans-serif;">
    Verify Your Email
</h1>
<p class="text-center text-muted small mb-4">
    Thanks for signing up! Before getting started, please verify your email address
    by clicking the link we just sent you. Didn't get it? We'll gladly send another.
</p>

@if(session('status') == 'verification-link-sent')
<div class="alert alert-success rounded-3 small">
    <i class="bi bi-check-circle me-2"></i>
    A new verification link has been sent to the email address you provided.
</div>
@endif

<form method="POST" action="{{ route('verification.send') }}" class="mb-3">
    @csrf
    <button type="submit" class="btn btn-auth">
        <i class="bi bi-arrow-repeat me-2"></i>Resend Verification Email
    </button>
</form>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-outline-secondary w-100">
        <i class="bi bi-box-arrow-right me-2"></i>Log Out
    </button>
</form>
@endsection
