@extends('layouts.admin')

@section('title', 'Review Question - DiscussHub Admin')

@push('styles')
<style>
.btn-review-back {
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
    gap: 8px;
    text-decoration: none;
    box-shadow: var(--admin-shadow);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-review-back i {
    transition: transform 0.2s ease;
}

.btn-review-back:hover {
    border-color: var(--admin-primary);
    color: var(--admin-primary);
    background: var(--admin-primary-light);
    transform: translateY(-1px);
}

.btn-review-back:hover i {
    transform: translateX(-2px);
}

.btn-review-site {
    height: 38px;
    padding: 0 16px;
    border-radius: 12px;
    background: rgba(37, 99, 235, 0.08);
    border: 1px solid rgba(37, 99, 235, 0.24);
    color: var(--admin-primary);
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-review-site:hover {
    background: var(--admin-primary);
    border-color: var(--admin-primary);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    transform: translateY(-1px);
}

.btn-review-delete {
    height: 38px;
    padding: 0 18px;
    border-radius: 12px;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    border: none;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(220, 38, 38, 0.28);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-review-delete:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    box-shadow: 0 6px 18px rgba(220, 38, 38, 0.4);
    transform: translateY(-1px);
    color: #ffffff;
}

.btn-review-delete:active {
    transform: translateY(0);
}
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">Question Review</h2>
        <p class="small text-muted mb-0 mt-1">
            Asked by <strong style="color: var(--admin-text-primary);">{{ $question->user->user_name ?? 'Unknown' }}</strong> · {{ $question->created_at->format('M d, Y H:i') }}
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route('questions.show', [$question->id, $question->slug]) }}" target="_blank" class="btn-review-site">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>View on Site</span>
        </a>
        <a href="{{ route('admin.questions.index') }}" class="btn-review-back">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Questions</span>
        </a>
    </div>
</div>

<!-- Question Content Card -->
<div class="dg-card overflow-hidden mb-4">
    <div class="dash-card-header">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="dash-card-icon blue"><i class="bi bi-question-circle"></i></div>
            <h5 class="fw-bold mb-0 me-1" style="font-size: 15px; color: var(--admin-text-primary);">Question Details</h5>
            <span class="topic-pill">{{ $question->category->name ?? 'Uncategorized' }}</span>
            @if($question->is_pinned)
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                    <i class="bi bi-pin-angle-fill me-1"></i>Pinned
                </span>
            @endif
            @if($question->is_flagged)
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                    <i class="bi bi-robot me-1"></i>AI Moderation Flagged
                </span>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2 text-muted small">
            <div class="user-avatar-tiny">
                {{ strtoupper(substr($question->user->user_name ?? 'U', 0, 1)) }}
            </div>
            <strong style="color: var(--admin-text-primary);">{{ $question->user->user_name ?? 'Unknown' }}</strong>
        </div>
    </div>

    <div class="p-4">
        <h4 class="fw-bold mb-3" style="color: var(--admin-text-primary); line-height: 1.35;">{{ $question->title }}</h4>

        <div class="p-3 p-md-4 rounded-3 mb-3" style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-secondary); font-size: 14px; line-height: 1.7;">
            {!! nl2br(e($question->description)) !!}
        </div>

        @if($question->tags->isNotEmpty())
            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                @foreach($question->tags as $tag)
                    <span class="topic-pill">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        <div class="d-flex align-items-center justify-content-between pt-3 flex-wrap gap-2" style="border-top: 1px solid var(--admin-border);">
            <div class="d-flex align-items-center gap-3 small text-muted flex-wrap">
                <span><i class="bi bi-clock me-1"></i>Asked {{ $question->created_at->format('M d, Y H:i') }}</span>
                <span><i class="bi bi-hand-thumbs-up me-1"></i>{{ number_format($question->vote_score) }} likes</span>
                <span><i class="bi bi-eye me-1"></i>{{ number_format($question->view_count) }} views</span>
            </div>

            <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" class="m-0" onsubmit="return confirm('Permanently delete this question?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-review-delete">
                    <i class="bi bi-trash"></i>
                    <span>Delete Question</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Answers Section Card -->
<div class="dg-card overflow-hidden">
    <div class="dash-card-header">
        <div class="d-flex align-items-center gap-2">
            <div class="dash-card-icon indigo"><i class="bi bi-chat-dots"></i></div>
            <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Answers</h5>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-semibold" style="font-size: 11px;">
            {{ number_format($question->answers->count()) }} Total
        </span>
    </div>

    <div class="p-3 p-md-4">
        @if($question->answers->isNotEmpty())
            <div class="d-flex flex-column gap-3">
                @foreach($question->answers as $ans)
                    <div class="p-3 p-md-4 rounded-3" style="background: var(--admin-canvas-bg); border: 1px solid {{ $ans->is_accepted ? 'rgba(22, 163, 74, 0.35)' : 'var(--admin-border)' }};">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar-tiny">
                                    {{ strtoupper(substr($ans->user->user_name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <span class="fw-bold small" style="color: var(--admin-text-primary);">{{ $ans->user->user_name ?? 'Unknown' }}</span>
                                    <span class="text-muted small ms-1">· {{ $ans->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                @if($ans->is_accepted)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Accepted Solution
                                    </span>
                                @endif
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-hand-thumbs-up me-1"></i>{{ number_format($ans->vote_score) }} likes
                                </span>
                                <form action="{{ route('admin.answers.destroy', $ans) }}" method="POST" class="m-0" onsubmit="return confirm('Delete this answer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mod-action-btn remove" style="height: 28px; padding: 0 10px; font-size: 11.5px;" title="Delete Answer">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="small" style="color: var(--admin-text-secondary); line-height: 1.65;">
                            {!! nl2br(e($ans->answer)) !!}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 text-muted small">
                <i class="bi bi-chat-dots fs-2 d-block mb-2 opacity-50"></i>
                No answers posted for this question yet.
            </div>
        @endif
    </div>
</div>
@endsection
