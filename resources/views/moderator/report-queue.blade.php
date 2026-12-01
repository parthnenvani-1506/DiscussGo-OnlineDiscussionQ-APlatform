@extends('layouts.moderator')
@section('title', 'User Reports Queue - DiscussHub Moderator')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">User Reports Queue</h2>
    <p class="small text-muted mb-0 mt-1">{{ $reports->total() }} pending reports submitted by community members awaiting your review.</p>
</div>

<!-- Quick Queue Summary Card -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card-pro">
            <div class="stat-icon-pro yellow">
                <i class="bi bi-flag-fill"></i>
            </div>
            <div class="stat-info-pro">
                <div class="label">Pending Reports</div>
                <div class="value">{{ number_format($reports->total()) }}</div>
                <div class="stat-trend-pill {{ $reports->total() > 0 ? 'warning' : 'success' }}">
                    <i class="bi bi-{{ $reports->total() > 0 ? 'hourglass-split' : 'check-circle-fill' }}"></i>
                    {{ $reports->total() > 0 ? 'Requires Review' : 'Queue Clear' }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reports Feed -->
<div class="d-flex flex-column gap-3">
    @forelse($reports as $report)
        <div class="dg-card overflow-hidden p-4">
            <!-- Report Meta Header -->
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">
                        {{ strtoupper($report->reason) }}
                    </span>
                    <span class="topic-pill">
                        <i class="bi {{ strtolower($report->reportable_type) === 'question' ? 'bi-question-circle' : 'bi-chat-dots' }} me-1"></i>{{ ucfirst($report->reportable_type) }}
                    </span>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">
                        <i class="bi bi-hourglass-split me-1"></i>Pending
                    </span>
                </div>

                <div class="d-flex align-items-center gap-2 text-muted small">
                    <div class="user-avatar-tiny">
                        {{ strtoupper(substr($report->reporter->user_name ?? 'U', 0, 1)) }}
                    </div>
                    <span>Reported by <strong style="color: var(--admin-text-primary);">{{ $report->reporter->user_name ?? 'Anonymous' }}</strong></span>
                    <span>· <i class="bi bi-clock me-1"></i>{{ $report->created_at->diffForHumans() }}</span>
                </div>
            </div>

            <!-- Optional User Comment / Details -->
            @if($report->details)
                <div class="p-3 rounded-3 mb-3" style="background: rgba(37, 99, 235, 0.05); border: 1px dashed rgba(37, 99, 235, 0.25); font-size: 13px; color: var(--admin-text-secondary);">
                    <strong class="text-primary me-1"><i class="bi bi-chat-quote-fill me-1"></i>User Note:</strong> {{ $report->details }}
                </div>
            @endif

            <!-- Content Preview Container -->
            <div class="p-3 rounded-3 mb-3" style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border);">
                @if($report->reportable)
                    @if(strtolower($report->reportable_type) === 'question')
                        <h6 class="fw-bold mb-2" style="color: var(--admin-text-primary);">{{ $report->reportable->title }}</h6>
                        <div class="small mb-2" style="color: var(--admin-text-secondary); line-height: 1.6;">
                            {{ Str::limit(strip_tags($report->reportable->description), 260) }}
                        </div>
                        <div class="d-flex align-items-center gap-2 small text-muted pt-2" style="border-top: 1px solid var(--admin-border);">
                            <span>Author:</span> <strong style="color: var(--admin-text-primary);">{{ $report->reportable->user->user_name ?? 'Unknown' }}</strong>
                        </div>
                    @else
                        <div class="small mb-2" style="color: var(--admin-text-secondary); line-height: 1.6;">
                            {!! nl2br(e(Str::limit($report->reportable->answer, 300))) !!}
                        </div>
                        <div class="d-flex align-items-center justify-content-between pt-2 small text-muted flex-wrap gap-2" style="border-top: 1px solid var(--admin-border);">
                            <div>Author: <strong style="color: var(--admin-text-primary);">{{ $report->reportable->user->user_name ?? 'Unknown' }}</strong></div>
                        </div>
                    @endif
                @else
                    <div class="d-flex align-items-center gap-3 py-2 text-muted">
                        <div class="stat-icon-wrap" style="width: 38px; height: 38px; font-size: 16px; border-radius: 10px; background: rgba(148, 163, 184, 0.15); color: #64748b;">
                            <i class="bi bi-trash3"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size: 13px; color: var(--admin-text-secondary);">The reported content has already been removed</div>
                            <div class="small text-muted">The original {{ strtolower($report->reportable_type) }} no longer exists. You can safely dismiss this report to complete review.</div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Action Controls Footer -->
            <div class="d-flex align-items-center justify-content-between pt-3 flex-wrap gap-2" style="border-top: 1px solid var(--admin-border);">
                <!-- Left: Dismiss -->
                <form action="{{ route('moderator.dismiss-report', $report) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="mod-action-btn neutral">
                        <i class="bi bi-x-circle"></i> Dismiss Report
                    </button>
                </form>

                <!-- Right: View / Warn / Suspend / Remove -->
                @if($report->reportable)
                    @php $reportableUser = $report->reportable->user ?? null; @endphp
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @if(strtolower($report->reportable_type) === 'question')
                            <a href="{{ route('questions.show', [$report->reportable->id, $report->reportable->slug]) }}" target="_blank" class="mod-action-btn view">
                                <i class="bi bi-box-arrow-up-right"></i> View on Site
                            </a>
                        @elseif($report->reportable->question)
                            <a href="{{ route('questions.show', [$report->reportable->question->id, $report->reportable->question->slug]) }}" target="_blank" class="mod-action-btn view">
                                <i class="bi bi-box-arrow-up-right"></i> View on Site
                            </a>
                        @endif

                        @if($reportableUser)
                            <button type="button" class="mod-action-btn warn"
                                data-bs-toggle="modal" data-bs-target="#warnUserModal"
                                data-user-id="{{ $reportableUser->id }}"
                                data-user-name="{{ $reportableUser->user_name }}">
                                <i class="bi bi-exclamation-triangle"></i> Warn Author
                            </button>

                            <button type="button" class="mod-action-btn remove"
                                data-bs-toggle="modal" data-bs-target="#suspendUserModal"
                                data-user-id="{{ $reportableUser->id }}"
                                data-user-name="{{ $reportableUser->user_name }}">
                                <i class="bi bi-slash-circle"></i> Suspend Author
                            </button>
                        @endif

                        <button type="button" class="mod-action-btn remove"
                            data-bs-toggle="modal" data-bs-target="#reportRemoveModal"
                            data-report-id="{{ $report->id }}"
                            data-type="{{ $report->reportable_type }}"
                            data-content-id="{{ $report->reportable->id }}">
                            <i class="bi bi-trash"></i> Remove Content
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="dg-card p-5 text-center">
            <div class="stat-icon-wrap green mx-auto mb-3" style="width: 52px; height: 52px; font-size: 24px; border-radius: 50%;">
                <i class="bi bi-shield-check"></i>
            </div>
            <h5 class="fw-bold mb-1" style="color: var(--admin-text-primary);">Moderation Queue is Clean</h5>
            <p class="small text-muted mb-0">No pending reports at the moment. The community content is clean and well-moderated.</p>
        </div>
    @endforelse
</div>

@if($reports->hasPages())
    <div class="mt-4 d-flex justify-content-center">{{ $reports->links() }}</div>
@endif

<!-- Remove Content Modal -->
<div class="modal fade" id="reportRemoveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="reportRemoveForm" class="modal-content border-0 shadow-lg" style="background: var(--admin-card-bg); border: 1px solid var(--admin-border) !important; border-radius: 16px;">
            @csrf
            <div class="modal-header" style="border-bottom: 1px solid var(--admin-border);">
                <h5 class="modal-title fw-bold fs-6" style="color: var(--admin-text-primary);"><i class="bi bi-trash text-danger me-2"></i> Remove Reported Content</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-3" style="color: var(--admin-text-secondary);">The content author will be notified. Reason is mandatory and will be recorded.</p>
                <div class="mb-2">
                    <label class="form-label small fw-semibold" style="color: var(--admin-text-primary);">Removal Reason <span class="text-danger">*</span></label>
                    <textarea name="reason" class="form-control rounded-3" rows="3" required placeholder="e.g. Content violates community guidelines — spam/offensive material..." style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-primary); font-size: 13.5px;"></textarea>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--admin-border);">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 shadow-sm">
                    <i class="bi bi-trash me-1"></i> Remove &amp; Resolve
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Warn User Modal -->
<div class="modal fade" id="warnUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="warnUserForm" class="modal-content border-0 shadow-lg" style="background: var(--admin-card-bg); border: 1px solid var(--admin-border) !important; border-radius: 16px;">
            @csrf
            <div class="modal-header" style="border-bottom: 1px solid var(--admin-border);">
                <h5 class="modal-title fw-bold fs-6" style="color: var(--admin-text-primary);"><i class="bi bi-exclamation-triangle text-warning me-2"></i> Issue Warning</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-3" style="color: var(--admin-text-secondary);">Sending official warning to <strong id="warnUserName" style="color: var(--admin-text-primary);"></strong>. They will be notified via the platform.</p>
                <div class="mb-2">
                    <label class="form-label small fw-semibold" style="color: var(--admin-text-primary);">Warning Reason <span class="text-danger">*</span></label>
                    <textarea name="reason" class="form-control rounded-3" rows="3" required placeholder="e.g. Multiple community guideline violations..." style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-primary); font-size: 13.5px;"></textarea>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--admin-border);">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning btn-sm rounded-pill px-4 shadow-sm text-dark fw-semibold">
                    <i class="bi bi-exclamation-triangle me-1"></i> Send Warning
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Suspend User Modal -->
<div class="modal fade" id="suspendUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="suspendUserForm" class="modal-content border-0 shadow-lg" style="background: var(--admin-card-bg); border: 1px solid var(--admin-border) !important; border-radius: 16px;">
            @csrf
            <div class="modal-header" style="border-bottom: 1px solid var(--admin-border);">
                <h5 class="modal-title fw-bold fs-6" style="color: var(--admin-text-primary);"><i class="bi bi-slash-circle text-danger me-2"></i> Suspend Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-3" style="color: var(--admin-text-secondary);">Suspending <strong id="suspendUserName" style="color: var(--admin-text-primary);"></strong>. Choose duration and provide reason.</p>
                <div class="mb-3">
                    <label class="form-label small fw-semibold" style="color: var(--admin-text-primary);">Suspension Duration <span class="text-danger">*</span></label>
                    <select name="days" class="form-select rounded-3" required style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-primary); font-size: 13.5px;">
                        <option value="1">1 Day</option>
                        <option value="3">3 Days</option>
                        <option value="7" selected>7 Days</option>
                        <option value="30">30 Days</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold" style="color: var(--admin-text-primary);">Reason <span class="text-danger">*</span></label>
                    <textarea name="reason" class="form-control rounded-3" rows="3" required placeholder="e.g. Repeated community guideline violations..." style="background: var(--admin-canvas-bg); border: 1px solid var(--admin-border); color: var(--admin-text-primary); font-size: 13.5px;"></textarea>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--admin-border);">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 shadow-sm">
                    <i class="bi bi-slash-circle me-1"></i> Suspend Account
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const baseUrl = '{{ rtrim(config("app.url"), "/") }}';
    const removeModal = document.getElementById('reportRemoveModal');
    if (removeModal) {
        removeModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget;
            const type = btn.dataset.type;
            const id = btn.dataset.contentId;
            document.getElementById('reportRemoveForm').action =
                type === 'question' ? `${baseUrl}/moderator/remove-question/${id}` : `${baseUrl}/moderator/remove-answer/${id}`;
        });
    }
    const warnModal = document.getElementById('warnUserModal');
    if (warnModal) {
        warnModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget;
            document.getElementById('warnUserForm').action = `${baseUrl}/moderator/warn-user/${btn.dataset.userId}`;
            document.getElementById('warnUserName').textContent = btn.dataset.userName;
        });
    }
    const suspendModal = document.getElementById('suspendUserModal');
    if (suspendModal) {
        suspendModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget;
            document.getElementById('suspendUserForm').action = `${baseUrl}/moderator/suspend-user/${btn.dataset.userId}`;
            document.getElementById('suspendUserName').textContent = btn.dataset.userName;
        });
    }
});
</script>
@endpush
@endsection
