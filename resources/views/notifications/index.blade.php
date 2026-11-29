@extends('layouts.app')

@section('title', 'Your Notifications - DiscussHub')

@push('styles')
<style>
    .notif-page-title {
        font-size: 1.55rem;
        font-weight: 800;
        color: var(--text-primary);
        letter-spacing: -0.025em;
        margin-bottom: 0.2rem;
    }

    .notif-page-sub {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0;
    }

    .notif-list-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 20px;
        box-shadow: var(--shadow-card);
        overflow: hidden;
    }

    .notif-item {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: flex-start;
        gap: 14px;
        transition: background-color 0.18s ease;
        position: relative;
    }

    .notif-item:last-child {
        border-bottom: none;
    }

    .notif-item:hover {
        background-color: var(--bg-secondary);
    }

    .notif-item.is-unread {
        background-color: rgba(37, 99, 235, 0.045);
        box-shadow: inset 3.5px 0 0 var(--primary);
    }

    [data-bs-theme="dark"] .notif-item.is-unread {
        background-color: rgba(59, 130, 246, 0.09);
    }

    .notif-item.is-unread:hover {
        background-color: rgba(37, 99, 235, 0.08);
    }

    [data-bs-theme="dark"] .notif-item.is-unread:hover {
        background-color: rgba(59, 130, 246, 0.14);
    }

    .notif-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .notif-icon-box.type-blue {
        background: var(--primary-light);
        color: var(--primary);
    }

    .notif-icon-box.type-green {
        background: var(--success-light);
        color: var(--success);
    }

    .notif-icon-box.type-info {
        background: rgba(2, 132, 199, 0.12);
        color: #0284c7;
    }

    [data-bs-theme="dark"] .notif-icon-box.type-info {
        background: rgba(56, 189, 248, 0.16);
        color: #38bdf8;
    }

    .notif-icon-box.type-amber {
        background: var(--warning-light);
        color: var(--warning);
    }

    .notif-message {
        font-size: 0.9rem;
        font-weight: 600;
        line-height: 1.45;
        color: var(--text-primary);
        margin-bottom: 6px;
        word-break: break-word;
    }

    .notif-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 14px;
        font-size: 0.78rem;
        color: var(--text-muted);
    }

    .notif-view-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--primary);
        background: var(--primary-light);
        border: 1px solid rgba(37, 99, 235, 0.18);
        border-radius: 9999px;
        padding: 3px 10px;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .notif-view-btn:hover {
        background: var(--primary);
        color: #ffffff;
    }

    .notif-new-pill {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 9999px;
        background: var(--primary);
        color: #ffffff;
        flex-shrink: 0;
        letter-spacing: 0.02em;
    }

    .notif-empty-icon {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        color: var(--text-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.85rem;
        margin-bottom: 14px;
    }

    .notif-mark-all-wrap {
        width: 100%;
    }

    @media (min-width: 576px) {
        .notif-mark-all-wrap {
            width: auto;
        }
    }

    @media (max-width: 575.98px) {
        .notif-item {
            padding: 14px 14px;
            gap: 11px;
        }

        .notif-icon-box {
            width: 38px;
            height: 38px;
            font-size: 1.05rem;
        }
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        @php
            $unreadCount = $notifications->where('is_read', false)->count();
        @endphp

        <!-- Page Header -->
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
            <div class="min-w-0">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="notif-page-title mb-0"><i class="bi bi-bell-fill text-primary me-2"></i>Notifications</h2>
                    @if($unreadCount > 0)
                        <span class="badge rounded-pill bg-primary">{{ $unreadCount }} unread</span>
                    @endif
                </div>
                <p class="notif-page-sub mt-1">Stay updated on answers, upvotes, and achievements</p>
            </div>

            @if($unreadCount > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST" class="notif-mark-all-wrap flex-shrink-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-2 fw-semibold w-100 text-nowrap">
                        <i class="bi bi-check2-all me-1"></i> Mark All as Read
                    </button>
                </form>
            @endif
        </div>

        <!-- Notifications Card -->
        <div class="notif-list-card">
            @forelse($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $type = $notification->type;
                    $icon = 'bi-bell-fill';
                    $iconTheme = 'type-blue';

                    if ($type === 'answer_posted') {
                        $icon = 'bi-chat-left-dots-fill';
                        $iconTheme = 'type-blue';
                    } elseif ($type === 'answer_accepted') {
                        $icon = 'bi-check-circle-fill';
                        $iconTheme = 'type-green';
                    } elseif ($type === 'upvote_received') {
                        $icon = 'bi-caret-up-square-fill';
                        $iconTheme = 'type-info';
                    } elseif ($type === 'badge_earned') {
                        $icon = 'bi-award-fill';
                        $iconTheme = 'type-amber';
                    }
                @endphp

                <div class="notif-item {{ $notification->is_read ? '' : 'is-unread' }}">
                    <div class="notif-icon-box {{ $iconTheme }}">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="notif-message">
                                {{ $data['message'] ?? 'You have a new notification.' }}
                            </div>
                            @if(!$notification->is_read)
                                <span class="notif-new-pill">New</span>
                            @endif
                        </div>

                        <div class="notif-meta-row">
                            <span><i class="bi bi-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}</span>
                            @if(!empty($data['link']))
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="notif-view-btn">
                                        <span>View Discussion</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 px-3">
                    <div class="notif-empty-icon">
                        <i class="bi bi-bell-slash"></i>
                    </div>
                    <h5 class="fw-bold mb-1" style="color: var(--text-primary);">No notifications right now</h5>
                    <p class="small mb-3 mx-auto" style="color: var(--text-secondary); max-width: 380px;">
                        When someone answers your questions, upvotes your solutions, or you unlock a badge, you will see it here.
                    </p>
                    <a href="{{ route('questions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-compass me-1"></i> Explore Discussions
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
@endsection
