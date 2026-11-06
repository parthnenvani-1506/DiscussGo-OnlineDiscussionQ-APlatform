@extends('layouts.admin')

@section('title', 'Contact Messages - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">Contact Messages & Feedback</h2>
    <p class="small text-muted mb-0 mt-1">Review user inquiries, platform feedback, and community support requests</p>
</div>

<!-- Status Filter Tabs (DiscussHub Brand Feed Capsule System) -->
<div class="dg-feed-tabs-wrapper mb-4">
    <ul class="nav nav-pills dg-feed-nav-pills gap-1 flex-nowrap">
        <li class="nav-item">
            <a class="nav-link dg-feed-tab {{ empty($status) ? 'active' : '' }}" href="{{ route('admin.contact.index') }}">
                <span>All Messages</span>
                <span class="badge rounded-pill ms-2 {{ empty($status) ? 'bg-white text-primary' : 'bg-secondary-subtle text-secondary' }}" style="font-size: 10.5px; padding: 2px 7px;">
                    {{ $counts['all'] ?? 0 }}
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link dg-feed-tab {{ $status === 'unread' ? 'active' : '' }}" href="{{ route('admin.contact.index', ['status' => 'unread']) }}">
                <span>Unread</span>
                <span class="badge rounded-pill ms-2 {{ $status === 'unread' ? 'bg-white text-primary' : 'bg-secondary-subtle text-secondary' }}" style="font-size: 10.5px; padding: 2px 7px;">
                    {{ $counts['unread'] ?? 0 }}
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link dg-feed-tab {{ $status === 'read' ? 'active' : '' }}" href="{{ route('admin.contact.index', ['status' => 'read']) }}">
                <span>Read</span>
                <span class="badge rounded-pill ms-2 {{ $status === 'read' ? 'bg-white text-primary' : 'bg-secondary-subtle text-secondary' }}" style="font-size: 10.5px; padding: 2px 7px;">
                    {{ $counts['read'] ?? 0 }}
                </span>
            </a>
        </li>
    </ul>
</div>

<!-- Contact Messages Table Card (Sopan Card Architecture) -->
<div class="dg-card overflow-hidden">
    <div class="dash-card-header">
        <div class="d-flex align-items-center gap-2">
            <div class="dash-card-icon blue"><i class="bi bi-envelope-open"></i></div>
            <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Messages & Inquiries</h5>
        </div>
        <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
            {{ $messages->total() }} Total
        </span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="min-width: 200px;">Sender</th>
                    <th style="min-width: 160px;">Subject</th>
                    <th style="min-width: 250px;">Message Preview</th>
                    <th style="min-width: 100px;">Status</th>
                    <th style="min-width: 120px;">Received</th>
                    <th class="text-end pe-4" style="min-width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                    <tr style="{{ !$msg->is_read ? 'background: rgba(37, 99, 235, 0.02);' : '' }}">
                        <td class="ps-4">
                            <div class="contact-sender-cell">
                                <div class="contact-sender-avatar {{ !$msg->is_read ? 'is-unread' : '' }} me-3">
                                    {{ strtoupper(substr($msg->name, 0, 1)) }}
                                </div>
                                <div class="contact-sender-info">
                                    <div class="contact-sender-name" title="{{ $msg->name }}">
                                        {{ $msg->name }}
                                    </div>
                                    <a href="mailto:{{ $msg->email }}" class="contact-sender-email" title="{{ $msg->email }}">
                                        {{ $msg->email }}
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if(!empty($msg->subject))
                                <div class="fw-medium text-truncate" style="max-width: 180px; color: var(--admin-text-primary);" title="{{ $msg->subject }}">
                                    {{ $msg->subject }}
                                </div>
                            @else
                                <span class="text-muted fst-italic small">(No subject)</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-secondary text-truncate" style="max-width: 320px;" title="{{ $msg->message }}">
                                {{ Str::limit($msg->message, 85) }}
                            </div>
                        </td>
                        <td>
                            @if(!$msg->is_read)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                    <i class="bi bi-envelope-fill me-1"></i>New
                                </span>
                            @else
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 10.5px;">
                                    <i class="bi bi-envelope-check me-1"></i>Read
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="text-muted d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                <i class="bi bi-clock"></i> {{ $msg->created_at->diffForHumans() }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex align-items-center gap-2">
                                <a href="{{ route('admin.contact.show', $msg) }}" class="action-btn-sm" title="View & Reply">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('admin.contact.destroy', $msg) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-danger);" title="Delete Message">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="stat-icon-wrap green mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                                <i class="bi bi-inbox"></i>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">Inbox is Clean</h6>
                            <p class="small text-muted mb-0">No contact messages in this category.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $messages->links() }}
</div>
@endsection
