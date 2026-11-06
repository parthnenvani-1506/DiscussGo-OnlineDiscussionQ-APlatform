@extends('layouts.admin')

@section('title', 'Administrative Audit Logs - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
        Administrative Audit Logs
    </h2>
    <p class="small text-muted mb-0 mt-1">
        Immutable record of administrative actions, moderation decisions, and system events
    </p>
</div>

<!-- Filters Bar with Custom Site Dropdown Design (Matching Explore Discussions) -->
<div class="dg-card p-3 mb-4">
    <form action="{{ route('admin.audit-logs.index') }}" method="GET" class="row g-3 align-items-center" id="dg-audit-filter-form">
        <!-- Hidden inputs to synchronize custom dropdown states -->
        <input type="hidden" name="action" id="input-filter-action" value="{{ $action }}">
        <input type="hidden" name="admin_id" id="input-filter-admin" value="{{ $adminId }}">

        <!-- Action Type Filter Custom Dropdown -->
        <div class="col-md-6">
            <div class="dropdown">
                @php
                    $actionLabel = 'All Action Types';
                    if ($action) {
                        $actionLabel = ucwords(str_replace('_', ' ', $action));
                    }
                @endphp
                <button class="dg-custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-action-btn">
                    <span class="dropdown-btn-label">
                        <span id="label-action">{{ $actionLabel }}</span>
                    </span>
                    <i class="bi bi-chevron-down dropdown-chevron"></i>
                </button>
                <ul class="dropdown-menu dg-custom-dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ empty($action) ? 'active' : '' }}" href="javascript:void(0)" onclick="selectAuditFilter('action', '', 'All Action Types')">
                            <span>All Action Types</span>
                            @if(empty($action)) <i class="bi bi-check2 text-primary"></i> @endif
                        </a>
                    </li>
                    @foreach($distinctActions as $act)
                        <li>
                            <a class="dropdown-item {{ $action === $act ? 'active' : '' }}" href="javascript:void(0)" onclick="selectAuditFilter('action', '{{ $act }}', '{{ addslashes(ucwords(str_replace('_', ' ', $act))) }}')">
                                <span class="text-truncate">{{ ucwords(str_replace('_', ' ', $act)) }}</span>
                                @if($action === $act) <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Administrator Filter Custom Dropdown -->
        <div class="col-md-6">
            <div class="d-flex align-items-center gap-2">
                <div class="dropdown flex-grow-1">
                    @php
                        $selectedAdmin = $admins->firstWhere('id', $adminId);
                        $adminLabel = $selectedAdmin ? ($selectedAdmin->username ?? $selectedAdmin->name) . ' (' . $selectedAdmin->email . ')' : 'All Administrators';
                    @endphp
                    <button class="dg-custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-admin-btn">
                        <span class="dropdown-btn-label">
                            <span id="label-admin" class="text-truncate">{{ $adminLabel }}</span>
                        </span>
                        <i class="bi bi-chevron-down dropdown-chevron"></i>
                    </button>
                    <ul class="dropdown-menu dg-custom-dropdown-menu">
                        <li>
                            <a class="dropdown-item {{ empty($adminId) ? 'active' : '' }}" href="javascript:void(0)" onclick="selectAuditFilter('admin', '', 'All Administrators')">
                                <span>All Administrators</span>
                                @if(empty($adminId)) <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                        @foreach($admins as $adm)
                            <li>
                                <a class="dropdown-item {{ $adminId == $adm->id ? 'active' : '' }}" href="javascript:void(0)" onclick="selectAuditFilter('admin', '{{ $adm->id }}', '{{ addslashes(($adm->username ?? $adm->name) . ' (' . $adm->email . ')') }}')">
                                    <span class="text-truncate">{{ $adm->username ?? $adm->name }} <small class="text-muted">({{ $adm->email }})</small></span>
                                    @if($adminId == $adm->id) <i class="bi bi-check2 text-primary"></i> @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if($action || $adminId)
                    <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-none flex-shrink-0" style="height: 40px; display: inline-flex; align-items: center;" title="Reset Filters">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Audit Logs Table Card (Sopan Card Architecture) -->
<div class="dg-card overflow-hidden">
    <div class="dash-card-header">
        <div class="d-flex align-items-center gap-2">
            <div class="dash-card-icon blue"><i class="bi bi-journal-text"></i></div>
            <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Audit Events</h5>
        </div>
        <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
            {{ $logs->total() }} Total
        </span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="min-width: 180px;">Timestamp</th>
                    <th style="min-width: 180px;">Administrator</th>
                    <th style="min-width: 160px;">Action</th>
                    <th style="min-width: 300px;">Event Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    @php
                        // Clean details: Strip redundant raw "from IP ::1" or "from IP ..."
                        $cleanDetails = preg_replace('/\s+from IP\s+[^\s]+/i', '', $log->details);
                    @endphp
                    <tr>
                        <!-- Timestamp -->
                        <td class="ps-4">
                            <div class="fw-semibold text-nowrap" style="color: var(--admin-text-primary); font-size: 13px; line-height: 1.3;">
                                {{ $log->created_at->format('M d, Y') }}
                            </div>
                            <div class="text-muted d-inline-flex align-items-center gap-1 mt-0.5" style="font-size: 11.5px; font-variant-numeric: tabular-nums; line-height: 1.2;">
                                <i class="bi bi-clock" style="font-size: 11px;"></i>
                                <span>{{ $log->created_at->format('H:i:s') }}</span>
                            </div>
                        </td>

                        <!-- Administrator -->
                        <td>
                            <div class="fw-semibold text-truncate" style="color: var(--admin-text-primary); font-size: 13px; line-height: 1.3; max-width: 170px;">
                                {{ $log->admin->username ?? 'System' }}
                            </div>
                            @if($log->admin && $log->admin->email)
                                <div class="text-muted text-truncate mt-0.5" style="font-size: 11.5px; line-height: 1.2; max-width: 170px;" title="{{ $log->admin->email }}">
                                    {{ $log->admin->email }}
                                </div>
                            @else
                                <div class="text-muted mt-0.5" style="font-size: 11px; line-height: 1.2;">
                                    Automated Engine
                                </div>
                            @endif
                        </td>

                        <!-- Action -->
                        <td>
                            <div class="text-muted text-truncate" style="font-size: 11.5px; line-height: 1.2;">
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </div>
                        </td>

                        <!-- Event Details -->
                        <td>
                            <div class="text-secondary" style="font-size: 13px; line-height: 1.5;">
                                {{ $cleanDetails }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <div class="stat-icon-wrap blue mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                                <i class="bi bi-journal-x"></i>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">No Audit Logs Found</h6>
                            <p class="small text-muted mb-3">No log records matched your selected criteria.</p>
                            @if($action || $adminId)
                                <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filters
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
    {{ $logs->links() }}
</div>
@endsection

@push('scripts')
<script>
function selectAuditFilter(type, value, label) {
    const input = document.getElementById('input-filter-' + type);
    const labelEl = document.getElementById('label-' + type);
    const form = document.getElementById('dg-audit-filter-form');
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
