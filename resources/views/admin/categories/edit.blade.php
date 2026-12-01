@extends('layouts.admin')

@section('title', 'Edit Category - DiscussHub Admin')

@push('styles')
<style>
.btn-cat-back {
    height: 38px;
    padding: 0 16px;
    border-radius: 12px;
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-border);
    color: var(--admin-text-primary);
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
    box-shadow: var(--admin-shadow);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-cat-back i {
    transition: transform 0.2s ease;
}

.btn-cat-back:hover {
    border-color: var(--admin-primary);
    color: var(--admin-primary);
    background: var(--admin-primary-light);
    transform: translateY(-1px);
}

.btn-cat-back:hover i.bi-arrow-left {
    transform: translateX(-2px);
}

.btn-cat-save {
    height: 38px;
    padding: 0 22px;
    border-radius: 12px;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    border: none;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.32);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-cat-save:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.42);
    transform: translateY(-1px);
    color: #ffffff;
}

.btn-cat-delete {
    height: 36px;
    padding: 0 18px;
    border-radius: 12px;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    border: none;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(220, 38, 38, 0.28);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-cat-delete:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    box-shadow: 0 6px 18px rgba(220, 38, 38, 0.4);
    transform: translateY(-1px);
    color: #ffffff;
}

.cat-input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.cat-input-icon {
    position: absolute;
    left: 14px;
    color: var(--admin-text-muted);
    font-size: 15px;
    pointer-events: none;
    z-index: 3;
}

.cat-form-control {
    background: var(--admin-canvas-bg);
    border: 1px solid var(--admin-border);
    border-radius: 10px;
    padding: 9.5px 14px 9.5px 38px;
    font-size: 13.5px;
    color: var(--admin-text-primary);
    font-weight: 500;
    width: 100%;
    transition: all 0.2s ease;
}

.cat-form-control.no-icon {
    padding-left: 14px;
}

.cat-form-control:focus {
    background: var(--admin-card-bg);
    border-color: var(--admin-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    outline: none;
}
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">
        <!-- Page Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">Edit Category</h2>
                <p class="small text-muted mb-0 mt-1">
                    Updating <strong style="color: var(--admin-text-primary);">{{ $category->name }}</strong>
                </p>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="btn-cat-back">
                <i class="bi bi-arrow-left"></i>
                <span>Back to Categories</span>
            </a>
        </div>

        <!-- Category Configuration Card -->
        <div class="dg-card overflow-hidden">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon blue"><i class="bi bi-folder2-open"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Category Configuration</h5>
                </div>
                <span class="topic-pill">{{ number_format($category->questions_count ?? 0) }} Discussions</span>
            </div>

            <div class="p-4">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Category Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <div class="cat-input-group">
                            <i class="bi bi-tag cat-input-icon"></i>
                            <input type="text" name="name" id="name"
                                class="cat-form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $category->name) }}" required>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="mb-3">
                        <label for="slug" class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">Slug</label>
                        <div class="cat-input-group">
                            <i class="bi bi-link-45deg cat-input-icon"></i>
                            <input type="text" name="slug" id="slug"
                                class="cat-form-control @error('slug') is-invalid @enderror"
                                value="{{ old('slug', $category->slug) }}"
                                placeholder="e.g. web-development">
                        </div>
                        <div class="form-text small text-muted mt-1">Leave blank to auto-generate from name.</div>
                        @error('slug')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Short Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label small fw-semibold mb-1.5" style="color: var(--admin-text-primary);">Short Description</label>
                        <textarea name="description" id="description" rows="3"
                            class="cat-form-control no-icon"
                            placeholder="Describe what topics belong in this category...">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <!-- Actions Footer -->
                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3" style="border-top: 1px solid var(--admin-border);">
                        <a href="{{ route('admin.categories.index') }}" class="btn-cat-back">
                            Cancel
                        </a>
                        <button type="submit" class="btn-cat-save">
                            <i class="bi bi-check2-circle"></i>
                            <span>Update Category</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Danger Zone / Protected Notice -->
        @if($category->questions_count === 0)
            <div class="dg-card overflow-hidden mt-4" style="border-color: rgba(220, 38, 38, 0.25);">
                <div class="dash-card-header" style="border-bottom-color: rgba(220, 38, 38, 0.15);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="dash-card-icon red"><i class="bi bi-exclamation-triangle"></i></div>
                        <h5 class="fw-bold mb-0 text-danger" style="font-size: 15px;">Danger Zone</h5>
                    </div>
                </div>
                <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <p class="small mb-0" style="color: var(--admin-text-secondary);">Deleting a category is permanent and cannot be undone.</p>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="m-0"
                        onsubmit="return confirm('Permanently delete \'{{ $category->name }}\'?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-cat-delete">
                            <i class="bi bi-trash"></i>
                            <span>Delete Category</span>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="dg-card p-4 mt-4 d-flex align-items-center gap-3">
                <div class="dash-card-icon" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
                    <i class="bi bi-info-circle-fill"></i>
                </div>
                <p class="small mb-0" style="color: var(--admin-text-secondary);">
                    This category currently has <strong style="color: var(--admin-text-primary);">{{ number_format($category->questions_count) }}</strong> discussions and cannot be deleted. Reassign all questions first.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
