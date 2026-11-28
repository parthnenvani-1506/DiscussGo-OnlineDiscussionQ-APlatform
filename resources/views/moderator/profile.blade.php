@extends('layouts.moderator')
@section('title', 'Moderator Profile & Settings - DiscussHub')

@section('content')
<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Moderator Profile & Settings</h2>
        <p class="text-secondary small mb-0">Manage your staff identity, personal display preferences, and monitor your community enforcement track record.</p>
    </div>
    <div>
        <a href="{{ route('profile.show') }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-medium d-inline-flex align-items-center gap-1.5 shadow-sm">
            <i class="bi bi-box-arrow-up-right"></i> View Public Profile
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Moderator Identity & Performance Metrics -->
    <div class="col-xl-4 col-lg-5">
        <!-- Staff Identity Card -->
        <div class="dg-card overflow-hidden mb-4 shadow-sm">
            <div class="p-4 text-center border-bottom" style="background: linear-gradient(180deg, rgba(245, 158, 11, 0.06) 0%, transparent 100%);">
                <div class="position-relative d-inline-block mb-3">
                    @if($user->profile_image)
                        <img src="{{ asset('profiles/' . $user->profile_image) }}"
                             alt="{{ $user->user_name }}"
                             id="avatarPreviewImg"
                             class="rounded-circle object-fit-cover shadow-sm border border-3 border-white"
                             width="90" height="90"
                             style="box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25) !important;">
                    @else
                        <div id="avatarFallback"
                             class="rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm text-white mx-auto border border-3 border-white"
                             style="width: 90px; height: 90px; font-size: 36px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25) !important;">
                            {{ strtoupper(substr($user->user_name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="position-absolute bottom-0 end-0 p-1 bg-warning border border-white rounded-circle" style="width: 20px; height: 20px;" title="Staff Moderator">
                        <i class="bi bi-shield-fill text-white d-block" style="font-size: 10px; line-height: 10px;"></i>
                    </span>
                </div>
                <h5 class="fw-bold mb-1 text-dark">{{ $user->user_name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <div class="d-flex justify-content-center gap-1.5 mb-2">
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1 fw-bold" style="font-size: 11px;">
                        <i class="bi bi-shield-check me-1"></i> STAFF MODERATOR
                    </span>
                </div>
                @if($user->city)
                    <div class="text-secondary small d-flex align-items-center justify-content-center gap-1">
                        <i class="bi bi-geo-alt text-muted"></i> {{ $user->city }}
                    </div>
                @endif
            </div>

            <div class="p-4">
                <div class="small fw-bold text-muted text-uppercase mb-3" style="font-size: 11px; letter-spacing: 0.5px;">Moderator Credentials</div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-secondary small d-flex align-items-center gap-2"><i class="bi bi-stars text-warning"></i> Reputation</span>
                    <span class="fw-bold text-primary small">{{ number_format($user->reputation) }} pts</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-secondary small d-flex align-items-center gap-2"><i class="bi bi-calendar-check text-muted"></i> Staff Member Since</span>
                    <span class="fw-semibold small text-dark">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-secondary small d-flex align-items-center gap-2"><i class="bi bi-question-circle text-muted"></i> Questions Posted</span>
                    <span class="fw-semibold small text-dark">{{ $user->questions()->count() }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2">
                    <span class="text-secondary small d-flex align-items-center gap-2"><i class="bi bi-chat-text text-muted"></i> Answers Given</span>
                    <span class="fw-semibold small text-dark">{{ $user->answers()->count() }}</span>
                </div>
            </div>
        </div>

        <!-- Moderation Impact Metrics Card -->
        <div class="dg-card p-4 shadow-sm mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded bg-warning-subtle text-warning fs-5">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h6 class="fw-bold mb-0 text-dark">Moderation Record</h6>
                </div>
                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-bold small">
                    {{ number_format($totalActions) }} Total
                </span>
            </div>

            <div class="d-flex flex-column gap-2.5 pt-1">
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                    <span class="small text-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-patch-question text-danger"></i> Questions Removed
                    </span>
                    <span class="fw-bold text-dark small">{{ $questionsRemoved }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                    <span class="small text-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-chat-left-dots text-danger"></i> Answers Removed
                    </span>
                    <span class="fw-bold text-dark small">{{ $answersRemoved }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                    <span class="small text-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle text-warning"></i> Warnings Issued
                    </span>
                    <span class="fw-bold text-dark small">{{ $warningsIssued }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                    <span class="small text-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-person-x text-danger"></i> Accounts Suspended
                    </span>
                    <span class="fw-bold text-dark small">{{ $suspensionsExecuted }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                    <span class="small text-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle text-success"></i> Reports Resolved / Dismissed
                    </span>
                    <span class="fw-bold text-dark small">{{ $dismissedReports }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Profile Edit Form & Security -->
    <div class="col-xl-8 col-lg-7">
        <!-- Edit Profile Details Card -->
        <div class="dg-card overflow-hidden mb-4 shadow-sm">
            <div class="p-3 px-4 border-bottom d-flex align-items-center justify-content-between bg-light">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-lines-fill text-primary fs-5"></i>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 15px;">Personal & Staff Display Info</h5>
                </div>
                <span class="badge bg-white text-secondary border rounded-pill px-3 py-1 fw-semibold small">
                    Settings
                </span>
            </div>
            <div class="p-4">
                <form action="{{ route('moderator.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Photo Upload Area -->
                    <div class="d-flex align-items-center gap-4 mb-4 pb-3 border-bottom">
                        @if($user->profile_image)
                            <img src="{{ asset('profiles/' . $user->profile_image) }}"
                                 id="avatarThumbnail"
                                 class="rounded-circle object-fit-cover shadow-sm border"
                                 width="76" height="76"
                                 alt="Avatar">
                        @else
                            <div id="avatarThumbnailFallback"
                                 class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center fw-bold fs-3 shadow-sm"
                                 style="width: 76px; height: 76px;">
                                {{ strtoupper(substr($user->user_name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="flex-grow-1">
                            <label for="profile_image" class="form-label small fw-semibold text-secondary">
                                Update Profile Photo
                            </label>
                            <input type="file"
                                   name="profile_image"
                                   id="profile_image"
                                   class="form-control form-control-dg @error('profile_image') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   onchange="previewAvatar(this)">
                            <div class="form-text small text-muted">Supports JPEG, PNG, WEBP (Max 2MB). Shown across your moderation actions and public profile.</div>
                            @error('profile_image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="user_name" class="form-label small fw-semibold text-secondary">
                                Display Username <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted">@</span>
                                <input type="text"
                                       name="user_name"
                                       id="user_name"
                                       class="form-control form-control-dg border-start-0 @error('user_name') is-invalid @enderror"
                                       value="{{ old('user_name', $user->user_name) }}"
                                       required>
                            </div>
                            @error('user_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold text-secondary">
                                Account Email (Verified)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email"
                                       id="email"
                                       class="form-control form-control-dg border-start-0 bg-light"
                                       value="{{ $user->email }}"
                                       disabled>
                                <span class="input-group-text bg-light border-start-0 text-success" title="Verified"><i class="bi bi-check-circle-fill"></i></span>
                            </div>
                            <div class="form-text small text-muted">Email modifications require administrator authorization.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="city" class="form-label small fw-semibold text-secondary">
                            Location / City
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-geo-alt"></i></span>
                            <input type="text"
                                   name="city"
                                   id="city"
                                   class="form-control form-control-dg border-start-0 @error('city') is-invalid @enderror"
                                   value="{{ old('city', $user->city) }}"
                                   placeholder="e.g. San Francisco, CA">
                        </div>
                        @error('city')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="bio" class="form-label small fw-semibold text-secondary">
                            Staff Bio / About You
                        </label>
                        <textarea name="bio"
                                  id="bio"
                                  rows="3"
                                  class="form-control form-control-dg @error('bio') is-invalid @enderror"
                                  placeholder="Share your technical expertise, moderation focus, or community guidelines interests...">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 pt-2 border-top">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-semibold d-inline-flex align-items-center gap-1.5">
                            <i class="bi bi-check2-circle"></i> Save Profile Details
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security & Password Update Card -->
        <div class="dg-card overflow-hidden mb-4 shadow-sm">
            <div class="p-3 px-4 border-bottom d-flex align-items-center justify-content-between bg-light">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-key-fill text-warning fs-5"></i>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 15px;">Update Account Password</h5>
                </div>
                <span class="badge bg-white text-secondary border rounded-pill px-3 py-1 fw-semibold small">
                    Security
                </span>
            </div>
            <div class="p-4">
                <form action="{{ route('moderator.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold text-secondary">
                            Current Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password"
                                   name="current_password"
                                   id="current_password"
                                   class="form-control form-control-dg border-start-0 border-end-0 @error('current_password') is-invalid @enderror"
                                   required
                                   placeholder="Enter current password">
                            <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePasswordVisibility('current_password', this)" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label small fw-semibold text-secondary">
                                New Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control form-control-dg border-start-0 border-end-0 @error('password') is-invalid @enderror"
                                       required
                                       minlength="8"
                                       placeholder="Minimum 8 characters">
                                <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePasswordVisibility('password', this)" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label small fw-semibold text-secondary">
                                Confirm New Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-shield-check"></i></span>
                                <input type="password"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       class="form-control form-control-dg border-start-0 border-end-0"
                                       required
                                       minlength="8"
                                       placeholder="Re-type new password">
                                <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePasswordVisibility('password_confirmation', this)" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                        <span class="small text-muted d-inline-flex align-items-center gap-1.5">
                            <i class="bi bi-info-circle text-primary"></i> Minimum 8 characters; use a mix of letters and numbers.
                        </span>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 py-2 shadow-sm fw-semibold d-inline-flex align-items-center gap-1.5 text-dark">
                            <i class="bi bi-shield-lock-fill"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recent Moderation Actions Performed -->
        <div class="dg-card overflow-hidden shadow-sm">
            <div class="p-3 px-4 border-bottom d-flex align-items-center justify-content-between bg-light">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-secondary fs-5"></i>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 15px;">Recent Moderation Decisions</h5>
                </div>
                <a href="{{ route('moderator.history') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-medium">
                    View Complete History <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if($recentActions->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0 w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 25%;">Action</th>
                                <th style="width: 20%;">Target Type</th>
                                <th style="width: 35%;">Reason / Summary</th>
                                <th class="text-end pe-4" style="width: 20%;">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActions as $action)
                                @php
                                    $badgeStyle = match($action->action_type) {
                                        'remove_question', 'remove_answer' => 'bg-danger-subtle text-danger border-danger-subtle',
                                        'warn_user'                       => 'bg-warning-subtle text-warning border-warning-subtle',
                                        'suspend_user'                    => 'bg-dark text-white border-dark',
                                        'dismiss_flag', 'dismiss_report'  => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                        'escalate'                        => 'bg-primary-subtle text-primary border-primary-subtle',
                                        default                           => 'bg-light text-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge {{ $badgeStyle }} border rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">
                                            {{ strtoupper(str_replace('_', ' ', $action->action_type)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-secondary border px-2 py-0.5 rounded">
                                            {{ ucfirst($action->target_type ?? 'Content') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-secondary text-truncate d-inline-block" style="max-width: 260px;" title="{{ $action->reason }}">
                                            {{ $action->reason ?? 'Enforced community standards' }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 text-muted small">
                                        {{ $action->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-clock-history fs-3 d-block mb-2 text-muted"></i>
                    No moderation actions recorded under your staff account yet.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility(fieldId, button) {
        const input = document.getElementById(fieldId);
        const icon = button.querySelector('i');
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const thumb = document.getElementById('avatarThumbnail');
                const thumbFallback = document.getElementById('avatarThumbnailFallback');
                const previewImg = document.getElementById('avatarPreviewImg');
                const previewFallback = document.getElementById('avatarFallback');

                if (thumb) {
                    thumb.src = e.target.result;
                } else if (thumbFallback) {
                    thumbFallback.outerHTML = '<img src="' + e.target.result + '" id="avatarThumbnail" class="rounded-circle object-fit-cover shadow-sm border" width="76" height="76" alt="Avatar">';
                }

                if (previewImg) {
                    previewImg.src = e.target.result;
                } else if (previewFallback) {
                    previewFallback.outerHTML = '<img src="' + e.target.result + '" id="avatarPreviewImg" class="rounded-circle object-fit-cover shadow-sm border border-3 border-white" width="90" height="90" alt="Avatar" style="box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25) !important;">';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush

