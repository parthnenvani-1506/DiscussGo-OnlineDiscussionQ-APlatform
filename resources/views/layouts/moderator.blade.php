<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ rtrim(config('app.url'), '/') }}">

    <title>@yield('title', 'Moderator Panel - DiscussHub')</title>

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @include('layouts.partials.pwa-head')

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom Design System -->
    <link href="{{ asset('css/app.css') }}?v=7.2" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}?v=4.9" rel="stylesheet">

    <!-- Theme & Sidebar State Script (Prevent FOUC) -->
    <script>
        (function() {
            try {
                const theme = localStorage.getItem('discusshub_theme') || 'light';
                document.documentElement.setAttribute('data-bs-theme', theme);
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
            if (localStorage.getItem('moderatorSidebarCollapsed') === '1') {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        })();
    </script>

    @stack('styles')
</head>
<body class="admin-body">
    @include('layouts.partials.preloader')

    @php
        try {
            $pendingAiFlagsCount = \App\Models\Question::where('is_flagged', true)->count() + \App\Models\Answer::where('is_flagged', true)->count();
            $pendingReportsCount = \App\Models\Report::where('status', 'pending')->count();
        } catch (\Throwable $e) {
            $pendingAiFlagsCount = 0;
            $pendingReportsCount = 0;
        }
    @endphp

    <!-- Mobile Sidebar Backdrop Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Floating Moderator Sidebar -->
    <aside class="app-sidebar" id="appSidebar">
        <!-- Sidebar Brand -->
        <div class="sidebar-brand">
            <a href="{{ route('moderator.dashboard') }}" class="d-inline-flex align-items-center justify-content-center text-decoration-none mx-auto">
                <img src="{{ asset('logo.png') }}" alt="DiscussHub" class="sidebar-logo">
            </a>
            <div class="sidebar-logo-small" id="sidebarLogoSmall">
                <img src="{{ asset('favicon.png') }}" alt="DiscussHub">
            </div>
        </div>

        <!-- Sidebar Navigation -->
        <ul class="sidebar-nav">
            <!-- Overview -->
            <li class="sidebar-heading">Overview</li>
            <li class="nav-item">
                <a href="{{ route('moderator.dashboard') }}" class="admin-nav-link {{ request()->routeIs('moderator.dashboard') ? 'active' : '' }}" data-tooltip="Dashboard">
                    <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- Moderation Queues -->
            <li class="sidebar-heading">Moderation Queues</li>
            <li class="nav-item">
                <a href="{{ route('moderator.ai-queue') }}" class="admin-nav-link {{ request()->routeIs('moderator.ai-queue') ? 'active' : '' }}" data-tooltip="AI Flagged Content">
                    <span class="nav-icon"><i class="bi bi-robot"></i></span>
                    <span class="nav-text">AI Queue</span>
                    @if($pendingAiFlagsCount > 0)
                        <span class="nav-badge" style="background: #ef4444; color: #fff;">{{ $pendingAiFlagsCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('moderator.report-queue') }}" class="admin-nav-link {{ request()->routeIs('moderator.report-queue') ? 'active' : '' }}" data-tooltip="User Reports Queue">
                    <span class="nav-icon"><i class="bi bi-flag"></i></span>
                    <span class="nav-text">Reports Queue</span>
                    @if($pendingReportsCount > 0)
                        <span class="nav-badge" style="background: #f59e0b; color: #fff;">{{ $pendingReportsCount }}</span>
                    @endif
                </a>
            </li>

            <!-- My Activity -->
            <li class="sidebar-heading">My Activity</li>
            <li class="nav-item">
                <a href="{{ route('moderator.history') }}" class="admin-nav-link {{ request()->routeIs('moderator.history') ? 'active' : '' }}" data-tooltip="Action History">
                    <span class="nav-icon"><i class="bi bi-clock-history"></i></span>
                    <span class="nav-text">Action History</span>
                </a>
            </li>

            <!-- Account & Profile -->
            <li class="sidebar-heading">Account & Profile</li>
            <li class="nav-item">
                <a href="{{ route('moderator.profile.index') }}" class="admin-nav-link {{ request()->routeIs('moderator.profile.*') ? 'active' : '' }}" data-tooltip="Moderator Profile">
                    <span class="nav-icon"><i class="bi bi-person-badge"></i></span>
                    <span class="nav-text">My Profile</span>
                </a>
            </li>
        </ul>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <div class="footer-full">
                <span>DiscussHub</span> <strong style="color: #f59e0b;">Moderator</strong>
            </div>
            <div class="footer-short">
                DH
            </div>
            <button type="button" class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="Toggle Sidebar">
                <i class="bi bi-chevron-left" id="collapseIcon"></i>
                <span class="collapse-btn-text">Collapse</span>
            </button>
        </div>
    </aside>

    <!-- Floating Top Navbar -->
    <nav class="app-navbar" id="appNavbar">
        <div class="navbar-brand-wrap d-flex align-items-center min-w-0" style="min-width: 0; flex: 1 1 0%; overflow: hidden;">
            <button class="hamburger-btn" id="hamburgerBtn" type="button" aria-label="Open Sidebar" style="flex-shrink: 0;">
                <i class="bi bi-list"></i>
            </button>
            @php
                $rawTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES, 'UTF-8');
                $displayTitle = explode(' - ', $rawTitle)[0] ?? 'Moderator Panel';
                if (empty($displayTitle)) $displayTitle = 'Moderator Dashboard';
            @endphp
            <h1 class="navbar-page-title mb-0 text-truncate" title="{{ $displayTitle }}" style="display: block; flex: 1 1 0%; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                {{ $displayTitle }}
            </h1>
        </div>

        <div class="navbar-actions" style="flex-shrink: 0;">
            <!-- Theme Toggle -->
            <button class="dg-nav-icon-btn" id="theme-toggle-btn" title="Toggle Light/Dark Theme" type="button" style="flex-shrink: 0;">
                <i id="theme-toggle-icon" class="bi bi-moon-stars-fill fs-5"></i>
            </button>

            <!-- Moderator User Pill Dropdown -->
            <div class="dropdown" style="flex-shrink: 0;">
                <button class="dg-admin-user-pill border-0 btn" data-bs-toggle="dropdown" type="button" aria-expanded="false" id="modUserDropdownBtn" style="flex-shrink: 0; min-width: 0;">
                    <div class="dg-admin-avatar" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        {{ strtoupper(substr(auth()->user()->user_name, 0, 1)) }}
                    </div>
                    <div class="dg-admin-info" style="min-width: 0; overflow: hidden;">
                        <div class="name text-truncate" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 110px;" title="{{ auth()->user()->user_name }}">{{ auth()->user()->user_name }}</div>
                        <div class="role text-truncate" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 110px; color: #f59e0b;">Staff Moderator</div>
                    </div>
                    <i class="bi bi-chevron-down dropdown-chevron ms-1"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dg-custom-dropdown-menu shadow-lg mt-2" aria-labelledby="modUserDropdownBtn" style="min-width: 210px; max-width: 280px;">
                    <li class="px-3 py-2 border-bottom mb-1" style="min-width: 0; overflow: hidden;">
                        <div class="fw-bold small text-truncate" style="color: var(--admin-text-primary); max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ auth()->user()->user_name }}">{{ auth()->user()->user_name }}</div>
                        <div class="text-truncate" style="font-size: 11px; max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #f59e0b;">Staff Moderator</div>
                    </li>
                    <li>
                        <a class="dropdown-item text-truncate {{ request()->routeIs('moderator.profile.*') ? 'active' : '' }}" href="{{ route('moderator.profile.index') }}">
                            <span class="d-flex align-items-center text-truncate min-w-0"><i class="bi bi-person-gear me-2 text-warning flex-shrink-0"></i> <span class="text-truncate">Moderator Profile</span></span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item text-truncate {{ request()->routeIs('moderator.dashboard') ? 'active' : '' }}" href="{{ route('moderator.dashboard') }}">
                            <span class="d-flex align-items-center text-truncate min-w-0"><i class="bi bi-speedometer2 me-2 text-primary flex-shrink-0"></i> <span class="text-truncate">Dashboard</span></span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item text-truncate" href="{{ route('home') }}" target="_blank">
                            <span class="d-flex align-items-center text-truncate min-w-0"><i class="bi bi-box-arrow-up-right me-2 text-secondary flex-shrink-0"></i> <span class="text-truncate">Live Site</span></span>
                        </a>
                    </li>

                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger border-0 w-100 text-start text-truncate">
                                <span class="d-flex align-items-center text-truncate min-w-0"><i class="bi bi-box-arrow-right me-2 flex-shrink-0"></i> <span class="text-truncate">Sign Out</span></span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Grid -->
    <div class="app-main" id="appMain">
        <div class="app-content">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}?v=2.1"></script>
    @include('layouts.partials.toasts')
    @include('layouts.partials.pwa')

    <!-- Moderator Interactive Behaviors (Sidebar Collapse, Mobile Drawer, Theme Sync) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const appSidebar = document.getElementById('appSidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const hamburgerBtn = document.getElementById('hamburgerBtn');
            const collapseBtn = document.getElementById('sidebarCollapseBtn');

            // Restore collapsed state
            if (localStorage.getItem('moderatorSidebarCollapsed') === '1' && appSidebar) {
                appSidebar.classList.add('collapsed');
                document.documentElement.classList.add('sidebar-collapsed');
            }

            // Desktop Collapse Toggle
            if (collapseBtn && appSidebar) {
                collapseBtn.addEventListener('click', function() {
                    const isCollapsed = appSidebar.classList.toggle('collapsed');
                    document.documentElement.classList.toggle('sidebar-collapsed', isCollapsed);
                    localStorage.setItem('moderatorSidebarCollapsed', isCollapsed ? '1' : '0');
                });
            }

            // Mobile Close Sidebar
            function closeMobileSidebar() {
                if (appSidebar) appSidebar.classList.remove('open');
                if (sidebarOverlay) sidebarOverlay.classList.remove('show');
                document.body.style.overflow = '';
            }

            // Mobile Open / Toggle Sidebar
            if (hamburgerBtn && appSidebar && sidebarOverlay) {
                hamburgerBtn.addEventListener('click', function() {
                    const isOpen = appSidebar.classList.contains('open');
                    if (isOpen) {
                        closeMobileSidebar();
                    } else {
                        appSidebar.classList.add('open');
                        sidebarOverlay.classList.add('show');
                        document.body.style.overflow = 'hidden';
                    }
                });
            }

            if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeMobileSidebar);
        });
    </script>

    @stack('scripts')
</body>
</html>
