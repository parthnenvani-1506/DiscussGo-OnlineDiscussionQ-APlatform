<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ rtrim(config('app.url'), '/') }}">

    <title>@yield('title', 'Sign In - DiscussHub')</title>

    <!-- Prevent Theme Flash -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('discusshub_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = saved || (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {}
        })();
    </script>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <!-- Custom Design System -->
    <link href="{{ asset('css/app.css') }}?v=5.3" rel="stylesheet">

    <style>
        /* ── SOPAN-INSPIRED DISCUSSHUB AUTH LAYOUT ── */
        .sopan-auth-wrapper {
            min-height: 100vh;
            background: var(--bg-secondary, #f8fafc);
            color: var(--text-primary, #0f172a);
            font-family: var(--font-main, 'Inter', sans-serif);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle Decorative Background Elements (Matching Sopan) */
        .sopan-auth-wrapper::before {
            content: '';
            position: fixed;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            top: -120px;
            right: -120px;
            pointer-events: none;
            z-index: 0;
        }

        .sopan-auth-wrapper::after {
            content: '';
            position: fixed;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(255, 122, 0, 0.06) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -80px;
            left: -80px;
            pointer-events: none;
            z-index: 0;
        }

        [data-bs-theme="dark"] .sopan-auth-wrapper::before {
            background: radial-gradient(circle, rgba(59, 130, 246, 0.14) 0%, transparent 70%);
        }

        [data-bs-theme="dark"] .sopan-auth-wrapper::after {
            background: radial-gradient(circle, rgba(79, 70, 229, 0.14) 0%, transparent 70%);
        }

        /* Card Container */
        .sopan-auth-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: @yield('auth_max_width', '440px');
            background: var(--bg-card, #ffffff);
            border: 1px solid var(--border, #e2e8f0);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            animation: sopanSlideUp 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        [data-bs-theme="dark"] .sopan-auth-card {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
        }

        @keyframes sopanSlideUp {
            from { opacity: 0; transform: translateY(28px) scale(0.96); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Clean Adaptive Header Inside Card (Sopan Structure + DiscussHub Accent & Colors) */
        .sopan-auth-header {
            background: linear-gradient(180deg, rgba(37, 99, 235, 0.06) 0%, rgba(37, 99, 235, 0.01) 100%);
            border-bottom: 1px solid var(--border, #e2e8f0);
            padding: 34px 32px 24px;
            text-align: center;
            position: relative;
        }

        .sopan-auth-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--brand-primary, #2563eb) 0%, var(--brand-secondary, #4f46e5) 65%, var(--brand-accent-orange, #ff7a00) 100%);
        }

        [data-bs-theme="dark"] .sopan-auth-header {
            background: linear-gradient(180deg, rgba(59, 130, 246, 0.1) 0%, rgba(19, 29, 49, 0) 100%);
        }

        .sopan-logo-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            text-decoration: none;
        }

        .sopan-logo-link:last-child {
            margin-bottom: 0;
        }

        .sopan-auth-header h2 {
            color: var(--text-primary, #0f172a);
            font-size: 22px;
            font-weight: 700;
            margin: 0 0 4px;
            letter-spacing: -0.2px;
        }

        .sopan-auth-header p {
            color: var(--text-secondary, #475569);
            font-size: 13.5px;
            margin: 0;
        }

        .sopan-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding: 4px 12px;
            border-radius: 9999px;
            background: var(--warning-light, rgba(255, 122, 0, 0.12));
            border: 1px solid rgba(255, 122, 0, 0.28);
            color: var(--brand-accent-orange, #ff7a00);
            font-size: 12px;
            font-weight: 600;
        }

        /* Card Body */
        .sopan-auth-body {
            padding: 32px 32px 28px;
        }

        .sopan-form-group {
            margin-bottom: 18px;
        }

        .sopan-form-label {
            display: flex;
            align-items: center;
            margin-bottom: 7px;
            font-weight: 600;
            color: var(--text-primary, #1e293b);
            font-size: 13.5px;
        }

        .sopan-form-label i {
            color: var(--brand-primary, #2563eb);
            margin-right: 7px;
            font-size: 14px;
        }

        [data-bs-theme="dark"] .sopan-form-label i {
            color: #60a5fa;
        }

        .sopan-form-control {
            width: 100%;
            padding: 11px 15px;
            border: 2px solid var(--border, #e2e8f0);
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            font-family: var(--font-main, 'Inter', sans-serif);
            transition: all 0.2s ease;
            background: var(--bg-primary, #ffffff);
            color: var(--text-primary, #1e293b);
        }

        .sopan-form-control::placeholder {
            color: var(--text-muted, #94a3b8);
            font-weight: 400;
        }

        .sopan-form-control:focus {
            outline: none;
            border-color: var(--brand-primary, #2563eb);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .sopan-form-control.is-invalid {
            border-color: var(--danger, #dc2626);
        }

        .sopan-form-control.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.12);
        }

        .sopan-password-wrapper {
            position: relative;
        }

        .sopan-password-wrapper .sopan-form-control {
            padding-right: 42px;
        }

        .sopan-password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            color: var(--text-muted, #64748b);
            font-size: 16px;
            transition: color 0.2s ease;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sopan-password-toggle:hover {
            color: var(--brand-primary, #2563eb);
        }

        /* Remember Checkbox */
        .sopan-form-check {
            display: flex;
            align-items: center;
            margin-bottom: 22px;
            gap: 9px;
        }

        .sopan-form-check-input {
            width: 17px;
            height: 17px;
            cursor: pointer;
            accent-color: var(--brand-primary, #2563eb);
        }

        .sopan-form-check-label {
            font-size: 13.5px;
            color: var(--text-secondary, #64748b);
            cursor: pointer;
            font-weight: 500;
        }

        /* Primary Submit Button (Sopan Layout + DiscussHub Royal Blue / Indigo Gradient) */
        .sopan-btn-primary {
            width: 100%;
            padding: 13px 22px;
            background: linear-gradient(135deg, var(--brand-primary, #2563eb) 0%, var(--brand-secondary, #4f46e5) 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.28);
        }

        .sopan-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(37, 99, 235, 0.38);
            color: #ffffff;
        }

        .sopan-btn-primary:active {
            transform: translateY(0);
        }

        .sopan-auth-footer-links {
            text-align: center;
            margin-top: 20px;
            font-size: 13.5px;
            color: var(--text-secondary, #64748b);
        }

        .sopan-auth-footer-links a {
            color: var(--brand-primary, #2563eb);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .sopan-auth-footer-links a:hover {
            text-decoration: underline;
        }

        [data-bs-theme="dark"] .sopan-auth-footer-links a {
            color: #60a5fa;
        }

        .sopan-back-home {
            position: relative;
            z-index: 1;
            margin-top: 20px;
            font-size: 13.5px;
            color: var(--text-secondary, #64748b);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
        }

        .sopan-back-home:hover {
            color: var(--brand-primary, #2563eb);
        }

        @media (max-width: 575.98px) {
            .sopan-auth-card { border-radius: 16px; }
            .sopan-auth-header { padding: 26px 22px 22px; }
            .sopan-auth-header h2 { font-size: 20px; }
            .sopan-auth-body { padding: 26px 22px 24px; }
            .sopan-form-control { padding: 10px 13px; }
        }
    </style>

    @stack('styles')
</head>
<body class="sopan-auth-wrapper">
    @include('layouts.partials.preloader')

    <!-- Global Alerts -->
    <div style="width: 100%; max-width: @yield('auth_max_width', '440px'); position: relative; z-index: 1;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3">
                <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Sopan-Style Auth Card -->
    <div class="sopan-auth-card">
        <div class="sopan-auth-header @yield('auth_header_class')">
            <a href="{{ route('home') }}" class="sopan-logo-link">
                <img src="{{ asset('logo.png') }}" alt="DiscussHub" class="auth-brand-logo">
            </a>
            @yield('auth_header')
        </div>

        <div class="sopan-auth-body">
            @yield('content')
        </div>
    </div>

    <a href="{{ route('home') }}" class="sopan-back-home">
        <i class="bi bi-arrow-left"></i>
        <span>Back to DiscussHub Home</span>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}?v=1.2"></script>

    <script>
        // Unified Password Visibility Toggle for all Auth Forms
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var targetId = btn.getAttribute('data-toggle-password');
                    var input = document.getElementById(targetId);
                    var icon = btn.querySelector('i');
                    if (!input) return;

                    var isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    if (icon) {
                        icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
