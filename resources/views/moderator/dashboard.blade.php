@extends('layouts.moderator')
@section('title', 'Moderator Dashboard - DiscussHub')

@section('content')
<!-- Page Header & Summary -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">Moderator Dashboard</h2>
    <p class="small text-muted mb-0 mt-1">Welcome back, {{ auth()->user()->user_name }}. Review flagged content and handle community reports.</p>
</div>

<!-- KPI Stat Cards Grid (Modern Pro Cards matching Admin Console) -->
<div class="row g-3 mb-4">
    <!-- AI Flags Pending -->
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('moderator.ai-queue') }}" class="stat-card-link">
            <div class="stat-card-pro">
                <div class="stat-icon-pro blue">
                    <i class="bi bi-robot"></i>
                </div>
                <div class="stat-info-pro">
                    <div class="label">AI Flags Pending</div>
                    <div class="value">{{ number_format($stats['ai_flags_pending']) }}</div>
                    <div class="stat-trend-pill {{ $stats['ai_flags_pending'] > 0 ? 'warning' : 'success' }}">
                        <i class="bi bi-{{ $stats['ai_flags_pending'] > 0 ? 'exclamation-triangle' : 'check-circle' }}"></i>
                        {{ $stats['ai_flags_pending'] > 0 ? 'Requires Review' : 'All Clear' }}
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- User Reports -->
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('moderator.report-queue') }}" class="stat-card-link">
            <div class="stat-card-pro">
                <div class="stat-icon-pro yellow">
                    <i class="bi bi-flag-fill"></i>
                </div>
                <div class="stat-info-pro">
                    <div class="label">User Reports</div>
                    <div class="value">{{ number_format($stats['reports_pending']) }}</div>
                    <div class="stat-trend-pill {{ $stats['reports_pending'] > 0 ? 'danger' : 'success' }}">
                        <i class="bi bi-{{ $stats['reports_pending'] > 0 ? 'flag-fill' : 'check-circle' }}"></i>
                        {{ $stats['reports_pending'] > 0 ? 'Pending Action' : 'Queue Empty' }}
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Actions Today -->
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('moderator.history') }}" class="stat-card-link">
            <div class="stat-card-pro">
                <div class="stat-icon-pro green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-info-pro">
                    <div class="label">Actions Today</div>
                    <div class="value">{{ number_format($stats['actions_today']) }}</div>
                    <div class="stat-trend-pill success">
                        <i class="bi bi-activity"></i> Today's Decisions
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Total Actions -->
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('moderator.history') }}" class="stat-card-link">
            <div class="stat-card-pro">
                <div class="stat-icon-pro indigo">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="stat-info-pro">
                    <div class="label">Total Actions</div>
                    <div class="value">{{ number_format($stats['total_actions']) }}</div>
                    <div class="stat-trend-pill primary">
                        <i class="bi bi-archive"></i> All-Time Records
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Recent Actions + Guidelines -->
<div class="row g-4">
    <!-- Left Column: Recent Actions Table -->
    <div class="col-lg-8">
        <div class="dg-card overflow-hidden h-100">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon blue"><i class="bi bi-clock-history"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">My Recent Actions</h5>
                </div>
                <a href="{{ route('moderator.history') }}" class="dash-card-link">
                    <span>View all history</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            @if($recentActions->isNotEmpty())
                <div class="table-responsive">
                    <table class="table align-middle small mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Action</th>
                                <th>Target</th>
                                <th>Reason</th>
                                <th>Source</th>
                                <th class="text-end pe-4">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActions as $action)
                                <tr>
                                    <td class="ps-4">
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
                                        <span class="topic-pill">
                                            {{ ucfirst($action->target_type ?? '-') }} #{{ $action->target_id ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-truncate" style="max-width: 220px; color: var(--admin-text-secondary);" title="{{ $action->reason }}">
                                        {{ $action->reason }}
                                    </td>
                                    <td>
                                        @if($action->ai_flag_source)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">
                                                <i class="bi bi-robot me-1"></i>AI
                                            </span>
                                        @elseif($action->report_id)
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">
                                                <i class="bi bi-flag me-1"></i>Report
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">
                                                Manual
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4 text-muted text-nowrap">
                                        <i class="bi bi-clock me-1"></i>{{ $action->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 text-muted small">
                    <i class="bi bi-shield-check text-success fs-2 d-block mb-2 opacity-50"></i>
                    No moderation actions taken yet.
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Moderator Guidelines -->
    <div class="col-lg-4">
        <div class="dg-card overflow-hidden h-100">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon indigo"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Moderator Guidelines</h5>
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                    Policy
                </span>
            </div>
            <div class="p-3 d-flex flex-column gap-2">
                @php
                    $guidelines = [
                        'Review AI flagged content fairly and impartially',
                        'Always provide a clear reason when removing content',
                        'Warn users before suspending when possible',
                        'Dismiss AI flags that are clearly false positives',
                        'Escalate serious violations to the admin team',
                    ];
                    $restrictions = [
                        'You cannot permanently delete user accounts',
                        'You cannot access analytics or system settings',
                    ];
                @endphp

                @foreach($guidelines as $rule)
                    <div class="d-flex align-items-center gap-2.5 p-2 rounded-3" style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border);">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-2 flex-shrink-0" style="width: 26px; height: 26px; background: rgba(22, 163, 74, 0.12); color: var(--admin-success); font-size: 13px;">
                            <i class="bi bi-check2-circle"></i>
                        </span>
                        <span class="small fw-medium" style="color: var(--admin-text-secondary); line-height: 1.35;">{{ $rule }}</span>
                    </div>
                @endforeach

                <div class="mt-1 pt-2" style="border-top: 1px dashed var(--admin-border);">
                    <div class="text-uppercase fw-bold mb-2 px-1" style="font-size: 10.5px; letter-spacing: 0.6px; color: var(--admin-text-muted);">
                        Scope Restrictions
                    </div>
                    <div class="d-flex flex-column gap-2">
                        @foreach($restrictions as $limit)
                            <div class="d-flex align-items-center gap-2.5 p-2 rounded-3" style="background: rgba(220, 38, 38, 0.05); border: 1px solid rgba(220, 38, 38, 0.18);">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 flex-shrink-0" style="width: 26px; height: 26px; background: rgba(220, 38, 38, 0.12); color: var(--admin-danger); font-size: 13px;">
                                    <i class="bi bi-x-circle"></i>
                                </span>
                                <span class="small fw-medium" style="color: var(--admin-text-secondary); line-height: 1.35;">{{ $limit }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
