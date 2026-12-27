@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<h1 class="text-center text-white fs-4 fw-bold mb-1" style="font-family:'Syne',sans-serif;">
    Welcome Back
</h1>
<p class="text-center text-muted small mb-4">Sign in to your admin panel</p>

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

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label text-light small">Email Address</label>
        <div class="input-group">
            <span class="input-group-text input-prefix border" style="border-right:0;border-radius:10px 0 0 10px;">
                <i class="bi bi-envelope"></i>
            </span>
            <input type="email" name="email" value="{{ old('email') }}"
                class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror"
                style="border-radius:0 10px 10px 0;"
                placeholder="admin@example.com" required autofocus>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label text-light small">Password</label>
        <div class="input-group">
            <span class="input-group-text input-prefix border" style="border-right:0;border-radius:10px 0 0 10px;">
                <i class="bi bi-lock"></i>
            </span>
            <input type="password" name="password" id="passwordInput"
                class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror"
                style="border-radius:0;"
                placeholder="••••••••" required>
            <button type="button" class="input-group-text input-prefix border border-start-0"
                style="border-radius:0 10px 10px 0;cursor:pointer;"
                onclick="togglePassword()">
                <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label text-muted small" for="remember">Remember me</label>
        </div>
        @if(Route::has('password.request'))
        <a href="{{ route('password.request') }}" class="small text-decoration-none" style="color:var(--accent);">
            Forgot password?
        </a>
        @endif
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
    </button>
</form>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>
@endpush
