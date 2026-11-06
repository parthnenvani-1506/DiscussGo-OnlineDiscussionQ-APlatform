@extends('layouts.admin')

@section('title', 'Manage Tags & Merging - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
        Tags Management & Merging
    </h2>
    <p class="small text-muted mb-0 mt-1">
        {{ $tags->total() }} tags created across questions
    </p>
</div>

<!-- Quick Action Panels: Create & Merge -->
<div class="row g-4 mb-4">
    <!-- Quick Create Tag -->
    <div class="col-lg-6">
        <div class="dg-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="dash-card-icon blue"><i class="bi bi-tag-fill"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Create New Tag</h5>
            </div>
            <p class="text-secondary small mb-3">Add a new taxonomy keyword for organizing technical questions.</p>
            <form action="{{ route('admin.tags.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold" style="color: var(--admin-text-primary);">Tag Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0 fw-semibold" style="border-radius: 8px 0 0 8px;">#</span>
                        <input type="text" name="name" class="form-control form-control-dg border-start-0 ps-1" placeholder="e.g. docker, laravel, python" style="border-radius: 0 8px 8px 0;" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold" style="color: var(--admin-text-primary);">Description (Optional)</label>
                    <input type="text" name="description" class="form-control form-control-dg" placeholder="Brief technical topic summary...">
                </div>
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm fw-semibold d-inline-flex align-items-center">
                    <i class="bi bi-plus-lg me-2"></i>
                    <span>Add Tag</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Tag Merging Tool with Custom Site Dropdowns -->
    <div class="col-lg-6">
        <div class="dg-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="dash-card-icon blue"><i class="bi bi-bezier2"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Merge Duplicate Tags</h5>
            </div>
            <p class="text-secondary small mb-3">Reassigns all questions from Source Tag to Target Tag and safely deletes the Source Tag.</p>
            <form action="{{ route('admin.tags.merge') }}" method="POST" id="merge-tags-form">
                @csrf
                <input type="hidden" name="source_tag_id" id="input-source-tag" required>
                <input type="hidden" name="target_tag_id" id="input-target-tag" required>

                <!-- Source Tag -->
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-1.5">
                        <label class="form-label small fw-semibold mb-0" style="color: var(--admin-text-primary);">Source Tag</label>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0.5 fw-bold" style="font-size: 10px; letter-spacing: 0.3px;">WILL BE DELETED</span>
                    </div>
                    <div class="dropdown">
                        <button class="dg-custom-dropdown-btn w-100 justify-content-between text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-source-btn">
                            <span class="dropdown-btn-label">
                                <span id="label-source-tag" class="text-truncate text-muted">Choose Source Tag...</span>
                            </span>
                            <i class="bi bi-chevron-down dropdown-chevron"></i>
                        </button>
                        <ul class="dropdown-menu dg-custom-dropdown-menu w-100 shadow-sm" aria-labelledby="dropdown-source-btn" style="max-height: 260px; overflow-y: auto;">
                            <li class="p-2 border-bottom">
                                <input type="text" class="form-control form-control-sm dg-tag-search-input" placeholder="Filter tags..." style="font-size: 12px;" onclick="event.stopPropagation();">
                            </li>
                            @foreach($allTags as $t)
                                <li class="dg-tag-item">
                                    <a class="dropdown-item d-flex align-items-center justify-content-between"
                                       href="javascript:void(0)"
                                       onclick="selectMergeTag('source', '{{ $t->id }}', '#{{ $t->name }} ({{ $t->usage_count }})')">
                                        <span class="fw-medium">#{{ $t->name }}</span>
                                        <span class="badge bg-light text-secondary border rounded-pill px-2 py-0.5" style="font-size: 10px;">{{ $t->usage_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Target Tag -->
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-1.5">
                        <label class="form-label small fw-semibold mb-0" style="color: var(--admin-text-primary);">Target Tag</label>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5 fw-bold" style="font-size: 10px; letter-spacing: 0.3px;">WILL BE KEPT</span>
                    </div>
                    <div class="dropdown">
                        <button class="dg-custom-dropdown-btn w-100 justify-content-between text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-target-btn">
                            <span class="dropdown-btn-label">
                                <span id="label-target-tag" class="text-truncate text-muted">Choose Target Tag...</span>
                            </span>
                            <i class="bi bi-chevron-down dropdown-chevron"></i>
                        </button>
                        <ul class="dropdown-menu dg-custom-dropdown-menu w-100 shadow-sm" aria-labelledby="dropdown-target-btn" style="max-height: 260px; overflow-y: auto;">
                            <li class="p-2 border-bottom">
                                <input type="text" class="form-control form-control-sm dg-tag-search-input" placeholder="Filter tags..." style="font-size: 12px;" onclick="event.stopPropagation();">
                            </li>
                            @foreach($allTags as $t)
                                <li class="dg-tag-item">
                                    <a class="dropdown-item d-flex align-items-center justify-content-between"
                                       href="javascript:void(0)"
                                       onclick="selectMergeTag('target', '{{ $t->id }}', '#{{ $t->name }} ({{ $t->usage_count }})')">
                                        <span class="fw-medium">#{{ $t->name }}</span>
                                        <span class="badge bg-light text-secondary border rounded-pill px-2 py-0.5" style="font-size: 10px;">{{ $t->usage_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm fw-semibold d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left-right me-2"></i>
                    <span>Execute Merge</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Filters Bar with Custom Site Dropdown Design (Matching Explore Discussions) -->
<div class="dg-card p-3 mb-4">
    <form action="{{ route('admin.tags.index') }}" method="GET" class="row g-2 align-items-center dg-realtime-search-form" id="dg-tags-filter-form">
        <!-- Hidden input to synchronize custom dropdown state -->
        <input type="hidden" name="sort" id="input-filter-sort" value="{{ $sort ?? 'usage_desc' }}">

        <!-- Search Bar: Unified Single-Unit Design -->
        <div class="col-md-7 col-lg-8">
            <div class="dg-search-bar-unified">
                <i class="bi bi-search search-icon"></i>
                <input type="text"
                       name="q"
                       class="search-input dg-realtime-input"
                       placeholder="Search tags by name or description..."
                       value="{{ $search ?? '' }}"
                       autocomplete="off">
                @if(!empty($search))
                    <a href="{{ route('admin.tags.index', request()->except('q')) }}" class="text-muted text-decoration-none small ms-1" title="Clear search">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Sort Filter Custom Dropdown -->
        <div class="col-md-5 col-lg-4">
            <div class="dropdown">
                @php
                    $sortLabels = [
                        'usage_desc' => 'Most Questions (Default)',
                        'usage_asc'  => 'Least Questions',
                        'name_asc'   => 'Name (A to Z)',
                        'name_desc'  => 'Name (Z to A)',
                    ];
                    $currentSort = $sort ?? 'usage_desc';
                    $currentSortLabel = $sortLabels[$currentSort] ?? 'Most Questions (Default)';
                @endphp
                <button class="dg-custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-sort-btn">
                    <span class="dropdown-btn-label">
                        <span id="label-sort" class="text-truncate">{{ $currentSortLabel }}</span>
                    </span>
                    <i class="bi bi-chevron-down dropdown-chevron"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dg-custom-dropdown-menu shadow-sm" aria-labelledby="dropdown-sort-btn">
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentSort === 'usage_desc' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectTagFilter('sort', 'usage_desc', 'Most Questions (Default)')">
                            <span>Most Questions (Default)</span>
                            @if($currentSort === 'usage_desc')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentSort === 'usage_asc' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectTagFilter('sort', 'usage_asc', 'Least Questions')">
                            <span>Least Questions</span>
                            @if($currentSort === 'usage_asc')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentSort === 'name_asc' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectTagFilter('sort', 'name_asc', 'Name (A to Z)')">
                            <span>Name (A to Z)</span>
                            @if($currentSort === 'name_asc')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentSort === 'name_desc' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectTagFilter('sort', 'name_desc', 'Name (Z to A)')">
                            <span>Name (Z to A)</span>
                            @if($currentSort === 'name_desc')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        @if(!empty($search) || (!empty($sort) && $sort !== 'usage_desc'))
            <div class="col-12 pt-1 d-flex align-items-center gap-2 flex-wrap">
                <span class="small text-muted">Active filters:</span>
                @if(!empty($search))
                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small fw-normal">
                        Query: "{{ $search }}"
                    </span>
                @endif
                @if(!empty($sort) && $sort !== 'usage_desc')
                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small fw-normal">
                        Sort: {{ $currentSortLabel }}
                    </span>
                @endif
                <a href="{{ route('admin.tags.index') }}" class="btn btn-link btn-sm text-danger text-decoration-none p-0 ms-2 small">
                    <i class="bi bi-x me-0.5"></i>Clear All
                </a>
            </div>
        @endif
    </form>
</div>

<!-- Tags Table -->
<div id="dg-realtime-results-container" class="dg-realtime-results-wrapper">
    <div class="dg-card overflow-hidden">
        <div class="dash-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="dash-card-icon blue"><i class="bi bi-tags-fill"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Configured Tags</h5>
            </div>
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                {{ $tags->total() }} Total
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle small mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="min-width: 180px;">Tag Name</th>
                        <th style="min-width: 150px;">Slug</th>
                        <th style="min-width: 260px;">Description</th>
                        <th class="text-center" style="min-width: 140px;">Usage Count</th>
                        <th class="text-end pe-4" style="min-width: 100px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tags as $tag)
                        <tr>
                            <!-- Tag Name Badge -->
                            <td class="ps-4">
                                <a href="{{ route('tags.show', $tag->slug) }}" target="_blank" class="tag-badge text-decoration-none" title="View #{{ $tag->name }} questions">
                                    <span class="tag-hash">#</span>{{ $tag->name }}
                                </a>
                            </td>

                            <!-- Slug -->
                            <td>
                                <span class="badge bg-light text-secondary border font-monospace px-2 py-1" style="font-size: 11px; font-weight: 500;">
                                    {{ $tag->slug }}
                                </span>
                            </td>

                            <!-- Description -->
                            <td>
                                <span class="text-secondary text-truncate d-block" style="max-width: 280px; font-size: 12.5px;" title="{{ $tag->description }}">
                                    {{ $tag->description ?: '—' }}
                                </span>
                            </td>

                            <!-- Usage Count -->
                            <td class="text-center">
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 11px;">
                                    <i class="bi bi-patch-question text-primary me-1"></i>{{ $tag->usage_count }} {{ Str::plural('question', $tag->usage_count) }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-4">
                                <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete tag \'#{{ $tag->name }}\'? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-danger);" title="Delete Tag">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="stat-icon-wrap blue mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                                    <i class="bi bi-tags"></i>
                                </div>
                                <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">No Tags Found</h6>
                                <p class="small text-muted mb-3">No tags match your search or filter criteria.</p>
                                @if(!empty($search) || (!empty($sort) && $sort !== 'usage_desc'))
                                    <a href="{{ route('admin.tags.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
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
        {{ $tags->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedSourceTag = null;
let selectedTargetTag = null;

function selectMergeTag(role, id, label) {
    const input = document.getElementById('input-' + role + '-tag');
    const labelEl = document.getElementById('label-' + role + '-tag');
    if (input) {
        input.value = id;
    }
    if (labelEl) {
        labelEl.textContent = label;
        labelEl.classList.remove('text-muted');
        labelEl.classList.add('fw-semibold');
    }
    if (role === 'source') {
        selectedSourceTag = { id: id, label: label };
    } else {
        selectedTargetTag = { id: id, label: label };
    }
}

document.getElementById('merge-tags-form')?.addEventListener('submit', function(e) {
    const sourceInput = document.getElementById('input-source-tag');
    const targetInput = document.getElementById('input-target-tag');

    if (!sourceInput || !sourceInput.value) {
        e.preventDefault();
        alert('Please choose a Source Tag to merge.');
        return false;
    }
    if (!targetInput || !targetInput.value) {
        e.preventDefault();
        alert('Please choose a Target Tag to keep.');
        return false;
    }
    if (sourceInput.value === targetInput.value) {
        e.preventDefault();
        alert('Source and Target tags cannot be the same. Please select two different tags.');
        return false;
    }

    const sourceLabel = selectedSourceTag ? selectedSourceTag.label : 'source tag';
    const targetLabel = selectedTargetTag ? selectedTargetTag.label : 'target tag';
    if (!confirm('Are you sure you want to merge ' + sourceLabel + ' into ' + targetLabel + '?\n\nAll questions will be migrated and the source tag will be deleted permanently. This cannot be undone.')) {
        e.preventDefault();
        return false;
    }
});

// Real-time tag filter inside merge dropdowns
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('dg-tag-search-input')) {
        const query = e.target.value.toLowerCase().trim();
        const menu = e.target.closest('.dg-custom-dropdown-menu');
        if (!menu) return;
        const items = menu.querySelectorAll('.dg-tag-item');
        items.forEach(function(item) {
            const text = item.textContent.toLowerCase();
            item.style.display = text.includes(query) ? '' : 'none';
        });
    }
});

function selectTagFilter(type, value, label) {
    const input = document.getElementById('input-filter-' + type);
    const labelEl = document.getElementById('label-' + type);
    const form = document.getElementById('dg-tags-filter-form');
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
