@extends('layouts.admin')
@section('title', 'Moderator Management - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
        Moderator Management
    </h2>
    <p class="small text-muted mb-0 mt-1">
        Appoint and manage community moderators. Moderators can review flags, resolve reports, and enforce guidelines.
    </p>
</div>

<div class="row g-4">
    <!-- Left: Current Moderators & Recent Actions -->
    <div class="col-lg-8">
        <!-- Current Active Moderators Card -->
        <div class="dg-card overflow-hidden mb-4">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon blue"><i class="bi bi-shield-shaded"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Active Moderators</h5>
                </div>
                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                    {{ $moderators->count() }} Total
                </span>
            </div>

            @if($moderators->isNotEmpty())
                <div class="table-responsive">
                    <table class="table align-middle small mb-0 w-100">
                        <thead>
                            <tr>
                                <th class="ps-4" style="width: 38%;">Moderator</th>
                                <th style="width: 18%;">Reputation</th>
                                <th style="width: 18%;">Activity</th>
                                <th style="width: 14%;">Joined</th>
                                <th class="text-end pe-4" style="width: 12%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($moderators as $mod)
                                <tr>
                                    <!-- Moderator Avatar & Username with Clean Spacing -->
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($mod->profile_image && $mod->profile_image !== 'default_profile.png')
                                                <img src="{{ asset('profiles/' . $mod->profile_image) }}" class="rounded-circle object-fit-cover flex-shrink-0 me-3" width="32" height="32" alt="avatar" style="margin-right: 12px !important;">
                                            @else
                                                <div class="user-avatar-tiny flex-shrink-0 me-3" style="width: 32px; height: 32px; font-size: 13px; margin-right: 12px !important; background: linear-gradient(135deg, #2563eb, #4f46e5); color: #ffffff;">
                                                    {{ strtoupper(substr($mod->user_name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.users.show', $mod) }}" class="fw-semibold text-truncate d-block text-decoration-none" style="color: var(--admin-text-primary); max-width: 160px;" title="{{ $mod->user_name }}">
                                                    {{ $mod->user_name }}
                                                </a>
                                                <span class="text-muted text-truncate d-block" style="font-size: 11.5px; max-width: 160px;" title="{{ $mod->email }}">
                                                    {{ $mod->email }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Reputation Badge -->
                                    <td>
                                        <span class="reputation-badge rep-badge-fmt"
                                              data-rep="{{ $mod->reputation }}"
                                              data-bs-toggle="tooltip"
                                              data-bs-placement="top"
                                              title="{{ number_format($mod->reputation) }} reputation points">
                                            <i class="bi bi-stars"></i> <span class="rep-value">{{ $mod->reputation }}</span>
                                        </span>
                                    </td>

                                    <!-- Q / A Activity -->
                                    <td>
                                        <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 11px;">
                                            {{ $mod->questions_count }} Qs · {{ $mod->answers_count }} As
                                        </span>
                                    </td>

                                    <!-- Joined Date -->
                                    <td>
                                        <span class="text-muted" style="font-size: 12px;">
                                            {{ $mod->created_at->format('M Y') }}
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex align-items-center gap-1.5">
                                            <a href="{{ route('admin.users.show', $mod) }}" class="action-btn-sm" title="View Profile">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <form action="{{ route('admin.users.remove-moderator', $mod) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Remove moderator role from {{ $mod->user_name }}?');">
                                                @csrf
                                                <button type="submit" class="action-btn-sm border-0 bg-transparent" style="color: var(--admin-danger);" title="Remove Moderator Role">
                                                    <i class="bi bi-shield-x"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <div class="stat-icon-wrap blue mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                        <i class="bi bi-shield-shaded"></i>
                    </div>
                    <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">No Moderators Appointed</h6>
                    <p class="small text-muted mb-0">Appoint trusted users from the User Management page to grant moderator capabilities.</p>
                </div>
            @endif
        </div>

        <!-- Recent Moderation Activity Card -->
        <div class="dg-card overflow-hidden">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon indigo"><i class="bi bi-clock-history"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Recent Moderation Activity</h5>
                </div>
                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                    {{ $recentActions->count() }} Recorded
                </span>
            </div>

            @if($recentActions->isNotEmpty())
                <div class="table-responsive">
                    <table class="table align-middle small mb-0 w-100">
                        <thead>
                            <tr>
                                <th class="ps-4" style="width: 25%;">Moderator</th>
                                <th style="width: 20%;">Action</th>
                                <th style="width: 18%;">Target</th>
                                <th style="width: 23%;">Reason</th>
                                <th class="text-end pe-4" style="width: 14%;">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActions as $action)
                                @php
                                    $actionClass = match($action->action_type) {
                                        'remove_question', 'remove_answer', 'delete_post' => 'bg-danger-subtle text-danger border-danger-subtle',
                                        'warn_user' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                        'suspend_user' => 'bg-danger-subtle text-danger border-danger-subtle',
                                        'dismiss_report' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                        default => 'bg-light text-secondary border',
                                    };
                                @endphp
                                <tr>
                                    <!-- Moderator -->
                                    <td class="ps-4">
                                        @if($action->moderator)
                                            <a href="{{ route('admin.users.show', $action->moderator) }}" class="fw-semibold text-decoration-none text-truncate d-block" style="color: var(--admin-text-primary); max-width: 150px;" title="{{ $action->moderator->user_name }}">
                                                {{ $action->moderator->user_name }}
                                            </a>
                                        @else
                                            <span class="text-muted fst-italic">System / Unknown</span>
                                        @endif
                                    </td>

                                    <!-- Action Type Badge -->
                                    <td>
                                        <span class="badge border rounded-pill px-2.5 py-1 fw-medium {{ $actionClass }}" style="font-size: 10.5px;">
                                            {{ ucwords(str_replace('_', ' ', $action->action_type)) }}
                                        </span>
                                    </td>

                                    <!-- Target -->
                                    <td>
                                        <span class="badge bg-light text-secondary border font-monospace px-2 py-0.5" style="font-size: 10.5px;">
                                            {{ ucfirst($action->target_type ?? 'Entity') }} #{{ $action->target_id ?? '—' }}
                                        </span>
                                    </td>

                                    <!-- Reason -->
                                    <td>
                                        <span class="text-secondary text-truncate d-block" style="max-width: 180px; font-size: 12px;" title="{{ $action->reason }}">
                                            {{ $action->reason ?: '—' }}
                                        </span>
                                    </td>

                                    <!-- Time -->
                                    <td class="text-end pe-4">
                                        <span class="text-muted" style="font-size: 11.5px;">
                                            {{ $action->created_at->diffForHumans() }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-clock-history fs-3 d-block mb-2 opacity-50"></i>
                    <p class="small mb-0">No moderation actions recorded yet.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Right: Appoint Moderator & Role Capabilities -->
    <div class="col-lg-4">
        <!-- Appoint Moderator Card -->
        <div class="dg-card overflow-hidden mb-4">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon blue"><i class="bi bi-person-plus-fill"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Appoint Moderator</h5>
                </div>
            </div>
            <div class="p-3 p-md-4">
                <p class="small mb-3" style="color: var(--admin-text-secondary);">Promote trusted community members to help manage reports, flags, and questions.</p>

                <a href="{{ route('admin.users.index') }}" class="btn btn-primary rounded-pill px-4 w-100 shadow-sm fw-semibold d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-people me-2"></i>
                    <span>Browse Users</span>
                </a>
            </div>
        </div>

        <!-- Role Capabilities Card (Matching Moderator Guidelines Architecture) -->
        <div class="dg-card overflow-hidden">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon indigo"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Role Capabilities</h5>
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                    Policy
                </span>
            </div>

            <div class="p-3 d-flex flex-column gap-2">
                @php
                    $capabilities = [
                        'Review AI moderation & queue flags',
                        'Remove inappropriate questions & answers',
                        'Issue formal warnings to users',
                        'Temporarily suspend problematic users',
                        'Review and resolve community reports',
                    ];
                    $restrictions = [
                        'Cannot permanently delete user accounts',
                        'Cannot access platform analytics',
                        'Cannot configure categories, tags, or badges',
                    ];
                @endphp

                @foreach($capabilities as $item)
                    <div class="d-flex align-items-center gap-2.5 p-2 rounded-3" style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border);">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-2 flex-shrink-0" style="width: 26px; height: 26px; background: rgba(22, 163, 74, 0.12); color: var(--admin-success); font-size: 13px;">
                            <i class="bi bi-check2-circle"></i>
                        </span>
                        <span class="small fw-medium" style="color: var(--admin-text-secondary); line-height: 1.35;">{{ $item }}</span>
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
