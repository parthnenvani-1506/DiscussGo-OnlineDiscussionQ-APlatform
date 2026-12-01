@extends('layouts.moderator')
@section('title', 'Action History - DiscussHub Moderator')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">My Action History</h2>
    <p class="small text-muted mb-0 mt-1">Complete record of moderation decisions and actions taken under your account.</p>
</div>

<!-- Action History Table Card (Admin Console Card Architecture) -->
<div class="dg-card overflow-hidden">
    <div class="dash-card-header">
        <div class="d-flex align-items-center gap-2">
            <div class="dash-card-icon blue"><i class="bi bi-clock-history"></i></div>
            <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Moderation Log</h5>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-semibold" style="font-size: 11px;">
            {{ number_format($actions->total()) }} Total
        </span>
    </div>

    @if($actions->isNotEmpty())
        <div class="table-responsive">
            <table class="table align-middle small mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="min-width: 170px;">Timestamp</th>
                        <th style="min-width: 150px;">Action</th>
                        <th style="min-width: 120px;">Target</th>
                        <th style="min-width: 240px;">Reason</th>
                        <th class="pe-4" style="min-width: 120px;">Source</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($actions as $action)
                        <tr>
                            <td class="ps-4 text-muted text-nowrap">
                                <i class="bi bi-clock me-1"></i>{{ $action->created_at->format('M d, Y H:i') }}
                            </td>
                            <td>
                                @php
                                    $badgeClass = match($action->action_type) {
                                        'remove_question', 'remove_answer' => 'bg-danger-subtle text-danger border-danger-subtle',
                                        'warn_user'                        => 'bg-warning-subtle text-warning border-warning-subtle',
                                        'suspend_user'                     => 'bg-danger-subtle text-danger border-danger-subtle',
                                        'dismiss_flag', 'dismiss_report'   => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                        'escalate'                         => 'bg-primary-subtle text-primary border-primary-subtle',
                                        default                            => 'bg-secondary-subtle text-secondary border-secondary-subtle'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} border rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 0.72rem;">
                                    {{ ucwords(str_replace('_', ' ', $action->action_type)) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $targetIcon = match(strtolower($action->target_type ?? '')) {
                                        'question' => 'bi-question-circle',
                                        'answer'   => 'bi-chat-dots',
                                        'report'   => 'bi-flag',
                                        'user'     => 'bi-person',
                                        default    => 'bi-tag'
                                    };
                                @endphp
                                <span class="topic-pill">
                                    <i class="bi {{ $targetIcon }} me-1"></i>{{ ucfirst($action->target_type ?? '-') }}
                                </span>
                            </td>
                            <td class="text-truncate" style="max-width: 300px; color: var(--admin-text-secondary);" title="{{ $action->reason }}">
                                {{ $action->reason }}
                            </td>
                            <td class="pe-4">
                                @if($action->ai_flag_source)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">
                                        <i class="bi bi-robot me-1"></i>AI Flag
                                    </span>
                                @elseif($action->report_id)
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">
                                        <i class="bi bi-flag me-1"></i>User Report
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">
                                        Manual
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-5 text-muted small">
            <i class="bi bi-clock-history fs-2 d-block mb-2 opacity-50"></i>
            No moderation actions recorded yet.
        </div>
    @endif
</div>

@if($actions->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $actions->links() }}
    </div>
@endif
@endsection
