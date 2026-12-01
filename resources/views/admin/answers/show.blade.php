@extends('layouts.admin')

@section('title', 'Review Answer - DiscussHub Admin')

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
    justify-content: center;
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

.btn-review-back:hover i.bi-arrow-left {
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
    justify-content: center;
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
    height: 36px;
    padding: 0 16px;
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

.btn-review-delete:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    box-shadow: 0 6px 18px rgba(220, 38, 38, 0.4);
    transform: translateY(-1px);
    color: #ffffff;
}

.btn-review-delete:active {
    transform: translateY(0);
}

.answer-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 0;
    border-bottom: 1px solid var(--admin-border);
    font-size: 13px;
}

.answer-meta-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">Answer Review</h2>
        <p class="small text-muted mb-0 mt-1">
            Posted by
            @if($answer->user)
                <a href="{{ route('admin.users.show', $answer->user) }}" class="text-primary fw-semibold text-decoration-none">{{ $answer->user->user_name }}</a>
            @else
                <strong style="color: var(--admin-text-primary);">Unknown</strong>
            @endif
            · {{ $answer->created_at->format('M d, Y H:i') }}
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        @if($answer->question)
            <a href="{{ route('questions.show', [$answer->question->id, $answer->question->slug]) }}#answer-{{ $answer->id }}"
                target="_blank" class="btn-review-site">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>View on Site</span>
            </a>
        @endif
        <a href="{{ route('admin.answers.index') }}" class="btn-review-back">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Answers</span>
        </a>
    </div>
</div>

<div class="row g-4 align-items-start">
    <!-- Left Column: Answer Content & Parent Question -->
    <div class="col-lg-8">
        <!-- Answer Content Card -->
        <div class="dg-card overflow-hidden mb-4">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="dash-card-icon blue"><i class="bi bi-chat-left-text"></i></div>
                    <h5 class="fw-bold mb-0 me-1" style="font-size: 15px; color: var(--admin-text-primary);">Answer Content</h5>

                    @if($answer->is_accepted)
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                            <i class="bi bi-check-circle-fill me-1"></i>Accepted Solution
                        </span>
                    @elseif($answer->is_flagged)
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                            <i class="bi bi-robot me-1"></i>AI Flagged
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                            <i class="bi bi-chat-dots me-1"></i>Standard Answer
                        </span>
                    @endif
                </div>

                <form action="{{ route('admin.answers.destroy', $answer) }}" method="POST" class="m-0"
                    onsubmit="return confirm('Permanently delete this answer? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-review-delete">
                        <i class="bi bi-trash"></i>
                        <span>Delete Answer</span>
                    </button>
                </form>
            </div>

            <div class="p-4">
                <div class="p-3 p-md-4 rounded-3 mb-3" style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-secondary); white-space: pre-wrap; line-height: 1.75; font-size: 14px;">{{ strip_tags($answer->answer) }}</div>

                <div class="d-flex align-items-center gap-3 small text-muted flex-wrap">
                    <span><i class="bi bi-hand-thumbs-up me-1"></i>{{ number_format($answer->vote_score) }} likes</span>
                    <span><i class="bi bi-clock me-1"></i>Posted {{ $answer->created_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Parent Question Card -->
        <div class="dg-card overflow-hidden">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="dash-card-icon indigo"><i class="bi bi-patch-question"></i></div>
                    <h5 class="fw-bold mb-0 me-1" style="font-size: 15px; color: var(--admin-text-primary);">Parent Question</h5>
                    @if($answer->question)
                        <span class="topic-pill">{{ $answer->question->category->name ?? 'Uncategorized' }}</span>
                        @if($answer->question->is_answered)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                <i class="bi bi-check-circle-fill me-1"></i>Solved
                            </span>
                        @endif
                        @if($answer->question->is_pinned)
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                <i class="bi bi-pin-angle-fill me-1"></i>Pinned
                            </span>
                        @endif
                        @if($answer->question->is_flagged)
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                <i class="bi bi-flag-fill me-1"></i>Flagged
                            </span>
                        @endif
                    @endif
                </div>

                @if($answer->question)
                    <a href="{{ route('admin.questions.show', $answer->question) }}" class="dash-card-link">
                        <span>View in Admin</span> <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="p-4">
                @if($answer->question)
                    <h5 class="fw-bold mb-2" style="line-height: 1.4;">
                        <a href="{{ route('admin.questions.show', $answer->question) }}" class="text-decoration-none" style="color: var(--admin-text-primary);">
                            {{ $answer->question->title }}
                        </a>
                    </h5>

                    @if($answer->question->description)
                        <div class="p-3 rounded-3 mb-3 small" style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-secondary); line-height: 1.65;">
                            {{ Str::limit(strip_tags($answer->question->description), 220) }}
                        </div>
                    @endif

                    @if($answer->question->tags->count())
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($answer->question->tags as $tag)
                                <span class="topic-pill">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="d-flex align-items-center gap-3 small text-muted flex-wrap pt-3" style="border-top: 1px solid var(--admin-border);">
                        <span>
                            <i class="bi bi-person me-1"></i>Asked by
                            @if($answer->question->user)
                                <a href="{{ route('admin.users.show', $answer->question->user) }}" class="text-primary text-decoration-none fw-semibold">
                                    {{ $answer->question->user->user_name }}
                                </a>
                            @else
                                <strong>Unknown</strong>
                            @endif
                        </span>
                        <span><i class="bi bi-hand-thumbs-up me-1"></i>{{ number_format($answer->question->vote_score) }} likes</span>
                        <span><i class="bi bi-eye me-1"></i>{{ number_format($answer->question->view_count) }} views</span>
                        <span><i class="bi bi-chat-dots me-1"></i>{{ number_format($answer->question->answer_count) }} answers</span>
                        <span><i class="bi bi-clock me-1"></i>{{ $answer->question->created_at->format('M d, Y') }}</span>
                    </div>
                @else
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-patch-question fs-3 d-block mb-2 opacity-50"></i>
                        Parent question is no longer available.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4">
        <!-- Author Card -->
        @if($answer->user)
            <div class="dg-card overflow-hidden mb-4">
                <div class="dash-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="dash-card-icon blue"><i class="bi bi-person"></i></div>
                        <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Author</h5>
                    </div>
                    <span class="topic-pill">{{ ucfirst($answer->user->level ?? 'Newcomer') }}</span>
                </div>

                <div class="p-4">
                    <div class="d-flex align-items-center gap-3 mb-3 pb-3" style="border-bottom: 1px solid var(--admin-border);">
                        @if($answer->user->profile_image && $answer->user->profile_image !== 'default_profile.png')
                            <img src="{{ asset('profiles/' . $answer->user->profile_image) }}"
                                class="rounded-circle object-fit-cover" width="48" height="48" alt="{{ $answer->user->user_name }}">
                        @else
                            <div class="user-avatar-tiny" style="width: 48px; height: 48px; font-size: 1.1rem;">
                                {{ strtoupper(substr($answer->user->user_name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate" style="color: var(--admin-text-primary);">{{ $answer->user->user_name }}</div>
                            <div class="small text-muted text-truncate">{{ $answer->user->email }}</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="answer-meta-row">
                            <span style="color: var(--admin-text-secondary);">Reputation</span>
                            <strong style="color: var(--admin-text-primary);">{{ number_format($answer->user->reputation) }}</strong>
                        </div>
                        <div class="answer-meta-row">
                            <span style="color: var(--admin-text-secondary);">Total Answers</span>
                            <strong style="color: var(--admin-text-primary);">{{ number_format($answer->user->answers()->count()) }}</strong>
                        </div>
                        <div class="answer-meta-row">
                            <span style="color: var(--admin-text-secondary);">Accepted Answers</span>
                            <strong style="color: var(--admin-text-primary);">{{ number_format($answer->user->answers()->where('is_accepted', true)->count()) }}</strong>
                        </div>
                        <div class="answer-meta-row">
                            <span style="color: var(--admin-text-secondary);">Member Since</span>
                            <strong style="color: var(--admin-text-primary);">{{ $answer->user->created_at->format('M Y') }}</strong>
                        </div>
                    </div>

                    <a href="{{ route('admin.users.show', $answer->user) }}" class="btn-review-back w-100">
                        <i class="bi bi-person"></i>
                        <span>View User Profile</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Answer Meta Card -->
        <div class="dg-card overflow-hidden">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon indigo"><i class="bi bi-info-circle"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Answer Details</h5>
                </div>
            </div>

            <div class="p-4 pt-3">
                <div class="answer-meta-row">
                    <span style="color: var(--admin-text-secondary);">Posted</span>
                    <strong style="color: var(--admin-text-primary);">{{ $answer->created_at->diffForHumans() }}</strong>
                </div>
                <div class="answer-meta-row">
                    <span style="color: var(--admin-text-secondary);">Last Updated</span>
                    <strong style="color: var(--admin-text-primary);">{{ $answer->updated_at->diffForHumans() }}</strong>
                </div>
                <div class="answer-meta-row">
                    <span style="color: var(--admin-text-secondary);">Likes</span>
                    <strong style="color: var(--admin-text-primary);">
                        <i class="bi bi-hand-thumbs-up text-primary me-1"></i>{{ number_format($answer->vote_score) }}
                    </strong>
                </div>
                <div class="answer-meta-row">
                    <span style="color: var(--admin-text-secondary);">Accepted</span>
                    <span class="badge rounded-pill px-2.5 py-1 fw-semibold {{ $answer->is_accepted ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}" style="font-size: 11px;">
                        {{ $answer->is_accepted ? 'Yes' : 'No' }}
                    </span>
                </div>
                <div class="answer-meta-row">
                    <span style="color: var(--admin-text-secondary);">AI Flagged</span>
                    <span class="badge rounded-pill px-2.5 py-1 fw-semibold {{ $answer->is_flagged ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}" style="font-size: 11px;">
                        {{ $answer->is_flagged ? 'Yes' : 'No' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
