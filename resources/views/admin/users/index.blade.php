@extends('layouts.admin')

@section('title', 'Manage Users - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
        User Management
    </h2>
    <p class="small text-muted mb-0 mt-1">
        {{ $users->total() }} total registered community accounts
    </p>
</div>

<!-- Filters Bar with Custom Site Dropdown Design (Matching Explore Discussions) -->
<div class="dg-card p-3 mb-4">
    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-center dg-realtime-search-form" id="dg-users-filter-form">
        <!-- Hidden input to synchronize custom dropdown state -->
        <input type="hidden" name="status" id="input-filter-status" value="{{ $status }}">

        <!-- Search Bar: Unified Single-Unit Design -->
        <div class="col-md-7 col-lg-8">
            <div class="dg-search-bar-unified">
                <i class="bi bi-search search-icon"></i>
                <input type="text"
                       name="q"
                       class="search-input dg-realtime-input"
                       placeholder="Search by username, email, city..."
                       value="{{ $search }}"
                       autocomplete="off">
                @if($search)
                    <a href="{{ route('admin.users.index', request()->except('q')) }}" class="text-muted text-decoration-none small ms-1" title="Clear search">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Status Filter Custom Dropdown -->
        <div class="col-md-5 col-lg-4">
            <div class="d-flex align-items-center gap-2">
                <div class="dropdown flex-grow-1">
                    @php
                        $statusLabels = [
                            '' => 'All Statuses',
                            'active' => 'Active Only',
                            'suspended' => 'Suspended Only',
                        ];
                        $currentStatusLabel = $statusLabels[$status] ?? 'All Statuses';
                    @endphp
                    <button class="dg-custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-status-btn">
                        <span class="dropdown-btn-label">
                            <span id="label-status">{{ $currentStatusLabel }}</span>
                        </span>
                        <i class="bi bi-chevron-down dropdown-chevron"></i>
                    </button>
                    <ul class="dropdown-menu dg-custom-dropdown-menu">
                        <li>
                            <a class="dropdown-item {{ empty($status) ? 'active' : '' }}" href="javascript:void(0)" onclick="selectUserFilter('status', '', 'All Statuses')">
                                <span>All Statuses</span>
                                @if(empty($status)) <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ $status === 'active' ? 'active' : '' }}" href="javascript:void(0)" onclick="selectUserFilter('status', 'active', 'Active Only')">
                                <span><i class="bi bi-check-circle text-success me-1.5"></i> Active Only</span>
                                @if($status === 'active') <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ $status === 'suspended' ? 'active' : '' }}" href="javascript:void(0)" onclick="selectUserFilter('status', 'suspended', 'Suspended Only')">
                                <span><i class="bi bi-slash-circle text-danger me-1.5"></i> Suspended Only</span>
                                @if($status === 'suspended') <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                    </ul>
                </div>

                @if($search || $status)
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill px-3 shadow-none fw-medium d-inline-flex align-items-center justify-content-center flex-shrink-0" style="height: 40px;" title="Reset Filters">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Realtime Users Results Container -->
<div id="dg-realtime-results-container" class="dg-realtime-results-wrapper">
    <div class="dg-card overflow-hidden">
        <div class="dash-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="dash-card-icon blue"><i class="bi bi-people-fill"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Registered Accounts</h5>
            </div>
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                {{ $users->total() }} Users
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle small mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="min-width: 190px;">User</th>
                        <th style="min-width: 200px;">Email</th>
                        <th style="min-width: 120px;">City</th>
                        <th style="min-width: 120px;">Reputation</th>
                        <th style="min-width: 150px;">Activity</th>
                        <th style="min-width: 110px;">Status</th>
                        <th style="min-width: 120px;">Joined</th>
                        <th class="text-end pe-4" style="min-width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <!-- User Name & Avatar -->
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if($user->profile_image && $user->profile_image !== 'default_profile.png')
                                        <img src="{{ asset('profiles/' . $user->profile_image) }}" class="rounded-circle object-fit-cover flex-shrink-0 me-3" width="32" height="32" alt="avatar" style="margin-right: 12px !important;">
                                    @else
                                        <div class="user-avatar-tiny flex-shrink-0 me-3" style="width: 32px; height: 32px; font-size: 13px; margin-right: 12px !important;">
                                            {{ strtoupper(substr($user->user_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.users.show', $user) }}" class="fw-semibold text-truncate d-block" style="color: var(--admin-text-primary); text-decoration: none; max-width: 140px;" title="{{ $user->user_name }}">
                                            {{ $user->user_name }}
                                        </a>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td>
                                <a href="mailto:{{ $user->email }}" class="text-secondary text-decoration-none text-truncate d-block" style="max-width: 190px;" title="{{ $user->email }}">
                                    {{ $user->email }}
                                </a>
                            </td>

                            <!-- City -->
                            <td>
                                <span class="text-muted">{{ $user->city ?: '—' }}</span>
                            </td>

                            <!-- Reputation -->
                            <td>
                                <span class="reputation-badge rep-badge-fmt"
                                      data-rep="{{ $user->reputation }}"
                                      data-bs-toggle="tooltip"
                                      data-bs-placement="top"
                                      title="{{ number_format($user->reputation) }} reputation points">
                                    <i class="bi bi-stars"></i> <span class="rep-value">{{ $user->reputation }}</span>
                                </span>
                            </td>

                            <!-- Questions / Answers Activity -->
                            <td>
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1" style="font-size: 11px; font-weight: 500;">
                                    {{ $user->questions_count }} Qs · {{ $user->answers_count }} As
                                </span>
                            </td>

                            <!-- Status -->
                            <td>
                                @if($user->is_suspended)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                        <i class="bi bi-slash-circle me-1"></i>Suspended
                                    </span>
                                @elseif($user->role === 'moderator')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                        <i class="bi bi-shield-shaded me-1"></i>Moderator
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Active
                                    </span>
                                @endif
                            </td>

                            <!-- Joined -->
                            <td>
                                <span class="text-muted" style="font-size: 12px;">
                                    {{ $user->created_at->format('M d, Y') }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-1.5">
                                    <!-- View Details -->
                                    <a href="{{ route('admin.users.show', $user) }}" class="action-btn-sm" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Suspend / Unsuspend -->
                                    <form action="{{ route('admin.users.suspend', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="action-btn-sm border-0" style="color: {{ $user->is_suspended ? 'var(--admin-success)' : 'var(--admin-warning)' }};" title="{{ $user->is_suspended ? 'Unsuspend User' : 'Suspend User' }}">
                                            <i class="bi {{ $user->is_suspended ? 'bi-check-circle' : 'bi-slash-circle' }}"></i>
                                        </button>
                                    </form>

                                    <!-- Moderator Appoint / Remove -->
                                    @if($user->role === 'moderator')
                                        <form action="{{ route('admin.users.remove-moderator', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-warning);" title="Remove Moderator Role">
                                                <i class="bi bi-shield-x"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.users.appoint-moderator', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-primary);" title="Appoint as Moderator">
                                                <i class="bi bi-shield-plus"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Delete User -->
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete this user account?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-danger);" title="Delete User">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <div class="stat-icon-wrap blue mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                                    <i class="bi bi-people"></i>
                                </div>
                                <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">No Users Found</h6>
                                <p class="small text-muted mb-3">No registered users matched your search or status filter.</p>
                                @if($search || $status)
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset All Filters
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectUserFilter(type, value, label) {
    const input = document.getElementById('input-filter-' + type);
    const labelEl = document.getElementById('label-' + type);
    const form = document.getElementById('dg-users-filter-form');
    if (input) {
        input.value = value;
    }
    if (labelEl) {
        labelEl.textContent = label;
    }
    if (form) {
        form.submit();
    }
}
</script>
@endpush
