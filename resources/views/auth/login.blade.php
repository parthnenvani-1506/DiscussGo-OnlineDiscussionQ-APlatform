@extends('layouts.auth')

@section('title', 'Sign In - DiscussHub')

@section('auth_header')
    <h2>Welcome Back</h2>
    <p>Please sign in to your DiscussHub account</p>
@endsection

@section('content')
<form action="{{ route('login.post') }}" method="POST">
    @csrf

    <div class="sopan-form-group">
        <label class="sopan-form-label" for="email">
            <i class="bi bi-envelope-fill"></i> Email Address
        </label>
        <input type="email"
               class="sopan-form-control @error('email') is-invalid @enderror"
               id="email"
               name="email"
               value="{{ old('email') }}"
               required
               autofocus
               autocomplete="email"
               placeholder="Enter your email">
        @error('email')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="sopan-form-group">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="sopan-form-label mb-0" for="password">
                <i class="bi bi-lock-fill"></i> Password
            </label>
            <a href="{{ route('password.forgot.form') }}" class="small fw-semibold text-decoration-none" style="color: var(--brand-primary, #2563eb);">Forgot Password?</a>
        </div>
        <div class="sopan-password-wrapper">
            <input type="password"
                   class="sopan-form-control @error('password') is-invalid @enderror"
                   id="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="Enter your password">
            <button type="button" class="sopan-password-toggle" data-toggle-password="password" tabindex="-1" aria-label="Toggle password visibility">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="sopan-form-check">
        <input class="sopan-form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
        <label class="sopan-form-check-label" for="remember">
            Keep me signed in on this device
        </label>
    </div>

    <button type="submit" class="sopan-btn-primary">
        <i class="bi bi-box-arrow-in-right"></i> Sign In
    </button>
</form>

<div class="sopan-auth-footer-links">
    Don't have an account yet? <a href="{{ route('register') }}">Create an account</a>
</div>
@endsection
