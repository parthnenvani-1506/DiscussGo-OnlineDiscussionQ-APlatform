@extends('layouts.auth')

@section('title', 'Reset Password - DiscussHub')

@section('auth_header')
    <h2>Forgot Password?</h2>
    <p>Enter your registered email to receive a 6-digit reset code</p>
@endsection

@section('content')

{{-- Form --}}
<form action="{{ route('password.forgot.send') }}" method="POST" novalidate>
    @csrf

    <div class="sopan-form-group mb-4">
        <label for="email" class="sopan-form-label">
            <i class="bi bi-envelope-fill"></i> Email Address
        </label>
        <input
            type="email"
            class="sopan-form-control @error('email') is-invalid @enderror"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
            placeholder="name@example.com"
            autocomplete="email"
        >
        @error('email')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="sopan-btn-primary mb-2">
        <i class="bi bi-send"></i> Send Verification Code
    </button>
</form>

<div class="sopan-auth-footer-links">
    Remember your password?
    <a href="{{ route('login') }}">
        <i class="bi bi-arrow-left me-1"></i>Back to Sign In
    </a>
</div>

@endsection
