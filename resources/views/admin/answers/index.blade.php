@extends('layouts.admin')

@section('title', 'Manage Answers - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
        Answer Management
    </h2>
    <p class="small text-muted mb-0 mt-1">
        {{ $answers->total() }} answers posted across questions
    </p>
</div>

<!-- Filters Bar with Custom Site Dropdown Design (Matching Explore Discussions) -->
<div class="dg-card p-3 mb-4">
    <form action="{{ route('admin.answers.index') }}" method="GET" class="row g-2 align-items-center dg-realtime-search-form" id="dg-answers-filter-form">
        <!-- Hidden input to synchronize custom dropdown state -->
        <input type="hidden" name="status" id="input-filter-status" value="{{ $status }}">

        <!-- Search Bar: Unified Single-Unit Design -->
        <div class="col-md-7 col-lg-8">
            <div class="dg-search-bar-unified">
                <i class="bi bi-search search-icon"></i>
                <input type="text"
                       name="q"
                       class="search-input dg-realtime-input"
                       placeholder="Search answer text or keywords..."
                       value="{{ $search }}"
                       autocomplete="off">
                @if($search)
                    <a href="{{ route('admin.answers.index', request()->except('q')) }}" class="text-muted text-decoration-none small ms-1" title="Clear search">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Status Filter Custom Dropdown -->
        <div class="col-md-5 col-lg-4">
            <div class="dropdown">
                @php
                    $statusLabels = [
                        '' => 'All Statuses',
                        'flagged' => 'AI Flagged Only',
                        'accepted' => 'Accepted Solutions Only',
                    ];
                    $currentStatusLabel = $statusLabels[$status] ?? 'All Statuses';
                @endphp
                <button class="dg-custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-status-btn">
                    <span class="dropdown-btn-label">
                        <span id="label-status" class="text-truncate">{{ $currentStatusLabel }}</span>
                    </span>
                    <i class="bi bi-chevron-down dropdown-chevron"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dg-custom-dropdown-menu shadow-sm" aria-labelledby="dropdown-status-btn">
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ empty($status) ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectAnswerFilter('status', '', 'All Statuses')">
                            <span>All Statuses</span>
                            @if(empty($status))
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $status === 'flagged' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectAnswerFilter('status', 'flagged', 'AI Flagged Only')">
                            <span class="d-flex align-items-center">
                                <i class="bi bi-flag-fill text-danger me-2" style="font-size: 12px;"></i>AI Flagged Only
                            </span>
                            @if($status === 'flagged')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $status === 'accepted' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectAnswerFilter('status', 'accepted', 'Accepted Solutions Only')">
                            <span class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2" style="font-size: 12px;"></i>Accepted Solutions Only
                            </span>
                            @if($status === 'accepted')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        @if($search || $status)
            <div class="col-12 pt-1 d-flex align-items-center gap-2 flex-wrap">
                <span class="small text-muted">Active filters:</span>
                @if($search)
                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small fw-normal">
                        Query: "{{ $search }}"
                    </span>
                @endif
                @if($status)
                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small fw-normal">
                        Status: {{ $currentStatusLabel }}
                    </span>
                @endif
                <a href="{{ route('admin.answers.index') }}" class="btn btn-link btn-sm text-danger text-decoration-none p-0 ms-2 small">
                    <i class="bi bi-x me-0.5"></i>Clear All
                </a>
            </div>
        @endif
    </form>
</div>

<!-- Realtime Answers Results -->
<div id="dg-realtime-results-container" class="dg-realtime-results-wrapper">
    <div class="dg-card overflow-hidden">
        <div class="dash-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="dash-card-icon green"><i class="bi bi-chat-left-text-fill"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Answers & Solutions</h5>
            </div>
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                {{ $answers->total() }} Total
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle small mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="min-width: 250px;">Answer Excerpt</th>
                        <th style="min-width: 210px;">Question</th>
                        <th style="min-width: 170px;">Author</th>
                        <th style="min-width: 110px;">Score</th>
                        <th style="min-width: 120px;">Status</th>
                        <th style="min-width: 120px;">Date</th>
                        <th class="text-end pe-4" style="min-width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($answers as $ans)
                        <tr>
                            <!-- Answer Excerpt -->
                            <td class="ps-4">
                                <a href="{{ route('admin.answers.show', $ans) }}" class="fw-semibold text-decoration-none d-block text-truncate" style="color: var(--admin-text-primary); max-width: 280px;" title="{{ strip_tags($ans->answer) }}">
                                    {{ Str::limit(strip_tags($ans->answer), 85) }}
                                </a>
                            </td>

                            <!-- Parent Question -->
                            <td>
                                @if($ans->question)
                                    <a href="{{ route('admin.questions.show', $ans->question) }}" class="fw-medium text-truncate d-block text-decoration-none" style="color: var(--admin-text-primary); max-width: 210px;" title="{{ $ans->question->title }}">
                                        {{ $ans->question->title }}
                                    </a>
                                @else
                                    <span class="text-muted fst-italic">Question deleted</span>
                                @endif
                            </td>

                            <!-- Author with clean spacing -->
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($ans->user && $ans->user->profile_image && $ans->user->profile_image !== 'default_profile.png')
                                        <img src="{{ asset('profiles/' . $ans->user->profile_image) }}" class="rounded-circle object-fit-cover flex-shrink-0 me-3" width="28" height="28" alt="avatar" style="margin-right: 12px !important;">
                                    @else
                                        <div class="user-avatar-tiny flex-shrink-0 me-3" style="width: 28px; height: 28px; font-size: 11px; margin-right: 12px !important;">
                                            {{ strtoupper(substr($ans->user->user_name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif
                                    @if($ans->user)
                                        <a href="{{ route('admin.users.show', $ans->user) }}" class="fw-semibold text-truncate text-decoration-none" style="color: var(--admin-text-primary); max-width: 130px;" title="{{ $ans->user->user_name }}">
                                            {{ $ans->user->user_name }}
                                        </a>
                                    @else
                                        <span class="text-muted fst-italic">Unknown</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Score -->
                            <td>
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 11px;">
                                    <i class="bi bi-heart-fill text-danger me-1"></i>{{ $ans->vote_score }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td>
                                @if($ans->is_accepted)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Accepted
                                    </span>
                                @elseif($ans->is_flagged)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                        <i class="bi bi-flag-fill me-1"></i>Flagged
                                    </span>
                                @else
                                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 10.5px;">
                                        Standard
                                    </span>
                                @endif
                            </td>

                            <!-- Date -->
                            <td>
                                <span class="text-muted" style="font-size: 12px;">
                                    {{ $ans->created_at->format('M d, Y') }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-1.5">
                                    <a href="{{ route('admin.answers.show', $ans) }}" class="action-btn-sm" title="Review answer details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.answers.destroy', $ans) }}" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete this answer? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-danger);" title="Delete Answer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="stat-icon-wrap green mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>
                                <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">No Answers Found</h6>
                                <p class="small text-muted mb-3">No answers matched your search criteria or active filters.</p>
                                @if($search || $status)
                                    <a href="{{ route('admin.answers.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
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
        {{ $answers->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectAnswerFilter(type, value, label) {
    const input = document.getElementById('input-filter-' + type);
    const labelEl = document.getElementById('label-' + type);
    const form = document.getElementById('dg-answers-filter-form');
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
