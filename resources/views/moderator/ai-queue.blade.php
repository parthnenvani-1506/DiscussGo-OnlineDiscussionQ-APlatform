@extends('layouts.moderator')
@section('title', 'AI Flagged Content - DiscussHub Moderator')

@push('styles')
<style>
.mod-action-btn {
    height: 34px;
    padding: 0 14px;
    border-radius: 9999px;
    font-size: 12.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    white-space: nowrap;
}

.mod-action-btn.neutral {
    background: var(--admin-card-bg);
    color: var(--admin-text-secondary);
    border: 1px solid var(--admin-border);
}

.mod-action-btn.neutral:hover {
    background: var(--admin-icon-bg);
    color: var(--admin-text-primary);
    border-color: var(--admin-border-hover);
}

.mod-action-btn.view {
    background: rgba(37, 99, 235, 0.08);
    color: var(--admin-primary);
    border: 1px solid rgba(37, 99, 235, 0.22);
}

.mod-action-btn.view:hover {
    background: var(--admin-primary);
    color: #ffffff;
    border-color: var(--admin-primary);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.22);
    transform: translateY(-1px);
}

.mod-action-btn.remove {
    background: rgba(220, 38, 38, 0.08);
    color: var(--admin-danger);
    border: 1px solid rgba(220, 38, 38, 0.24);
}

.mod-action-btn.remove:hover {
    background: var(--admin-danger);
    color: #ffffff;
    border-color: var(--admin-danger);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.24);
    transform: translateY(-1px);
}
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">AI Flagged Content</h2>
    <p class="small text-muted mb-0 mt-1">Content automatically flagged by the AI moderation system. Review each item and take action or dismiss.</p>
</div>

<!-- Quick Queue Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-sm-6">
        <div class="stat-card-pro">
            <div class="stat-icon-pro yellow">
                <i class="bi bi-question-circle-fill"></i>
            </div>
            <div class="stat-info-pro">
                <div class="label">Flagged Questions</div>
                <div class="value">{{ number_format($flaggedQuestions->total()) }}</div>
                <div class="stat-trend-pill {{ $flaggedQuestions->total() > 0 ? 'warning' : 'success' }}">
                    <i class="bi bi-{{ $flaggedQuestions->total() > 0 ? 'robot' : 'check-circle-fill' }}"></i>
                    {{ $flaggedQuestions->total() > 0 ? 'Awaiting Review' : 'All Clear' }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="stat-card-pro">
            <div class="stat-icon-pro red">
                <i class="bi bi-chat-dots-fill"></i>
            </div>
            <div class="stat-info-pro">
                <div class="label">Flagged Answers</div>
                <div class="value">{{ number_format($flaggedAnswers->total()) }}</div>
                <div class="stat-trend-pill {{ $flaggedAnswers->total() > 0 ? 'danger' : 'success' }}">
                    <i class="bi bi-{{ $flaggedAnswers->total() > 0 ? 'robot' : 'check-circle-fill' }}"></i>
                    {{ $flaggedAnswers->total() > 0 ? 'Awaiting Review' : 'All Clear' }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Flagged Questions Section -->
<div class="dg-card overflow-hidden mb-4">
    <div class="dash-card-header">
        <div class="d-flex align-items-center gap-2">
            <div class="dash-card-icon blue"><i class="bi bi-question-circle"></i></div>
            <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Flagged Questions</h5>
        </div>
        <span class="badge {{ $flaggedQuestions->total() > 0 ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-success-subtle text-success border-success-subtle' }} border rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">
            {{ number_format($flaggedQuestions->total()) }} Pending
        </span>
    </div>

    <div class="p-3 p-md-4">
        @if($flaggedQuestions->isNotEmpty())
            <div class="d-flex flex-column gap-3">
                @foreach($flaggedQuestions as $question)
                    <div class="p-3 p-md-4 rounded-3" style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border);">
                        <!-- Meta Header -->
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="topic-pill">{{ $question->category->name ?? 'Uncategorized' }}</span>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-robot me-1"></i>AI Flagged
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <div class="user-avatar-tiny">
                                    {{ strtoupper(substr($question->user->user_name ?? 'U', 0, 1)) }}
                                </div>
                                <span>By <strong style="color: var(--admin-text-primary);">{{ $question->user->user_name ?? 'Unknown' }}</strong></span>
                                <span>· <i class="bi bi-clock me-1"></i>{{ $question->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <!-- Content Preview -->
                        <div class="p-3 rounded-3 mb-3" style="background: var(--admin-card-bg); border: 1px solid var(--admin-border);">
                            <h6 class="fw-bold mb-2" style="color: var(--admin-text-primary);">{{ $question->title }}</h6>
                            <p class="small mb-0" style="color: var(--admin-text-secondary); line-height: 1.6;">
                                {{ Str::limit(strip_tags($question->description), 240) }}
                            </p>
                        </div>

                        <!-- Action Bar -->
                        <div class="d-flex align-items-center justify-content-between pt-3 flex-wrap gap-2" style="border-top: 1px solid var(--admin-border);">
                            <form action="{{ route('moderator.dismiss-flag', ['type' => 'question', 'id' => $question->id]) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="mod-action-btn neutral">
                                    <i class="bi bi-x-circle"></i> Dismiss Flag
                                </button>
                            </form>

                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <a href="{{ route('questions.show', [$question->id, $question->slug]) }}" target="_blank" class="mod-action-btn view">
                                    <i class="bi bi-box-arrow-up-right"></i> View on Site
                                </a>

                                <button type="button" class="mod-action-btn remove"
                                    data-bs-toggle="modal" data-bs-target="#removeQuestionModal"
                                    data-id="{{ $question->id }}"
                                    data-title="{{ Str::limit($question->title, 50) }}">
                                    <i class="bi bi-trash"></i> Remove Question
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($flaggedQuestions->hasPages())
                <div class="mt-4">{{ $flaggedQuestions->links() }}</div>
            @endif
        @else
            <div class="text-center py-5 text-muted small">
                <i class="bi bi-shield-check text-success fs-2 d-block mb-2 opacity-50"></i>
                No flagged questions in queue.
            </div>
        @endif
    </div>
</div>

<!-- Flagged Answers Section -->
<div class="dg-card overflow-hidden">
    <div class="dash-card-header">
        <div class="d-flex align-items-center gap-2">
            <div class="dash-card-icon red"><i class="bi bi-chat-dots"></i></div>
            <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Flagged Answers</h5>
        </div>
        <span class="badge {{ $flaggedAnswers->total() > 0 ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-success-subtle text-success border-success-subtle' }} border rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">
            {{ number_format($flaggedAnswers->total()) }} Pending
        </span>
    </div>

    <div class="p-3 p-md-4">
        @if($flaggedAnswers->isNotEmpty())
            <div class="d-flex flex-column gap-3">
                @foreach($flaggedAnswers as $answer)
                    <div class="p-3 p-md-4 rounded-3" style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border);">
                        <!-- Meta Header -->
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-robot me-1"></i>AI Flagged
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <div class="user-avatar-tiny">
                                    {{ strtoupper(substr($answer->user->user_name ?? 'U', 0, 1)) }}
                                </div>
                                <span>By <strong style="color: var(--admin-text-primary);">{{ $answer->user->user_name ?? 'Unknown' }}</strong></span>
                                <span>· <i class="bi bi-clock me-1"></i>{{ $answer->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <!-- Content Preview -->
                        <div class="p-3 rounded-3 mb-3" style="background: var(--admin-card-bg); border: 1px solid var(--admin-border);">
                            @if($answer->question)
                                <div class="small text-muted pb-2 mb-2" style="border-bottom: 1px solid var(--admin-border);">
                                    <i class="bi bi-question-circle me-1"></i>On:
                                    <strong style="color: var(--admin-text-primary);">{{ Str::limit($answer->question->title, 70) }}</strong>
                                </div>
                            @endif
                            <p class="small mb-0" style="color: var(--admin-text-secondary); line-height: 1.6;">
                                {{ Str::limit(strip_tags($answer->answer), 300) }}
                            </p>
                        </div>

                        <!-- Action Bar -->
                        <div class="d-flex align-items-center justify-content-between pt-3 flex-wrap gap-2" style="border-top: 1px solid var(--admin-border);">
                            <form action="{{ route('moderator.dismiss-flag', ['type' => 'answer', 'id' => $answer->id]) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="mod-action-btn neutral">
                                    <i class="bi bi-x-circle"></i> Dismiss Flag
                                </button>
                            </form>

                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                @if($answer->question)
                                    <a href="{{ route('questions.show', [$answer->question->id, $answer->question->slug]) }}" target="_blank" class="mod-action-btn view">
                                        <i class="bi bi-box-arrow-up-right"></i> View on Site
                                    </a>
                                @endif

                                <button type="button" class="mod-action-btn remove"
                                    data-bs-toggle="modal" data-bs-target="#removeAnswerModal"
                                    data-id="{{ $answer->id }}">
                                    <i class="bi bi-trash"></i> Remove Answer
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($flaggedAnswers->hasPages())
                <div class="mt-4">{{ $flaggedAnswers->links() }}</div>
            @endif
        @else
            <div class="text-center py-5 text-muted small">
                <i class="bi bi-shield-check text-success fs-2 d-block mb-2 opacity-50"></i>
                No flagged answers in queue.
            </div>
        @endif
    </div>
</div>

<!-- Remove Question Modal -->
<div class="modal fade" id="removeQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="removeQuestionForm" class="modal-content border-0 shadow-lg" style="background: var(--admin-card-bg); border: 1px solid var(--admin-border) !important; border-radius: 16px;">
            @csrf
            <input type="hidden" name="ai_flag_source" value="1">
            <div class="modal-header" style="border-bottom: 1px solid var(--admin-border);">
                <h5 class="modal-title fw-bold fs-6" style="color: var(--admin-text-primary);"><i class="bi bi-trash text-danger me-2"></i> Remove Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-3" style="color: var(--admin-text-secondary);">The question author will be notified with your reason. This action is logged.</p>
                <div class="mb-2">
                    <label class="form-label small fw-semibold" style="color: var(--admin-text-primary);">Reason for Removal <span class="text-danger">*</span></label>
                    <textarea name="reason" class="form-control rounded-3" rows="3" required placeholder="e.g. Contains offensive language violating community guidelines..." style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-primary); font-size: 13.5px;"></textarea>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--admin-border);">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 shadow-sm">
                    <i class="bi bi-trash me-1"></i> Remove Question
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Remove Answer Modal -->
<div class="modal fade" id="removeAnswerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="removeAnswerForm" class="modal-content border-0 shadow-lg" style="background: var(--admin-card-bg); border: 1px solid var(--admin-border) !important; border-radius: 16px;">
            @csrf
            <input type="hidden" name="ai_flag_source" value="1">
            <div class="modal-header" style="border-bottom: 1px solid var(--admin-border);">
                <h5 class="modal-title fw-bold fs-6" style="color: var(--admin-text-primary);"><i class="bi bi-trash text-danger me-2"></i> Remove Answer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-3" style="color: var(--admin-text-secondary);">The answer author will be notified with your reason. This action is logged.</p>
                <div class="mb-2">
                    <label class="form-label small fw-semibold" style="color: var(--admin-text-primary);">Reason for Removal <span class="text-danger">*</span></label>
                    <textarea name="reason" class="form-control rounded-3" rows="3" required placeholder="e.g. Spam content / violates community standards..." style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-primary); font-size: 13.5px;"></textarea>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--admin-border);">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 shadow-sm">
                    <i class="bi bi-trash me-1"></i> Remove Answer
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const qModal = document.getElementById('removeQuestionModal');
    if (qModal) {
        qModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget;
            document.getElementById('removeQuestionForm').action = `{{ rtrim(config('app.url'), '/') }}/moderator/remove-question/${btn.dataset.id}`;
        });
    }
    const aModal = document.getElementById('removeAnswerModal');
    if (aModal) {
        aModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget;
            document.getElementById('removeAnswerForm').action = `{{ rtrim(config('app.url'), '/') }}/moderator/remove-answer/${btn.dataset.id}`;
        });
    }
});
</script>
@endpush
@endsection
