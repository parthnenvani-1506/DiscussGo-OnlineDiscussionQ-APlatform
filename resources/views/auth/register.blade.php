@extends('layouts.auth')

@section('title', 'Create Account - DiscussHub')
@section('auth_max_width', '480px')

@section('auth_header')
    <h2>Join DiscussHub</h2>
    <p>Create your account to ask questions &amp; share knowledge</p>
    <div class="sopan-header-badge">
        <i class="bi bi-stars"></i>
        <span>+10 Reputation Points on Signup</span>
    </div>
@endsection

@section('content')
<form action="{{ route('register.post') }}" method="POST">
    @csrf

    <div class="sopan-form-group">
        <label class="sopan-form-label" for="user_name">
            <i class="bi bi-person-fill"></i> Username
        </label>
        <input type="text"
               class="sopan-form-control @error('user_name') is-invalid @enderror"
               id="user_name"
               name="user_name"
               value="{{ old('user_name') }}"
               required
               autofocus
               autocomplete="username"
               placeholder="developer_name">
        @error('user_name')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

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
               autocomplete="email"
               placeholder="Enter your email">
        @error('email')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="sopan-form-group">
        <label class="sopan-form-label" for="city">
            <i class="bi bi-geo-alt-fill"></i> City <span class="fw-normal ms-1" style="color: var(--text-muted);">(Optional)</span>
        </label>
        <input type="text"
               class="sopan-form-control @error('city') is-invalid @enderror"
               id="city"
               name="city"
               value="{{ old('city') }}"
               placeholder="Ahmedabad, India">
        @error('city')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <label class="sopan-form-label" for="password">
                <i class="bi bi-lock-fill"></i> Password
            </label>
            <div class="sopan-password-wrapper">
                <input type="password"
                       class="sopan-form-control @error('password') is-invalid @enderror"
                       id="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       placeholder="Min 6 chars">
                <button type="button" class="sopan-password-toggle" data-toggle-password="password" tabindex="-1" aria-label="Toggle password visibility">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
            @enderror
        </div>

        <div class="col-sm-6">
            <label class="sopan-form-label" for="password_confirmation">
                <i class="bi bi-shield-check"></i> Confirm
            </label>
            <div class="sopan-password-wrapper">
                <input type="password"
                       class="sopan-form-control"
                       id="password_confirmation"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Re-enter">
                <button type="button" class="sopan-password-toggle" data-toggle-password="password_confirmation" tabindex="-1" aria-label="Toggle confirm password visibility">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
    </div>

    <button type="submit" class="sopan-btn-primary">
        <i class="bi bi-person-plus-fill"></i> Register &amp; Get 10 Pts
    </button>
</form>

<div class="sopan-auth-footer-links">
    Already have an account? <a href="{{ route('login') }}">Sign in</a>
</div>
@endsection
