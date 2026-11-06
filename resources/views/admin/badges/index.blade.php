@extends('layouts.admin')
@section('title', 'Badge Management - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
        Badge Management
    </h2>
    <p class="small text-muted mb-0 mt-1">
        Create and manage community achievement badges. Conditions are evaluated automatically — no code changes needed.
    </p>
</div>

<div class="row g-4">
    <!-- Left: Create Badge Form -->
    <div class="col-lg-4">
        <div class="dg-card p-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="dash-card-icon blue"><i class="bi bi-award-fill"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Create New Badge</h5>
            </div>
            <p class="text-secondary small mb-3">Define a new achievement reward for community member milestones.</p>

            <form action="{{ route('admin.badges.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">Badge Name</label>
                    <input type="text" name="name"
                        class="form-control form-control-dg @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required placeholder="e.g. Speed Answerer">
                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">Description</label>
                    <textarea name="description" rows="2"
                        class="form-control form-control-dg @error('description') is-invalid @enderror"
                        required placeholder="Short description of how to earn this badge">{{ old('description') }}</textarea>
                    @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">Bootstrap Icon Class</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0" id="create-badge-icon-preview" style="border-radius: 8px 0 0 8px;">
                            <i class="{{ old('icon', 'bi bi-award') }}"></i>
                        </span>
                        <input type="text" name="icon" id="create-badge-icon"
                            class="form-control form-control-dg border-start-0 ps-1 @error('icon') is-invalid @enderror"
                            value="{{ old('icon', 'bi bi-award') }}" required placeholder="e.g. bi bi-lightning-charge"
                            style="border-radius: 0 8px 8px 0;">
                    </div>
                    @error('icon') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">Tier</label>
                    <select name="tier" class="form-select form-control-dg" required>
                        <option value="bronze" {{ old('tier') === 'bronze' ? 'selected' : '' }}>🥉 Bronze</option>
                        <option value="silver" {{ old('tier') === 'silver' ? 'selected' : '' }}>🥈 Silver</option>
                        <option value="gold"   {{ old('tier') === 'gold'   ? 'selected' : '' }}>🥇 Gold</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">Condition Type</label>
                    <select name="condition_type" class="form-select form-control-dg @error('condition_type') is-invalid @enderror" required>
                        <option value="">-- Select what to measure --</option>
                        @foreach($conditionTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('condition_type') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('condition_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">Threshold Value</label>
                    <input type="number" name="condition_value"
                        class="form-control form-control-dg @error('condition_value') is-invalid @enderror"
                        value="{{ old('condition_value', 1) }}" min="1" max="999999" required
                        placeholder="e.g. 10">
                    <div class="form-text small text-muted">
                        The badge is automatically awarded when user reaches this number.
                    </div>
                    @error('condition_value') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary rounded-pill px-4 w-100 shadow-sm fw-semibold d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-plus-lg me-2"></i>
                    <span>Create Badge</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Badges List & Filter Bar -->
    <div class="col-lg-8">
        <!-- Filter Bar with Custom Site Dropdown -->
        <div class="dg-card p-3 mb-4">
            <form action="{{ route('admin.badges.index') }}" method="GET" class="row g-2 align-items-center dg-realtime-search-form" id="dg-badges-filter-form">
                <input type="hidden" name="tier" id="input-filter-tier" value="{{ $tier ?? '' }}">

                <!-- Search Input -->
                <div class="col-sm-7 col-md-7">
                    <div class="dg-search-bar-unified">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text"
                               name="q"
                               class="search-input dg-realtime-input"
                               placeholder="Search badges by name or description..."
                               value="{{ $search ?? '' }}"
                               autocomplete="off">
                        @if(!empty($search))
                            <a href="{{ route('admin.badges.index', request()->except('q')) }}" class="text-muted text-decoration-none small ms-1" title="Clear search">
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Tier Filter Dropdown -->
                <div class="col-sm-5 col-md-5">
                    <div class="dropdown">
                        @php
                            $tierLabels = [
                                ''       => 'All Tiers',
                                'gold'   => '🥇 Gold Badges',
                                'silver' => '🥈 Silver Badges',
                                'bronze' => '🥉 Bronze Badges',
                            ];
                            $currentTier = $tier ?? '';
                            $currentTierLabel = $tierLabels[$currentTier] ?? 'All Tiers';
                        @endphp
                        <button class="dg-custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-tier-btn">
                            <span class="dropdown-btn-label">
                                <span id="label-tier" class="text-truncate">{{ $currentTierLabel }}</span>
                            </span>
                            <i class="bi bi-chevron-down dropdown-chevron"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dg-custom-dropdown-menu shadow-sm" aria-labelledby="dropdown-tier-btn">
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ empty($currentTier) ? 'active' : '' }}"
                                   href="javascript:void(0)"
                                   onclick="selectBadgeFilter('tier', '', 'All Tiers')">
                                    <span>All Tiers</span>
                                    @if(empty($currentTier))
                                        <i class="bi bi-check2 check-icon"></i>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentTier === 'gold' ? 'active' : '' }}"
                                   href="javascript:void(0)"
                                   onclick="selectBadgeFilter('tier', 'gold', '🥇 Gold Badges')">
                                    <span>🥇 Gold Badges</span>
                                    @if($currentTier === 'gold')
                                        <i class="bi bi-check2 check-icon"></i>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentTier === 'silver' ? 'active' : '' }}"
                                   href="javascript:void(0)"
                                   onclick="selectBadgeFilter('tier', 'silver', '🥈 Silver Badges')">
                                    <span>🥈 Silver Badges</span>
                                    @if($currentTier === 'silver')
                                        <i class="bi bi-check2 check-icon"></i>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentTier === 'bronze' ? 'active' : '' }}"
                                   href="javascript:void(0)"
                                   onclick="selectBadgeFilter('tier', 'bronze', '🥉 Bronze Badges')">
                                    <span>🥉 Bronze Badges</span>
                                    @if($currentTier === 'bronze')
                                        <i class="bi bi-check2 check-icon"></i>
                                    @endif
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                @if(!empty($search) || !empty($tier))
                    <div class="col-12 pt-1 d-flex align-items-center gap-2 flex-wrap">
                        <span class="small text-muted">Active filters:</span>
                        @if(!empty($search))
                            <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small fw-normal">
                                Query: "{{ $search }}"
                            </span>
                        @endif
                        @if(!empty($tier))
                            <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small fw-normal">
                                Tier: {{ $currentTierLabel }}
                            </span>
                        @endif
                        <a href="{{ route('admin.badges.index') }}" class="btn btn-link btn-sm text-danger text-decoration-none p-0 ms-2 small">
                            <i class="bi bi-x me-0.5"></i>Clear All
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Badges Results (Strictly No Horizontal Scrollbar) -->
        <div id="dg-realtime-results-container" class="dg-realtime-results-wrapper">
            <div class="dg-card overflow-hidden">
                <div class="dash-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="dash-card-icon blue"><i class="bi bi-award-fill"></i></div>
                        <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Configured Badges</h5>
                    </div>
                    <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                        {{ $badges->count() }} Total
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle small mb-0 w-100" style="table-layout: auto;">
                        <thead>
                            <tr>
                                <th class="ps-3 ps-xl-4" style="width: 36%;">Badge</th>
                                <th style="width: 14%;">Tier</th>
                                <th style="width: 26%;">Condition</th>
                                <th style="width: 14%; white-space: nowrap;">Awarded</th>
                                <th class="text-end pe-3 pe-xl-4" style="width: 10%; white-space: nowrap;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($badges as $badge)
                                @php
                                    $tierData = match($badge->tier) {
                                        'gold'   => ['class' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle', 'iconBg' => 'rgba(245, 158, 11, 0.12)', 'iconColor' => '#d97706', 'iconBorder' => 'rgba(245, 158, 11, 0.3)', 'label' => '🥇 Gold'],
                                        'silver' => ['class' => 'bg-secondary-subtle text-secondary border-secondary-subtle', 'iconBg' => 'rgba(100, 116, 139, 0.12)', 'iconColor' => '#475569', 'iconBorder' => 'rgba(100, 116, 139, 0.3)', 'label' => '🥈 Silver'],
                                        'bronze' => ['class' => 'bg-danger-subtle text-danger border-danger-subtle', 'iconBg' => 'rgba(180, 83, 9, 0.12)', 'iconColor' => '#b45309', 'iconBorder' => 'rgba(180, 83, 9, 0.3)', 'label' => '🥉 Bronze'],
                                        default  => ['class' => 'bg-light text-secondary border', 'iconBg' => 'rgba(37, 99, 235, 0.12)', 'iconColor' => '#2563eb', 'iconBorder' => 'rgba(37, 99, 235, 0.3)', 'label' => ucfirst($badge->tier)],
                                    };
                                @endphp
                                <tr>
                                    <!-- Badge Name & Icon with Clean Spacing -->
                                    <td class="ps-3 ps-xl-4">
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar-tiny flex-shrink-0 me-2" style="width: 32px; height: 32px; font-size: 15px; margin-right: 10px !important; background: {{ $tierData['iconBg'] }}; color: {{ $tierData['iconColor'] }}; border: 1px solid {{ $tierData['iconBorder'] }}; border-radius: 8px;">
                                                <i class="{{ $badge->icon }}"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="fw-bold text-truncate" style="color: var(--admin-text-primary); max-width: 140px;" title="{{ $badge->name }}">
                                                    {{ $badge->name }}
                                                </div>
                                                <div class="text-muted text-truncate" style="font-size: 11px; max-width: 140px;" title="{{ $badge->description }}">
                                                    {{ Str::limit($badge->description, 35) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Tier Badge -->
                                    <td>
                                        <span class="badge border rounded-pill px-2 py-0.5 fw-bold {{ $tierData['class'] }}" style="font-size: 10px; white-space: nowrap;">
                                            {{ $tierData['label'] }}
                                        </span>
                                    </td>

                                    <!-- Condition -->
                                    <td>
                                        @if($badge->condition_type)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-0.5 fw-medium text-truncate d-inline-block" style="font-size: 10px; max-width: 105px; vertical-align: middle;" title="{{ $conditionTypes[$badge->condition_type] ?? $badge->condition_type }}">
                                                {{ $conditionTypes[$badge->condition_type] ?? $badge->condition_type }}
                                            </span>
                                            <span class="fw-bold small ms-0.5" style="color: var(--admin-text-primary); font-size: 11px; white-space: nowrap;">
                                                ≥ {{ number_format($badge->condition_value) }}
                                            </span>
                                        @else
                                            <span class="text-muted small fst-italic" style="font-size: 11px;">—</span>
                                        @endif
                                    </td>

                                    <!-- Awarded To -->
                                    <td style="white-space: nowrap;">
                                        <span class="badge bg-light text-secondary border rounded-pill px-2 py-0.5 fw-medium" style="font-size: 10.5px;">
                                            <i class="bi bi-people text-primary me-1"></i>{{ $badge->users_count }}
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="text-end pe-3 pe-xl-4" style="white-space: nowrap;">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <button type="button" class="action-btn-sm border-0 bg-transparent"
                                                data-bs-toggle="modal" data-bs-target="#editBadgeModal"
                                                data-id="{{ $badge->id }}"
                                                data-url="{{ route('admin.badges.update', $badge) }}"
                                                data-name="{{ $badge->name }}"
                                                data-description="{{ $badge->description }}"
                                                data-icon="{{ $badge->icon }}"
                                                data-tier="{{ $badge->tier }}"
                                                data-condition-type="{{ $badge->condition_type }}"
                                                data-condition-value="{{ $badge->condition_value }}"
                                                title="Edit Badge">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.badges.destroy', $badge) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Permanently delete this badge? All awarded instances will also be removed.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-danger);" title="Delete Badge">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <div class="stat-icon-wrap blue mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                                            <i class="bi bi-award"></i>
                                        </div>
                                        <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">No Badges Found</h6>
                                        <p class="small text-muted mb-3">No badges match your search or tier filter.</p>
                                        @if(!empty($search) || !empty($tier))
                                            <a href="{{ route('admin.badges.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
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
        </div>
    </div>
</div>

<!-- Professionally Designed Edit Badge Popup -->
<div class="modal fade" id="editBadgeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <form method="POST" id="editBadgeForm" class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
            @csrf
            @method('PUT')

            <!-- Modal Header -->
            <div class="modal-header border-bottom px-4 py-3" style="background: var(--admin-card-bg);">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="dash-card-icon blue" style="width: 36px; height: 36px; font-size: 16px; border-radius: 9px;">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 16px;">
                            Edit Badge
                        </h5>
                        <p class="text-muted small mb-0" style="font-size: 11.5px;">
                            Modify badge criteria, threshold, and visual tier.
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body px-4 py-3">
                <!-- Badge Name -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1" style="color: var(--admin-text-primary);">Badge Name</label>
                    <input type="text" name="name" id="edit-badge-name" class="form-control form-control-dg" placeholder="e.g. First Answer" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1" style="color: var(--admin-text-primary);">Description</label>
                    <textarea name="description" id="edit-badge-description" rows="2" class="form-control form-control-dg" placeholder="Contributed your first solution to help a peer." required></textarea>
                </div>

                <!-- Icon Class & Tier Row -->
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold mb-1" style="color: var(--admin-text-primary);">Icon Class</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0" id="edit-badge-icon-preview" style="border-radius: 8px 0 0 8px;">
                                <i class="bi bi-award"></i>
                            </span>
                            <input type="text" name="icon" id="edit-badge-icon" class="form-control form-control-dg border-start-0 ps-1" placeholder="bi bi-chat-left-dots" style="border-radius: 0 8px 8px 0;" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold mb-1" style="color: var(--admin-text-primary);">Tier</label>
                        <select name="tier" id="edit-badge-tier" class="form-select form-control-dg" required>
                            <option value="bronze">🥉 Bronze</option>
                            <option value="silver">🥈 Silver</option>
                            <option value="gold">🥇 Gold</option>
                        </select>
                    </div>
                </div>

                <!-- Condition Type & Threshold Value Row -->
                <div class="row g-3 mb-2">
                    <div class="col-sm-7">
                        <label class="form-label small fw-semibold mb-1" style="color: var(--admin-text-primary);">Condition Type</label>
                        <select name="condition_type" id="edit-badge-condition-type" class="form-select form-control-dg" required>
                            @foreach($conditionTypes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label small fw-semibold mb-1" style="color: var(--admin-text-primary);">Threshold Value</label>
                        <input type="number" name="condition_value" id="edit-badge-condition-value" class="form-control form-control-dg" min="1" max="999999" placeholder="1" required>
                    </div>
                </div>

                <div class="form-text small text-muted" style="font-size: 11.5px;">
                    <i class="bi bi-info-circle me-1"></i>Badge is automatically awarded when user reaches this number.
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-top px-4 py-2.5 d-flex align-items-center justify-content-end gap-2" style="background: rgba(0, 0, 0, 0.015);">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-none fw-medium" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm fw-semibold d-inline-flex align-items-center">
                    <i class="bi bi-check-lg me-1.5"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectBadgeFilter(type, value, label) {
    const input = document.getElementById('input-filter-' + type);
    const labelEl = document.getElementById('label-' + type);
    const form = document.getElementById('dg-badges-filter-form');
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

document.addEventListener('DOMContentLoaded', () => {
    const editModal = document.getElementById('editBadgeModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget;
            document.getElementById('editBadgeForm').action             = btn.dataset.url;
            document.getElementById('edit-badge-name').value            = btn.dataset.name;
            document.getElementById('edit-badge-description').value     = btn.dataset.description;
            document.getElementById('edit-badge-icon').value            = btn.dataset.icon;
            document.getElementById('edit-badge-tier').value            = btn.dataset.tier;
            document.getElementById('edit-badge-condition-type').value  = btn.dataset.conditionType;
            document.getElementById('edit-badge-condition-value').value = btn.dataset.conditionValue;

            const preview = document.querySelector('#edit-badge-icon-preview i');
            if (preview) {
                preview.className = btn.dataset.icon || 'bi bi-award';
            }
        });
    }

    document.getElementById('edit-badge-icon')?.addEventListener('input', function() {
        const preview = document.querySelector('#edit-badge-icon-preview i');
        if (preview) {
            preview.className = this.value.trim() || 'bi bi-award';
        }
    });

    document.getElementById('create-badge-icon')?.addEventListener('input', function() {
        const preview = document.querySelector('#create-badge-icon-preview i');
        if (preview) {
            preview.className = this.value.trim() || 'bi bi-award';
        }
    });
});
</script>
@endpush
