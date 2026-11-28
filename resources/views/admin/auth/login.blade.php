@extends('layouts.auth')

@section('title', 'Admin Sign In - DiscussHub Control Center')

@section('content')
<form action="{{ route('admin.login.post') }}" method="POST">
    @csrf

    <div class="sopan-form-group">
        <label class="sopan-form-label" for="email">
            <i class="bi bi-shield-check"></i> Admin Email or Username
        </label>
        <input type="text"
               class="sopan-form-control @error('email') is-invalid @enderror"
               id="email"
               name="email"
               value="{{ old('email', 'admin@discusshub.ai') }}"
               required
               autofocus
               placeholder="admin or admin@discusshub.ai">
        @error('email')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <div class="sopan-form-group mb-4">
        <label class="sopan-form-label" for="password">
            <i class="bi bi-key-fill"></i> Master Password
        </label>
        <div class="sopan-password-wrapper">
            <input type="password"
                   class="sopan-form-control @error('password') is-invalid @enderror"
                   id="password"
                   name="password"
                   required
                   placeholder="Enter master password">
            <button type="button" class="sopan-password-toggle" data-toggle-password="password" tabindex="-1" aria-label="Toggle password visibility">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="sopan-btn-primary">
        <i class="bi bi-unlock-fill"></i> Authorize &amp; Enter Console
    </button>
</form>
@endsection
