@extends('layouts.admin')

@section('title', 'User Details: ' . $user->user_name . ' - DiscussHub Admin')

@push('styles')
<style>
.inspect-hero {
    background: linear-gradient(135deg, #0052cc 0%, #1e40af 55%, #1d4ed8 100%);
    position: relative;
    padding: 30px 20px 50px 20px;
    text-align: center;
    overflow: hidden;
}

.inspect-hero-lines {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    opacity: 0.22;
}

.inspect-avatar-wrap {
    position: relative;
    display: inline-block;
    margin-bottom: 12px;
    z-index: 2;
}

.inspect-avatar {
    width: 86px;
    height: 86px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    border: 3.5px solid #ffffff;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 36px;
    font-weight: 700;
    object-fit: cover;
}

.inspect-status-dot {
    position: absolute;
    bottom: 3px;
    right: 3px;
    width: 18px;
    height: 18px;
    border: 3px solid #ffffff;
    border-radius: 50%;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
}

.inspect-hero-wave {
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 44px;
    display: block;
    pointer-events: none;
    z-index: 1;
}

.inspect-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid var(--admin-border);
}

.inspect-meta-row:last-child {
    border-bottom: none;
}

.inspect-meta-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: var(--admin-primary-light);
    color: var(--admin-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
}

/* Theme-Matched Account Action Button (Matching Admin Profile Button Architecture) */
.btn-inspect-action {
    width: 100%;
    padding: 10px 18px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    color: #ffffff;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-inspect-action.suspend {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    box-shadow: 0 4px 14px rgba(217, 119, 6, 0.28);
}

.btn-inspect-action.suspend:hover {
    background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    box-shadow: 0 6px 18px rgba(217, 119, 6, 0.4);
    transform: translateY(-1px);
    color: #ffffff;
}

.btn-inspect-action.unsuspend {
    background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    box-shadow: 0 4px 14px rgba(22, 163, 74, 0.28);
}

.btn-inspect-action.unsuspend:hover {
    background: linear-gradient(135deg, #15803d 0%, #166534 100%);
    box-shadow: 0 6px 18px rgba(22, 163, 74, 0.4);
    transform: translateY(-1px);
    color: #ffffff;
}

.btn-inspect-action:active {
    transform: translateY(0);
}

/* Hero Glass Pills (Level, Rep, Active/Suspended) */
.inspect-hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 9999px;
    font-size: 11.5px;
    font-weight: 600;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(6px);
    line-height: 1.2;
}

.inspect-hero-pill.status-active {
    background: rgba(34, 197, 94, 0.22);
    border-color: rgba(134, 239, 172, 0.5);
}

.inspect-hero-pill.status-suspended {
    background: rgba(239, 68, 68, 0.28);
    border-color: rgba(252, 165, 165, 0.55);
}

.inspect-pill-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    flex-shrink: 0;
}

.inspect-hero-pill.status-active .inspect-pill-dot {
    background-color: #4ade80;
    box-shadow: 0 0 8px rgba(74, 222, 128, 0.9);
}

.inspect-hero-pill.status-suspended .inspect-pill-dot {
    background-color: #f87171;
    box-shadow: 0 0 8px rgba(248, 113, 113, 0.9);
}

/* Back to Users Button */
.btn-inspect-back {
    height: 38px;
    padding: 0 16px;
    border-radius: 12px;
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-border);
    color: var(--admin-text-primary);
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    box-shadow: var(--admin-shadow);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-inspect-back i {
    transition: transform 0.2s ease;
}

.btn-inspect-back:hover {
    border-color: var(--admin-primary);
    color: var(--admin-primary);
    background: var(--admin-primary-light);
    transform: translateY(-1px);
}

.btn-inspect-back:hover i {
    transform: translateX(-2px);
}
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
            User Inspection: {{ $user->user_name }}
        </h2>
        <p class="small text-muted mb-0 mt-1">
            {{ $user->email }} · Joined {{ $user->created_at->format('M d, Y') }}
        </p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn-inspect-back">
        <i class="bi bi-arrow-left"></i>
        <span>Back to Users</span>
    </a>
</div>

<div class="row g-4 align-items-start">
    <!-- Left Column: Sticky User Identity Card -->
    <div class="col-xl-4 col-lg-5 admin-profile-sticky-col">
        <div class="dg-card overflow-hidden">
            <!-- Hero -->
            <div class="inspect-hero">
                <svg class="inspect-hero-lines" viewBox="0 0 400 300" fill="none" preserveAspectRatio="none">
                    <path d="M-50,70 C90,20 210,170 450,80" stroke="rgba(255,255,255,0.4)" stroke-width="45" fill="none" />
                    <path d="M-50,140 C110,70 230,230 450,150" stroke="rgba(255,255,255,0.22)" stroke-width="35" fill="none" />
                </svg>

                <div class="inspect-avatar-wrap">
                    @if($user->profile_image && $user->profile_image !== 'default_profile.png')
                        <img src="{{ asset('profiles/' . $user->profile_image) }}" class="inspect-avatar" alt="{{ $user->user_name }}">
                    @else
                        <div class="inspect-avatar">
                            {{ strtoupper(substr($user->user_name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="inspect-status-dot" style="background-color: {{ $user->is_suspended ? '#ef4444' : '#22c55e' }};" title="{{ $user->is_suspended ? 'Suspended' : 'Active' }}"></span>
                </div>

                <h4 class="fw-bold text-white mb-1 position-relative" style="z-index: 2;">{{ $user->user_name }}</h4>
                <p class="small mb-3 position-relative" style="color: rgba(255, 255, 255, 0.85); z-index: 2;">{{ $user->email }}</p>

                <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap position-relative" style="z-index: 2;">
                    <span class="inspect-hero-pill">
                        <i class="bi bi-award"></i>{{ ucfirst($user->level ?? 'Newcomer') }}
                    </span>
                    <span class="inspect-hero-pill">
                        <i class="bi bi-stars"></i>{{ number_format($user->reputation) }} Rep
                    </span>
                    <span class="inspect-hero-pill {{ $user->is_suspended ? 'status-suspended' : 'status-active' }}">
                        <span class="inspect-pill-dot"></span>
                        <span>{{ $user->is_suspended ? 'Suspended' : 'Active' }}</span>
                    </span>
                </div>

                <svg class="inspect-hero-wave" viewBox="0 0 500 60" preserveAspectRatio="none">
                    <path d="M0,20 C160,5 340,55 500,38 L500,60 L0,60 Z" style="fill: var(--admin-card-bg);"></path>
                </svg>
            </div>

            <!-- Metadata Details -->
            <div class="p-4 pt-3">
                <div class="inspect-meta-list">
                    <div class="inspect-meta-row">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="inspect-meta-icon"><i class="bi bi-envelope"></i></div>
                            <span class="small fw-semibold" style="color: var(--admin-text-secondary);">Email</span>
                        </div>
                        <span class="small fw-bold text-truncate" style="max-width: 175px; color: var(--admin-text-primary);" title="{{ $user->email }}">{{ $user->email }}</span>
                    </div>

                    <div class="inspect-meta-row">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="inspect-meta-icon"><i class="bi bi-geo-alt"></i></div>
                            <span class="small fw-semibold" style="color: var(--admin-text-secondary);">City</span>
                        </div>
                        <span class="small fw-bold" style="color: var(--admin-text-primary);">{{ $user->city ?? 'Not specified' }}</span>
                    </div>

                    <div class="inspect-meta-row">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="inspect-meta-icon"><i class="bi bi-shield"></i></div>
                            <span class="small fw-semibold" style="color: var(--admin-text-secondary);">Role</span>
                        </div>
                        <span class="small fw-bold" style="color: var(--admin-text-primary);">{{ ucfirst($user->role ?? 'User') }}</span>
                    </div>

                    <div class="inspect-meta-row">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="inspect-meta-icon"><i class="bi bi-calendar-check"></i></div>
                            <span class="small fw-semibold" style="color: var(--admin-text-secondary);">Joined</span>
                        </div>
                        <span class="small fw-bold" style="color: var(--admin-text-primary);">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>

                @if($user->is_suspended && $user->suspended_reason)
                    <div class="mt-3 p-3 rounded-3 small" style="background: rgba(220, 38, 38, 0.08); border: 1px solid rgba(220, 38, 38, 0.25); color: var(--admin-danger);">
                        <strong class="d-block mb-1"><i class="bi bi-exclamation-octagon me-1"></i>Suspension Reason</strong>
                        {{ $user->suspended_reason }}
                    </div>
                @endif

                <!-- Suspend / Unsuspend Action -->
                <form action="{{ route('admin.users.suspend', $user) }}" method="POST" class="mt-4 pt-3" style="border-top: 1px solid var(--admin-border);">
                    @csrf
                    @if(!$user->is_suspended)
                        <label class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-secondary);">Suspension Reason</label>
                        <input type="text" name="reason" class="form-control form-control-sm rounded-3 mb-3" placeholder="Enter reason for suspension..." style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-primary); padding: 8px 12px;">
                    @endif
                    <button type="submit" class="btn-inspect-action {{ $user->is_suspended ? 'unsuspend' : 'suspend' }}">
                        <i class="bi {{ $user->is_suspended ? 'bi-check-circle' : 'bi-slash-circle' }}"></i>
                        <span>{{ $user->is_suspended ? 'Unsuspend Account' : 'Suspend Account' }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Activity Stats, Questions & Answers -->
    <div class="col-xl-8 col-lg-7">
        <!-- Quick Summary Row -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <div class="stat-card-pro">
                    <div class="stat-icon-pro blue">
                        <i class="bi bi-question-circle-fill"></i>
                    </div>
                    <div class="stat-info-pro">
                        <div class="label">Questions Posted</div>
                        <div class="value">{{ number_format($questions->total()) }}</div>
                        <div class="stat-trend-pill muted">
                            <i class="bi bi-chat-square-text"></i> Community Posts
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="stat-card-pro">
                    <div class="stat-icon-pro indigo">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <div class="stat-info-pro">
                        <div class="label">Answers Given</div>
                        <div class="value">{{ number_format($answers->total()) }}</div>
                        <div class="stat-trend-pill muted">
                            <i class="bi bi-reply-all"></i> Contributions
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Questions Card -->
        <div class="dg-card overflow-hidden mb-4">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon blue"><i class="bi bi-question-circle"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">User Questions</h5>
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-semibold" style="font-size: 11px;">
                    {{ number_format($questions->total()) }} Total
                </span>
            </div>

            @if($questions->isNotEmpty())
                <div class="table-responsive">
                    <table class="table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Title</th>
                                <th>Category</th>
                                <th>Likes</th>
                                <th class="pe-4 text-end">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($questions as $q)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ route('admin.questions.show', $q) }}" class="fw-semibold text-decoration-none text-truncate d-inline-block" style="max-width: 260px; color: var(--admin-text-primary);" title="{{ $q->title }}">
                                            {{ $q->title }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="topic-pill">{{ $q->category->name ?? 'Uncategorized' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1 fw-semibold">
                                            <i class="bi bi-hand-thumbs-up me-1"></i>{{ $q->vote_score }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end text-muted text-nowrap">
                                        {{ $q->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($questions->hasPages())
                    <div class="p-3" style="border-top: 1px solid var(--admin-border);">
                        {{ $questions->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5 text-muted small">
                    <i class="bi bi-question-circle fs-2 d-block mb-2 opacity-50"></i>
                    No questions posted by this user.
                </div>
            @endif
        </div>

        <!-- User Answers Card -->
        <div class="dg-card overflow-hidden">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon indigo"><i class="bi bi-chat-dots"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">User Answers</h5>
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-semibold" style="font-size: 11px;">
                    {{ number_format($answers->total()) }} Total
                </span>
            </div>

            @if($answers->isNotEmpty())
                <div class="table-responsive">
                    <table class="table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Question</th>
                                <th>Preview</th>
                                <th>Likes</th>
                                <th class="pe-4 text-end">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($answers as $a)
                                <tr>
                                    <td class="ps-4">
                                        @if($a->question)
                                            <a href="{{ route('admin.questions.show', $a->question) }}" class="fw-semibold text-decoration-none text-truncate d-inline-block" style="max-width: 210px; color: var(--admin-text-primary);" title="{{ $a->question->title }}">
                                                {{ $a->question->title }}
                                            </a>
                                        @else
                                            <span class="text-muted fst-italic">Question removed</span>
                                        @endif
                                    </td>
                                    <td class="text-truncate" style="max-width: 210px; color: var(--admin-text-secondary);" title="{{ strip_tags($a->answer) }}">
                                        {{ Str::limit(strip_tags($a->answer), 60) }}
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1 fw-semibold">
                                            <i class="bi bi-hand-thumbs-up me-1"></i>{{ $a->vote_score }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end text-muted text-nowrap">
                                        {{ $a->created_at->format('M d, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($answers->hasPages())
                    <div class="p-3" style="border-top: 1px solid var(--admin-border);">
                        {{ $answers->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5 text-muted small">
                    <i class="bi bi-chat-dots fs-2 d-block mb-2 opacity-50"></i>
                    No answers posted by this user.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
