@extends('layouts.admin')
@section('title', 'Admin Profile & Security - DiscussHub Admin')

@push('styles')
<style>
/* ── Canvas Backdrop & Decorations ── */
body.admin-body {
    position: relative;
}

.admin-profile-canvas {
    position: static;
    padding-bottom: 2rem;
}

/* Top-Right Decorative Curve & Dot Matrix (Below all content, scrolls with page) */
.profile-canvas-decoration {
    position: absolute;
    top: 0;
    right: 0;
    width: 440px;
    height: 220px;
    pointer-events: none;
    z-index: 0; /* Below all page content & cards */
    overflow: hidden;
}

.canvas-corner-wave {
    position: absolute;
    top: 0;
    right: 0;
    width: 100%;
    height: 100%;
    display: block;
}

.canvas-dot-grid {
    position: absolute;
    top: 105px;
    right: 28px;
    display: flex;
    flex-direction: column;
    gap: 7px;
    z-index: 2;
    opacity: 0.65;
}

.canvas-dot-grid .dot-row {
    display: flex;
    gap: 7px;
}

.canvas-dot-grid .dot {
    width: 3.5px;
    height: 3.5px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.75);
}

/* ── Page Header (Clean, consistent with DiscussHub admin standard) ── */
.profile-header-wrap {
    position: relative;
    z-index: 5;
    margin-bottom: 24px;
}

.profile-header-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--admin-text-primary, #0f172a);
    letter-spacing: -0.3px;
    margin-bottom: 4px;
}

.profile-header-subtitle {
    font-size: 13.5px;
    color: var(--admin-text-secondary, #64748b);
    margin: 0;
}

/* ── Left Column: Identity & Security Card ── */
.profile-identity-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    position: relative;
    z-index: 5;
}

.profile-card-hero {
    background: linear-gradient(135deg, #0052cc 0%, #1e40af 55%, #1d4ed8 100%);
    position: relative;
    padding: 32px 20px 52px 20px;
    text-align: center;
    overflow: hidden;
}

/* Abstract wave ribbons inside hero */
.profile-hero-abstract-lines {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    opacity: 0.22;
}

.profile-avatar-wrapper {
    position: relative;
    display: inline-block;
    margin: 0 auto 12px auto;
    z-index: 2;
}

.profile-avatar-circle {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    border: 3.5px solid #ffffff;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 38px;
    font-weight: 700;
}

.profile-status-indicator {
    position: absolute;
    bottom: 3px;
    right: 3px;
    width: 18px;
    height: 18px;
    background-color: #22c55e;
    border: 3px solid #ffffff;
    border-radius: 50%;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.profile-user-name {
    color: #ffffff;
    font-size: 21px;
    font-weight: 700;
    margin-bottom: 2px;
    position: relative;
    z-index: 2;
}

.profile-user-email {
    color: rgba(255, 255, 255, 0.85);
    font-size: 13.5px;
    margin-bottom: 14px;
    position: relative;
    z-index: 2;
}

.profile-role-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #2563eb;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 9999px;
    padding: 5px 16px;
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.2px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    position: relative;
    z-index: 2;
}

/* Seamless Wave Divider spanning 100% Edge-to-Edge */
.profile-hero-wave {
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 48px;
    display: block;
    pointer-events: none;
    z-index: 1;
}

/* Metadata List */
.profile-meta-list {
    padding: 24px 24px 20px 24px;
    display: flex;
    flex-direction: column;
    gap: 18px;
    background: #ffffff;
}

.profile-meta-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.profile-meta-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.profile-meta-icon {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: #eff6ff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.profile-meta-label {
    font-size: 14px;
    font-weight: 600;
    color: #1e293b;
}

.profile-meta-value {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    max-width: 170px;
    text-align: right;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Bottom Security Status Box */
.profile-card-footer-sec {
    position: relative;
    padding: 24px 20px 22px 20px;
    text-align: center;
    background: #ffffff;
    border-top: 1px solid #f8fafc;
    overflow: hidden;
}

.profile-footer-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 65px;
    opacity: 0.55;
    pointer-events: none;
}

.profile-sec-badge-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #eff6ff;
    border: 1.5px solid #dbeafe;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #2563eb;
    font-size: 22px;
    margin-bottom: 8px;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.08);
    position: relative;
    z-index: 2;
}

.profile-sec-title {
    font-size: 13.5px;
    font-weight: 750;
    color: #0f172a;
    position: relative;
    z-index: 2;
    margin-bottom: 2px;
}

.profile-sec-desc {
    font-size: 11.5px;
    color: #64748b;
    position: relative;
    z-index: 2;
    margin: 0;
}

/* ── Right Column: Cards ── */
.profile-section-card {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    padding: 22px 26px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    margin-bottom: 22px;
    position: relative;
    z-index: 5;
}

.profile-section-card:last-child {
    margin-bottom: 0;
}

.profile-section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
}

.profile-section-title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.profile-section-icon {
    color: #2563eb;
    font-size: 22px;
    line-height: 1;
}

.profile-section-title {
    font-size: 15px;
    font-weight: 750;
    color: #0f172a;
    margin-bottom: 2px;
}

.profile-section-subtitle {
    font-size: 12px;
    color: #64748b;
    margin: 0;
}

/* Pill Badges */
.badge-pill-readonly {
    background: #dbeafe;
    color: #1e40af;
    border: none;
    font-size: 11px;
    font-weight: 600;
    padding: 4px 13px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.badge-pill-secure {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    font-size: 11px;
    font-weight: 600;
    padding: 4px 13px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* Input Fields */
.profile-input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.profile-input-icon {
    position: absolute;
    left: 14px;
    color: #64748b;
    font-size: 16px;
    pointer-events: none;
    z-index: 3;
}

.profile-form-control {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 9.5px 14px 9.5px 38px;
    font-size: 13.5px;
    color: #0f172a;
    font-weight: 500;
    width: 100%;
    transition: all 0.2s ease;
}

.profile-form-control:focus {
    background: #ffffff;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    outline: none;
}

.profile-form-control.has-toggle {
    padding-right: 42px;
}

.profile-password-toggle {
    position: absolute;
    right: 14px;
    background: none;
    border: none;
    color: #64748b;
    padding: 0;
    font-size: 16px;
    cursor: pointer;
    z-index: 3;
    transition: color 0.15s ease;
}

.profile-password-toggle:hover {
    color: #1e293b;
}

.profile-field-hint {
    font-size: 11px;
    color: #2563eb;
    margin-top: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Update Password Submit Button */
.btn-update-password {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    font-weight: 600;
    font-size: 13px;
    padding: 9.5px 22px;
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.btn-update-password:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
    color: #ffffff;
    transform: translateY(-1px);
}

.btn-update-password:active {
    transform: translateY(0);
}

/* View Complete Log Button */
.btn-view-complete-log {
    border: 1px solid #2563eb;
    color: #2563eb;
    background: #ffffff;
    font-size: 11.5px;
    font-weight: 600;
    padding: 4.5px 14px;
    border-radius: 9999px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s ease;
}

.btn-view-complete-log:hover {
    background: #eff6ff;
    color: #1d4ed8;
    border-color: #1d4ed8;
}

/* Audit Table */
.audit-table {
    margin-bottom: 0;
}

.audit-table thead th {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #e2e8f0;
    padding: 10px 14px;
    background: transparent;
}

.audit-table tbody td {
    padding: 11px 14px;
    font-size: 12.5px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
}

.audit-table tbody tr:last-child td {
    border-bottom: none;
}

/* Badges in Table */
.audit-badge-login {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.audit-badge-purple {
    background: #ede9fe;
    color: #6d28d9;
    border: 1px solid #ddd6fe;
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.audit-badge-blue {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #bfdbfe;
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.audit-badge-orange {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* Dark Theme Adaptations */
[data-bs-theme="dark"] .profile-header-title {
    color: #f8fafc;
}

[data-bs-theme="dark"] .profile-header-subtitle {
    color: #94a3b8;
}

[data-bs-theme="dark"] .profile-identity-card,
[data-bs-theme="dark"] .profile-section-card {
    background: #131d31;
    border-color: #22314e;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

[data-bs-theme="dark"] .profile-meta-list,
[data-bs-theme="dark"] .profile-card-footer-sec {
    background: #131d31;
}

[data-bs-theme="dark"] .profile-hero-wave path {
    fill: #131d31;
}

[data-bs-theme="dark"] .profile-section-title,
[data-bs-theme="dark"] .profile-meta-value,
[data-bs-theme="dark"] .profile-meta-label,
[data-bs-theme="dark"] .profile-sec-title {
    color: #f8fafc;
}

[data-bs-theme="dark"] .profile-section-subtitle,
[data-bs-theme="dark"] .profile-sec-desc {
    color: #94a3b8;
}

[data-bs-theme="dark"] .profile-meta-icon,
[data-bs-theme="dark"] .profile-sec-badge-icon {
    background: #1e293b;
    border-color: #334155;
    color: #60a5fa;
}

[data-bs-theme="dark"] .badge-pill-secure {
    background: rgba(37, 99, 235, 0.18);
    color: #60a5fa;
    border-color: rgba(59, 130, 246, 0.35);
}

[data-bs-theme="dark"] .profile-form-control {
    background: #0f172a;
    border-color: #22314e;
    color: #f8fafc;
}

[data-bs-theme="dark"] .profile-form-control:focus {
    background: #0f172a;
    border-color: #3b82f6;
}

[data-bs-theme="dark"] .btn-view-complete-log {
    background: transparent;
    color: #60a5fa;
    border-color: #3b82f6;
}

[data-bs-theme="dark"] .btn-view-complete-log:hover {
    background: rgba(59, 130, 246, 0.15);
}

[data-bs-theme="dark"] .audit-table thead th {
    border-color: #22314e;
    color: #94a3b8;
}

[data-bs-theme="dark"] .audit-table tbody td {
    border-color: #1e293b;
    color: #cbd5e1;
}
</style>
@endpush

@section('content')
<div class="admin-profile-canvas">
    <!-- Top-Right Canvas Graphic (Wave + Dot Matrix matching Image 1) -->
    <div class="profile-canvas-decoration" aria-hidden="true">
        <svg class="canvas-corner-wave" viewBox="0 0 440 220" fill="none" preserveAspectRatio="none">
            <path d="M0,0 C120,30 280,180 440,200 L440,0 Z" fill="url(#canvasWaveGradient)" />
            <defs>
                <linearGradient id="canvasWaveGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.35" />
                    <stop offset="50%" stop-color="#1d4ed8" stop-opacity="0.88" />
                    <stop offset="100%" stop-color="#1e40af" stop-opacity="1" />
                </linearGradient>
            </defs>
        </svg>
        <div class="canvas-dot-grid">
            @for($r = 0; $r < 4; $r++)
                <div class="dot-row">
                    @for($c = 0; $c < 5; $c++)
                        <span class="dot"></span>
                    @endfor
                </div>
            @endfor
        </div>
    </div>

    <!-- Page Header (Clean, consistent with other admin views) -->
    <div class="profile-header-wrap mb-4">
        <h1 class="profile-header-title">Admin Profile &amp; Security</h1>
        <p class="profile-header-subtitle">Manage your account details, password, and security settings.</p>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border d-flex align-items-center gap-2 mb-4 rounded-3 shadow-sm" role="alert" style="background-color: #f0fdf4; border-color: #bbf7d0; color: #166534;">
            <i class="bi bi-check-circle-fill fs-5 text-success"></i>
            <div class="fw-medium small">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show border mb-4 rounded-3 shadow-sm" role="alert" style="background-color: #fef2f2; border-color: #fecaca; color: #991b1b;">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                <strong class="small">Please review the errors below:</strong>
            </div>
            <ul class="mb-0 ps-4 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main Content Layout (Left Column: Profile Card | Right Column: 3 Cards) -->
    <div class="row g-4 align-items-start">
        <!-- Left Column: Unified Profile Identity & Security Card -->
        <div class="col-xl-4 col-lg-5">
            <div class="profile-identity-card">
                <!-- Top Half: Ocean Blue Gradient & Waves -->
                <div class="profile-card-hero">
                    <!-- Fluid abstract wave ribbons in background -->
                    <svg class="profile-hero-abstract-lines" viewBox="0 0 400 300" fill="none" preserveAspectRatio="none">
                        <path d="M-50,70 C90,20 210,170 450,80" stroke="rgba(255,255,255,0.4)" stroke-width="45" fill="none" />
                        <path d="M-50,140 C110,70 230,230 450,150" stroke="rgba(255,255,255,0.22)" stroke-width="35" fill="none" />
                    </svg>

                    <!-- Large Avatar Circle with Status Dot -->
                    <div class="profile-avatar-wrapper">
                        <div class="profile-avatar-circle">
                            {{ strtoupper(substr($admin->username, 0, 1)) }}
                        </div>
                        <span class="profile-status-indicator" title="Active Administrator Session"></span>
                    </div>

                    <!-- Admin Username & Email -->
                    <h4 class="profile-user-name">{{ $admin->username }}</h4>
                    <p class="profile-user-email">{{ $admin->email }}</p>

                    <!-- Platform Admin Capsule Badge (Matching Image 1) -->
                    <div class="profile-role-pill">
                        <i class="bi bi-shield-fill-check"></i>
                        <span>Platform Admin</span>
                    </div>

                    <!-- Seamless Edge-to-Edge Wave Divider -->
                    <svg class="profile-hero-wave" viewBox="0 0 500 60" preserveAspectRatio="none">
                        <path d="M0,20 C160,5 340,55 500,38 L500,60 L0,60 Z" fill="#ffffff"></path>
                    </svg>
                </div>

                <!-- Middle Section: Metadata Rows -->
                <div class="profile-meta-list">
                    <!-- Username -->
                    <div class="profile-meta-item">
                        <div class="profile-meta-left">
                            <div class="profile-meta-icon">
                                <i class="bi bi-person"></i>
                            </div>
                            <span class="profile-meta-label">Username</span>
                        </div>
                        <span class="profile-meta-value">{{ $admin->username ?? 'admin' }}</span>
                    </div>

                    <!-- Email Address -->
                    <div class="profile-meta-item">
                        <div class="profile-meta-left">
                            <div class="profile-meta-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <span class="profile-meta-label">Email Address</span>
                        </div>
                        <span class="profile-meta-value" title="{{ $admin->email }}">{{ $admin->email }}</span>
                    </div>

                    <!-- Last Modified -->
                    <div class="profile-meta-item">
                        <div class="profile-meta-left">
                            <div class="profile-meta-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <span class="profile-meta-label">Last Modified</span>
                        </div>
                        <span class="profile-meta-value">{{ $admin->updated_at ? $admin->updated_at->diffForHumans() : '2 months ago' }}</span>
                    </div>
                </div>

                <!-- Bottom Section: Account Security Status -->
                <div class="profile-card-footer-sec">
                    <!-- Soft Subtle Wave Background -->
                    <svg class="profile-footer-wave" viewBox="0 0 400 80" preserveAspectRatio="none">
                        <path d="M0,32 C120,12 260,58 400,28 L400,80 L0,80 Z" fill="#eff6ff"></path>
                    </svg>

                    <div class="profile-sec-badge-icon">
                        <i class="bi bi-shield-plus"></i>
                    </div>
                    <div class="profile-sec-title">Your account is secure</div>
                    <div class="profile-sec-desc">Keep your credentials safe and up to date.</div>
                </div>
            </div>
        </div>

        <!-- Right Column: Password & Audit Footprint -->
        <div class="col-xl-8 col-lg-7">
            <!-- Card 1: Update Authentication Password -->
            <div class="profile-section-card">
                <div class="profile-section-header">
                    <div class="profile-section-title-wrap">
                        <i class="bi bi-shield-check profile-section-icon"></i>
                        <div>
                            <h5 class="profile-section-title">Update Authentication Password</h5>
                            <p class="profile-section-subtitle">Set a strong password to keep your account secure.</p>
                        </div>
                    </div>
                    <span class="badge-pill-secure">
                        <i class="bi bi-shield-fill-check" style="font-size: 11px;"></i> Keep Your Account Secure
                    </span>
                </div>

                <form action="{{ route('admin.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold mb-1" style="color: #0f172a; font-size: 12.5px;">
                            Current Password <span class="text-danger">*</span>
                        </label>
                        <div class="profile-input-group">
                            <i class="bi bi-lock profile-input-icon"></i>
                            <input type="password"
                                   name="current_password"
                                   id="current_password"
                                   class="profile-form-control has-toggle @error('current_password') is-invalid @enderror"
                                   placeholder="Enter current password"
                                   required>
                            <button type="button" class="profile-password-toggle" onclick="togglePasswordVisibility('current_password', this)" tabindex="-1" title="Toggle visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- New Password & Confirm Password -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label small fw-semibold mb-1" style="color: #0f172a; font-size: 12.5px;">
                                New Password <span class="text-danger">*</span>
                            </label>
                            <div class="profile-input-group">
                                <i class="bi bi-key profile-input-icon"></i>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="profile-form-control has-toggle @error('password') is-invalid @enderror"
                                       placeholder="Enter new password"
                                       minlength="8"
                                       required>
                                <button type="button" class="profile-password-toggle" onclick="togglePasswordVisibility('password', this)" tabindex="-1" title="Toggle visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label small fw-semibold mb-1" style="color: #0f172a; font-size: 12.5px;">
                                Confirm New Password <span class="text-danger">*</span>
                            </label>
                            <div class="profile-input-group">
                                <i class="bi bi-shield-check profile-input-icon"></i>
                                <input type="password"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       class="profile-form-control has-toggle"
                                       placeholder="Confirm new password"
                                       minlength="8"
                                       required>
                                <button type="button" class="profile-password-toggle" onclick="togglePasswordVisibility('password_confirmation', this)" tabindex="-1" title="Toggle visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Update Password Button -->
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-update-password">
                            <i class="bi bi-arrow-repeat" style="font-size: 16px;"></i>
                            <span>Update Password</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Card 3: Recent Audit Footprint -->
            <div class="profile-section-card">
                <div class="profile-section-header">
                    <div class="profile-section-title-wrap">
                        <i class="bi bi-file-earmark-text-fill profile-section-icon"></i>
                        <div>
                            <h5 class="profile-section-title">Recent Audit Footprint</h5>
                            <p class="profile-section-subtitle">Track recent access and changes to your account.</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.audit-logs.index') }}" class="btn-view-complete-log">
                        <span>View Complete Log</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                @if($recentLogs->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table audit-table align-middle w-100">
                            <thead>
                                <tr>
                                    <th style="width: 22%;">ACTION</th>
                                    <th style="width: 44%;">DETAILS</th>
                                    <th style="width: 18%;">IP ADDRESS</th>
                                    <th style="width: 16%; text-align: right;">TIMESTAMP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentLogs as $log)
                                    @php
                                        $actionKey = strtolower($log->action);
                                        $badgeClass = 'audit-badge-blue';
                                        $iconClass = 'bi-activity';

                                        if (str_contains($actionKey, 'login')) {
                                            $badgeClass = 'audit-badge-login';
                                            $iconClass = 'bi-arrow-repeat';
                                        } elseif (str_contains($actionKey, 'unpin') || str_contains($actionKey, 'pin') || str_contains($actionKey, 'delete')) {
                                            $badgeClass = 'audit-badge-purple';
                                            $iconClass = 'bi-arrow-left-right';
                                        } elseif (str_contains($actionKey, 'password')) {
                                            $badgeClass = 'audit-badge-orange';
                                            $iconClass = 'bi-key';
                                        } elseif (str_contains($actionKey, 'profile') || str_contains($actionKey, 'update')) {
                                            $badgeClass = 'audit-badge-blue';
                                            $iconClass = 'bi-person-check';
                                        }
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="{{ $badgeClass }}">
                                                <i class="bi {{ $iconClass }}"></i>
                                                {{ strtoupper(str_replace('_', ' ', $log->action)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-truncate d-inline-block" style="max-width: 380px; font-weight: 500;" title="{{ $log->details }}">
                                                {{ $log->details }}
                                            </span>
                                        </td>
                                        <td>
                                            <span>{{ $log->ip_address ?: 'Local/Internal' }}</span>
                                        </td>
                                        <td style="text-align: right;">
                                            <span>{{ $log->created_at->diffForHumans() }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-clock-history fs-3 d-block mb-2 text-muted"></i>
                        No audit records registered for your administrative session yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility(fieldId, button) {
        const input = document.getElementById(fieldId);
        const icon = button.querySelector('i');
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endpush
