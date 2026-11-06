@extends('layouts.admin')
@section('title', 'Reputation Point Settings - DiscussHub Admin')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.5rem; letter-spacing: -0.3px;">
        Reputation Point Settings
    </h2>
    <p class="small text-muted mb-0 mt-1">
        Configure reputation scoring rules. Each value symmetrically controls positive earning and negative reversal.
    </p>
</div>

<form id="rep-settings-form" action="{{ route('admin.reputation-settings.update') }}" method="POST">
    @csrf

    <!-- Scoring Matrix Table Card -->
    <div class="dg-card overflow-hidden mb-4">
        <div class="dash-card-header">
            <div class="d-flex align-items-center gap-2">
                <div class="dash-card-icon blue"><i class="bi bi-stars"></i></div>
                <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">Reputation Scoring Rules</h5>
            </div>
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold">
                {{ count($pairs) }} Configured Rules
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle small mb-0 w-100">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 28%;">Action / Event</th>
                        <th style="width: 32%;">Earn Condition (+)</th>
                        <th style="width: 26%;">Reversal / Deduct (−)</th>
                        <th class="text-center pe-4" style="width: 14%;">Points Value</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pairs as $pair)
                        @php
                            $actionIcon = match($pair['earn_key']) {
                                'ask_question'      => ['icon' => 'bi-patch-question-fill', 'color' => 'text-primary'],
                                'post_answer'       => ['icon' => 'bi-chat-left-text-fill', 'color' => 'text-success'],
                                'answer_accepted'   => ['icon' => 'bi-check-circle-fill',   'color' => 'text-warning'],
                                'like_answer'       => ['icon' => 'bi-heart-fill',          'color' => 'text-danger'],
                                'like_question'     => ['icon' => 'bi-hand-thumbs-up-fill', 'color' => 'text-info'],
                                default             => ['icon' => 'bi-stars',               'color' => 'text-primary'],
                            };
                        @endphp
                        <tr>
                            <!-- Action / Event with Icon -->
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar-tiny flex-shrink-0 me-3" style="width: 32px; height: 32px; font-size: 14px; margin-right: 12px !important; background: rgba(37, 99, 235, 0.08); border: 1px solid rgba(37, 99, 235, 0.15); border-radius: 8px;">
                                        <i class="bi {{ $actionIcon['icon'] }} {{ $actionIcon['color'] }}"></i>
                                    </div>
                                    <span class="fw-semibold text-truncate d-block" style="color: var(--admin-text-primary); max-width: 220px;" title="{{ $pair['label'] }}">
                                        {{ $pair['label'] }}
                                    </span>
                                </div>
                            </td>

                            <!-- Earn Description -->
                            <td>
                                <div class="d-flex align-items-start gap-1.5">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5 fw-bold flex-shrink-0 mt-0.5" style="font-size: 10px; letter-spacing: 0.3px;">
                                        + EARN
                                    </span>
                                    <span class="text-secondary small">
                                        {{ $pair['earn_label'] }}
                                    </span>
                                </div>
                            </td>

                            <!-- Lose Description -->
                            <td>
                                <div class="d-flex align-items-start gap-1.5">
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0.5 fw-bold flex-shrink-0 mt-0.5" style="font-size: 10px; letter-spacing: 0.3px;">
                                        − DEDUCT
                                    </span>
                                    <span class="text-secondary small">
                                        {{ $pair['lose_label'] }}
                                    </span>
                                </div>
                            </td>

                            <!-- Single Points Input -->
                            <td class="text-center pe-4">
                                <div class="d-inline-flex align-items-center justify-content-center" style="max-width: 90px;">
                                    <input
                                        type="number"
                                        name="points[{{ $pair['earn_key'] }}]"
                                        value="{{ $pair['points'] }}"
                                        min="0"
                                        max="999"
                                        class="form-control form-control-dg text-center fw-bold @error('points.'.$pair['earn_key']) is-invalid @enderror"
                                        style="font-size: 14px; border-radius: 8px;"
                                        required>
                                </div>
                                @error('points.'.$pair['earn_key'])
                                    <div class="text-danger mt-1 small" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- How It Works Information Card -->
    <div class="dg-card p-3 mb-4" style="background: rgba(37, 99, 235, 0.03); border-color: rgba(37, 99, 235, 0.18);">
        <div class="d-flex align-items-start gap-3">
            <div class="dash-card-icon blue flex-shrink-0" style="width: 32px; height: 32px; font-size: 15px; border-radius: 8px;">
                <i class="bi bi-info-circle-fill"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1" style="color: var(--admin-text-primary); font-size: 13.5px;">Symmetric Point Allocation</h6>
                <p class="small text-secondary mb-0" style="line-height: 1.55;">
                    Setting an action (e.g. <strong>Ask / Delete a question</strong>) to <code>5</code> points means publishing earns
                    <span class="text-success fw-bold">+5</span> points, and subsequent deletion deducts
                    <span class="text-danger fw-bold">−5</span> points automatically.
                    Changes take effect on all future community actions; historical point entries are never altered.
                </p>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="d-flex align-items-center gap-2">
        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-semibold d-inline-flex align-items-center">
            <i class="bi bi-check2 me-1.5"></i>
            <span>Save Changes</span>
        </button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 shadow-none fw-medium">
            Cancel
        </a>
    </div>
</form>
@endsection
