@extends('layouts.admin')

@section('title', 'Manage Categories - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
            Category Management
        </h2>
        <p class="small text-muted mb-0 mt-1">
            Manage discussion classifications and their settings.
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 d-inline-flex align-items-center shadow-sm">
            <i class="bi bi-plus-lg me-1.5"></i>
            <span>Add Category</span>
        </a>
    </div>
</div>

<!-- Filters Bar with Custom Site Dropdown Design (Matching Explore Discussions) -->
<div class="dg-card p-3 mb-4">
    <form action="{{ route('admin.categories.index') }}" method="GET" class="row g-2 align-items-center dg-realtime-search-form" id="dg-categories-filter-form">
        <!-- Hidden input to synchronize custom dropdown state -->
        <input type="hidden" name="sort" id="input-filter-sort" value="{{ $sort ?? 'discussions_desc' }}">

        <!-- Search Bar: Unified Single-Unit Design -->
        <div class="col-md-7 col-lg-8">
            <div class="dg-search-bar-unified">
                <i class="bi bi-search search-icon"></i>
                <input type="text"
                       name="q"
                       class="search-input dg-realtime-input"
                       placeholder="Search categories by name, slug, or description..."
                       value="{{ $search ?? '' }}"
                       autocomplete="off">
                @if(!empty($search))
                    <a href="{{ route('admin.categories.index', request()->except('q')) }}" class="text-muted text-decoration-none small ms-1" title="Clear search">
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
                        'discussions_desc' => 'Most Discussions',
                        'discussions_asc'  => 'Fewest Discussions',
                        'name_asc'         => 'Name (A to Z)',
                        'name_desc'        => 'Name (Z to A)',
                    ];
                    $currentSort = $sort ?? 'discussions_desc';
                    $currentSortLabel = $sortLabels[$currentSort] ?? 'Most Discussions';
                @endphp
                <button class="dg-custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="dropdown-sort-btn">
                    <span class="dropdown-btn-label">
                        <span id="label-sort" class="text-truncate">{{ $currentSortLabel }}</span>
                    </span>
                    <i class="bi bi-chevron-down dropdown-chevron"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dg-custom-dropdown-menu shadow-sm" aria-labelledby="dropdown-sort-btn">
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentSort === 'discussions_desc' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectCategoryFilter('sort', 'discussions_desc', 'Most Discussions')">
                            <span>Most Discussions</span>
                            @if($currentSort === 'discussions_desc')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentSort === 'discussions_asc' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectCategoryFilter('sort', 'discussions_asc', 'Fewest Discussions')">
                            <span>Fewest Discussions</span>
                            @if($currentSort === 'discussions_asc')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentSort === 'name_asc' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectCategoryFilter('sort', 'name_asc', 'Name (A to Z)')">
                            <span>Name (A to Z)</span>
                            @if($currentSort === 'name_asc')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ $currentSort === 'name_desc' ? 'active' : '' }}"
                           href="javascript:void(0)"
                           onclick="selectCategoryFilter('sort', 'name_desc', 'Name (Z to A)')">
                            <span>Name (Z to A)</span>
                            @if($currentSort === 'name_desc')
                                <i class="bi bi-check2 check-icon"></i>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        @if(!empty($search) || (!empty($sort) && $sort !== 'discussions_desc'))
            <div class="col-12 pt-1 d-flex align-items-center gap-2 flex-wrap">
                <span class="small text-muted">Active filters:</span>
                @if(!empty($search))
                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small fw-normal">
                        Query: "{{ $search }}"
                    </span>
                @endif
                @if(!empty($sort) && $sort !== 'discussions_desc')
                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small fw-normal">
                        Sort: {{ $currentSortLabel }}
                    </span>
                @endif
                <a href="{{ route('admin.categories.index') }}" class="btn btn-link btn-sm text-danger text-decoration-none p-0 ms-2 small">
                    <i class="bi bi-x me-0.5"></i>Clear All
                </a>
            </div>
        @endif
    </form>
</div>

<!-- Realtime Categories Results -->
<div id="dg-realtime-results-container" class="dg-realtime-results-wrapper">
    <div class="dg-card overflow-hidden">
        <div class="dash-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="dash-card-icon blue"><i class="bi bi-grid-fill"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Configured Categories</h5>
            </div>
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                {{ $categories->count() }} Total
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle small mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="min-width: 190px;">Category</th>
                        <th style="min-width: 150px;">Slug</th>
                        <th style="min-width: 260px;">Description</th>
                        <th class="text-center" style="min-width: 130px;">Discussions</th>
                        <th class="text-end pe-4" style="min-width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <!-- Category Name -->
                            <td class="ps-4">
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="fw-semibold text-decoration-none d-block text-truncate" style="color: var(--admin-text-primary); max-width: 220px;" title="{{ $cat->name }}">
                                    {{ $cat->name }}
                                </a>
                            </td>

                            <!-- Slug -->
                            <td>
                                <span class="badge bg-light text-secondary border font-monospace px-2 py-1" style="font-size: 11px; font-weight: 500;">
                                    {{ $cat->slug }}
                                </span>
                            </td>

                            <!-- Description -->
                            <td>
                                <span class="text-secondary text-truncate d-block" style="max-width: 280px; font-size: 12.5px;" title="{{ $cat->description }}">
                                    {{ $cat->description ?: '—' }}
                                </span>
                            </td>

                            <!-- Discussions Count -->
                            <td class="text-center">
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-medium" style="font-size: 11px;">
                                    <i class="bi bi-chat-dots text-primary me-1"></i>{{ $cat->questions_count }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-1.5">
                                    <a href="{{ route('admin.categories.edit', $cat) }}" class="action-btn-sm" title="Edit category">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete category \'{{ $cat->name }}\'? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn-sm border-0" style="color: var(--admin-danger);" title="Delete category" {{ $cat->questions_count > 0 ? 'disabled' : '' }}>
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
                                    <i class="bi bi-folder-x"></i>
                                </div>
                                <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary);">No Categories Found</h6>
                                <p class="small text-muted mb-3">No categories match your search or filter criteria.</p>
                                @if(!empty($search) || (!empty($sort) && $sort !== 'discussions_desc'))
                                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset All Filters
                                    </a>
                                @else
                                    <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-none">
                                        <i class="bi bi-plus-lg me-1"></i>Create First Category
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->count() > 0)
            <div class="p-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2 text-muted small">
                <span>Showing {{ $categories->count() }} {{ Str::plural('category', $categories->count()) }}</span>
                <span>Sorted by {{ $currentSortLabel }}</span>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectCategoryFilter(type, value, label) {
    const input = document.getElementById('input-filter-' + type);
    const labelEl = document.getElementById('label-' + type);
    const form = document.getElementById('dg-categories-filter-form');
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
