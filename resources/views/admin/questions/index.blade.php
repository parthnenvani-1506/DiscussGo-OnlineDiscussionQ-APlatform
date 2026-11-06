@extends('layouts.admin')

@section('title', 'Manage Questions - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
        Question Management
    </h2>
    <p class="small text-muted mb-0 mt-1">
        {{ $questions->total() }} discussions on the platform
    </p>
</div>

<!-- Filters Bar with Custom Site Dropdown Design (Matching Explore Discussions) -->
<div class="dg-card p-3 mb-4">
    <form action="{{ route('admin.questions.index') }}" method="GET" class="row g-2 align-items-center dg-realtime-search-form" id="dg-questions-filter-form">
        <!-- Hidden inputs to synchronize custom dropdown states -->
        <input type="hidden" name="category" id="input-filter-category" value="{{ $categoryId }}">
        <input type="hidden" name="status" id="input-filter-status" value="{{ $status }}">

        <!-- Search Bar: Unified Single-Unit Design -->
        <div class="col-md-6 col-lg-6">
            <div class="dg-search-bar-unified">
                <i class="bi bi-search search-icon"></i>
                <input type="text"
                       name="q"
                       class="search-input dg-realtime-input"
                       placeholder="Search questions by title or keywords..."
                       value="{{ $search }}"
                       autocomplete="off">
                @if($search)
                    <a href="{{ route('admin.questions.index', request()->except('q')) }}" class="text-muted text-decoration-none small ms-1" title="Clear search">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Category Filter Custom Dropdown -->
        <div class="col-sm-6 col-md-3 col-lg-3">
            <div class="dropdown">
                @php
                    $selectedCategory = $categories->firstWhere('id', $categoryId);
                    $categoryLabel = $selectedCategory ? $selectedCategory->name : 'All Categories';
                @endphp
                <button class="dg-custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-category-btn">
                    <span class="dropdown-btn-label">
                        <span id="label-category" class="text-truncate">{{ $categoryLabel }}</span>
                    </span>
                    <i class="bi bi-chevron-down dropdown-chevron"></i>
                </button>
                <ul class="dropdown-menu dg-custom-dropdown-menu">
                    <li>
                        <a class="dropdown-item {{ empty($categoryId) ? 'active' : '' }}" href="javascript:void(0)" onclick="selectQuestionFilter('category', '', 'All Categories')">
                            <span>All Categories</span>
                            @if(empty($categoryId)) <i class="bi bi-check2 text-primary"></i> @endif
                        </a>
                    </li>
                    @foreach($categories as $cat)
                        <li>
                            <a class="dropdown-item {{ $categoryId == $cat->id ? 'active' : '' }}" href="javascript:void(0)" onclick="selectQuestionFilter('category', '{{ $cat->id }}', '{{ addslashes($cat->name) }}')">
                                <span class="text-truncate">{{ $cat->name }}</span>
                                @if($categoryId == $cat->id) <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Status Filter Custom Dropdown -->
        <div class="col-sm-6 col-md-3 col-lg-3">
            <div class="d-flex align-items-center gap-2">
                <div class="dropdown flex-grow-1">
                    @php
                        $statusLabels = [
                            '' => 'All Statuses',
                            'flagged' => '🚩 AI Flagged',
                            'pinned' => '📌 Pinned Only',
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
                            <a class="dropdown-item {{ empty($status) ? 'active' : '' }}" href="javascript:void(0)" onclick="selectQuestionFilter('status', '', 'All Statuses')">
                                <span>All Statuses</span>
                                @if(empty($status)) <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ $status === 'flagged' ? 'active' : '' }}" href="javascript:void(0)" onclick="selectQuestionFilter('status', 'flagged', '🚩 AI Flagged')">
                                <span>🚩 AI Flagged</span>
                                @if($status === 'flagged') <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ $status === 'pinned' ? 'active' : '' }}" href="javascript:void(0)" onclick="selectQuestionFilter('status', 'pinned', '📌 Pinned Only')">
                                <span>📌 Pinned Only</span>
                                @if($status === 'pinned') <i class="bi bi-check2 text-primary"></i> @endif
                            </a>
                        </li>
                    </ul>
                </div>

                @if($search || $categoryId || $status)
                    <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-secondary rounded-pill px-3 shadow-none fw-medium d-inline-flex align-items-center justify-content-center flex-shrink-0" style="height: 40px;" title="Reset Filters">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Realtime Questions Results Container -->
<div id="dg-realtime-results-container" class="dg-realtime-results-wrapper">
    <div class="dg-card overflow-hidden">
        <div class="dash-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="dash-card-icon blue"><i class="bi bi-patch-question-fill"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Questions & Discussions</h5>
            </div>
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                {{ $questions->total() }} Total
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle small mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="min-width: 250px;">Title</th>
                        <th style="min-width: 160px;">Author</th>
                        <th style="min-width: 130px;">Category</th>
                        <th style="min-width: 150px;">Score / Answers</th>
                        <th style="min-width: 120px;">Status</th>
                        <th style="min-width: 120px;">Created</th>
                        <th class="text-end pe-4" style="min-width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $q)
                        <tr>
                            <!-- Title -->
                            <td class="ps-4">
                                <a href="{{ route('admin.questions.show', $q) }}" class="fw-semibold text-decoration-none d-block text-truncate" style="color: var(--admin-text-primary); max-width: 320px;" title="{{ $q->title }}">
                                    {{ $q->title }}
                                </a>
                            </td>

                            <!-- Author -->
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($q->user->profile_image && $q->user->profile_image !== 'default_profile.png')
                                        <img src="{{ asset('profiles/' . $q->user->profile_image) }}" class="rounded-circle object-fit-cover me-2 flex-shrink-0" width="26" height="26" alt="avatar">
                                    @else
                                        <div class="user-avatar-tiny me-2 flex-shrink-0" style="width: 26px; height: 26px; font-size: 11px;">
                                            {{ strtoupper(substr($q->user->user_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <a href="{{ route('admin.users.show', $q->user) }}" class="fw-medium text-decoration-none text-truncate" style="color: var(--admin-text-primary); max-width: 120px;" title="{{ $q->user->user_name }}">
                                        {{ $q->user->user_name }}
                                    </a>
                                </div>
                            </td>

                            <!-- Category -->
                            <td>
                                <span class="topic-pill">
                                    {{ $q->category->name }}
                                </span>
                            </td>

                            <!-- Score / Answers -->
                            <td>
                                <div class="d-inline-flex align-items-center gap-1">
                                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 11px;">
                                        <i class="bi bi-heart-fill text-danger me-1"></i>{{ $q->vote_score }}
                                    </span>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 11px;">
                                        <i class="bi bi-chat-dots text-primary me-1"></i>{{ $q->answer_count }}
                                    </span>
                                </div>
                            </td>

                            <!-- Status -->
                            <td>
                                <div class="d-inline-flex align-items-center gap-1 flex-wrap">
                                    @if($q->is_pinned)
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                            <i class="bi bi-pin-angle-fill me-1"></i>Pinned
                                        </span>
                                    @endif
                                    @if($q->is_flagged)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                            <i class="bi bi-flag-fill me-1"></i>Flagged
                                        </span>
                                    @endif
                                    @if(!$q->is_pinned && !$q->is_flagged)
                                        <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 10.5px;">
                                            Normal
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Created -->
                            <td>
                                <span class="text-muted" style="font-size: 12px;">
                                    {{ $q->created_at->format('M d, Y') }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-1.5">
                                    <!-- View Details -->
                                    <a href="{{ route('admin.questions.show', $q) }}" class="action-btn-sm" title="View details">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Pin Toggle -->
                                    <form action="{{ route('admin.questions.pin', $q) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="action-btn-sm border-0" style="color: {{ $q->is_pinned ? 'var(--admin-warning)' : 'var(--admin-text-secondary)' }};" title="{{ $q->is_pinned ? 'Unpin Discussion' : 'Pin Discussion' }}">
                                            <i class="bi {{ $q->is_pinned ? 'bi-pin-angle-fill' : 'bi-pin-angle' }}"></i>
                                        </button>
                                    </form>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.questions.destroy', $q) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this question and all its answers?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-danger);" title="Delete Discussion">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="stat-icon-wrap blue mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                                    <i class="bi bi-patch-question"></i>
                                </div>
                                <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">No Questions Found</h6>
                                <p class="small text-muted mb-3">No questions matched your search or active filters.</p>
                                @if($search || $categoryId || $status)
                                    <a href="{{ route('admin.questions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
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
        {{ $questions->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectQuestionFilter(type, value, label) {
    const input = document.getElementById('input-filter-' + type);
    const labelEl = document.getElementById('label-' + type);
    const form = document.getElementById('dg-questions-filter-form');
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
