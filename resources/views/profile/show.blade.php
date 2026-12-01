@extends('layouts.app')

@section('title', $user->user_name . ' - Profile - DiscussHub')

@push('styles')
<style>
    .user-profile-page-title {
        font-size: 1.55rem;
        font-weight: 800;
        color: var(--text-primary);
        letter-spacing: -0.025em;
        margin-bottom: 0.2rem;
    }

    .user-profile-page-sub {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin: 0;
    }

    /* ── Left Column: Admin-Style Identity Card ── */
    .user-identity-card {
        background: var(--bg-card);
        border-radius: 20px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-card);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .user-card-hero {
        background: linear-gradient(135deg, #0052cc 0%, #1e40af 55%, #1d4ed8 100%);
        position: relative;
        padding: 32px 20px 54px 20px;
        text-align: center;
        overflow: hidden;
    }

    .user-hero-abstract-lines {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        opacity: 0.22;
    }

    .user-avatar-wrapper {
        position: relative;
        display: inline-block;
        margin: 0 auto 12px auto;
        z-index: 2;
    }

    .user-avatar-circle {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        border: 3.5px solid #ffffff;
        box-shadow: 0 0 22px rgba(255, 255, 255, 0.35), 0 6px 18px rgba(0, 0, 0, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 36px;
        font-weight: 700;
        overflow: hidden;
    }

    .user-avatar-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .user-status-indicator {
        position: absolute;
        bottom: 3px;
        right: 3px;
        width: 17px;
        height: 17px;
        background-color: #22c55e;
        border: 3px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
    }

    .user-hero-name {
        color: #ffffff;
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 3px;
        position: relative;
        z-index: 2;
        word-break: break-word;
    }

    .user-hero-sub {
        color: rgba(255, 255, 255, 0.85);
        font-size: 13px;
        margin-bottom: 14px;
        position: relative;
        z-index: 2;
    }

    .user-role-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.42);
        border-radius: 9999px;
        padding: 5px 16px;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.2px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        position: relative;
        z-index: 2;
    }

    .user-hero-wave {
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 46px;
        display: block;
        pointer-events: none;
        z-index: 1;
        color: var(--bg-card);
    }

    /* Metadata List */
    .user-meta-list {
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        background: var(--bg-card);
    }

    .user-meta-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .user-meta-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .user-meta-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--primary-light);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .user-meta-label {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-secondary);
        white-space: nowrap;
    }

    .user-meta-value {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-primary);
        text-align: right;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Card Action Footer */
    .user-card-footer {
        position: relative;
        padding: 18px 22px 22px;
        background: var(--bg-secondary);
        border-top: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* ── Right Column: Section Cards ── */
    .user-section-card {
        background: var(--bg-card);
        border-radius: 20px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-card);
        padding: 24px;
    }

    .user-card-header-flex {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .user-card-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .user-section-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--primary-light);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .user-section-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .user-section-subtitle {
        font-size: 12.5px;
        color: var(--text-secondary);
        margin: 0;
    }

    .user-section-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 9999px;
        background: var(--primary-light);
        color: var(--primary);
        border: 1px solid rgba(37, 99, 235, 0.22);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .user-bio-box {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-left: 3.5px solid var(--primary);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 13.5px;
        line-height: 1.6;
        color: var(--text-secondary);
        margin-bottom: 18px;
    }

    .user-stat-tile {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 14px 10px;
        text-align: center;
        transition: transform 0.18s ease, border-color 0.18s ease;
        height: 100%;
    }

    a.user-stat-link:hover .user-stat-tile {
        transform: translateY(-2px);
        border-color: var(--primary);
    }

    .user-badge-tile {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        height: 100%;
        transition: border-color 0.18s ease, transform 0.18s ease;
    }

    .user-badge-tile:hover {
        border-color: rgba(245, 158, 11, 0.45);
        transform: translateY(-2px);
    }

    .user-badge-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(245, 158, 11, 0.14);
        color: #f59e0b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    /* Modern Pill Tabs */
    .profile-pill-tabs {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        gap: 0.45rem;
        padding: 0.35rem;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: 14px;
        scrollbar-width: none;
    }

    .profile-pill-tabs::-webkit-scrollbar {
        display: none;
    }

    .profile-pill-tabs .nav-link {
        border: none;
        border-radius: 10px;
        padding: 0.5rem 0.95rem;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-secondary);
        white-space: nowrap;
        background: transparent;
        transition: all 0.2s ease;
    }

    .profile-pill-tabs .nav-link:hover {
        color: var(--text-primary);
    }

    .profile-pill-tabs .nav-link.active {
        background: var(--bg-card);
        color: var(--primary);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }

    .profile-activity-row {
        padding: 14px 0;
        border-bottom: 1px solid var(--border);
    }

    .profile-activity-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .profile-meta-chip {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        color: var(--text-secondary);
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .profile-rep-row {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 10px 14px;
    }

    @media (min-width: 992px) {
        .user-profile-sticky-col {
            position: sticky;
            top: 90px;
            z-index: 4;
        }
    }

    @media (max-width: 575.98px) {
        .user-section-card {
            padding: 18px 16px;
        }

        .profile-pill-tabs {
            overflow-x: hidden;
            gap: 0.25rem;
            padding: 0.3rem;
        }

        .profile-pill-tabs .nav-item {
            flex: 1 1 0%;
            min-width: 0;
        }

        .profile-pill-tabs .nav-link {
            width: 100%;
            padding: 0.45rem 0.35rem;
            font-size: 12px;
            text-align: center;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-pill-tabs .nav-link i {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<!-- Clean Page Header (Matching Admin Profile) -->
<div class="mb-4">
    <h2 class="user-profile-page-title">{{ $isOwner ? 'My Profile & Activity' : $user->user_name . "'s Profile" }}</h2>
    <p class="user-profile-page-sub">Community reputation, earned achievements, and technical contributions</p>
</div>

<div class="row g-4 align-items-start">
    <!-- Left Column: Admin-Style Identity Card (Sticky on Desktop Scroll) -->
    <div class="col-xl-4 col-lg-5 user-profile-sticky-col">
        <div class="user-identity-card">
            <!-- Hero Canvas & Wave -->
            <div class="user-card-hero">
                <svg class="user-hero-abstract-lines" viewBox="0 0 400 300" fill="none" preserveAspectRatio="none">
                    <path d="M-50,70 C90,20 210,170 450,80" stroke="rgba(255,255,255,0.4)" stroke-width="45" fill="none" />
                    <path d="M-50,140 C110,70 230,230 450,150" stroke="rgba(255,255,255,0.22)" stroke-width="35" fill="none" />
                </svg>

                <div class="user-avatar-wrapper">
                    <div class="user-avatar-circle">
                        @if($user->profile_image && $user->profile_image !== 'default_profile.png')
                            <img src="{{ asset('profiles/' . $user->profile_image) }}" alt="{{ $user->user_name }}">
                        @else
                            {{ strtoupper(substr($user->user_name, 0, 1)) }}
                        @endif
                    </div>
                    <span class="user-status-indicator" title="Active Community Member"></span>
                </div>

                <h4 class="user-hero-name">{{ $user->user_name }}</h4>
                <p class="user-hero-sub">
                    @if($user->city)
                        <i class="bi bi-geo-alt me-1"></i>{{ $user->city }}
                    @else
                        DiscussHub Contributor
                    @endif
                </p>

                @if($user->role === 'admin')
                    <div class="user-role-pill bg-danger text-white">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Administrator</span>
                    </div>
                @elseif($user->role === 'moderator')
                    <div class="user-role-pill bg-warning text-dark">
                        <i class="bi bi-shield-shaded"></i>
                        <span>Moderator</span>
                    </div>
                @else
                    <div class="user-role-pill">
                        <i class="bi bi-award-fill"></i>
                        <span>{{ ucfirst($user->level ?? 'newcomer') }}</span>
                    </div>
                @endif

                <svg class="user-hero-wave" viewBox="0 0 500 50" preserveAspectRatio="none">
                    <path d="M0,14 C130,26 330,28 500,12 L500,50 L0,50 Z" fill="currentColor"></path>
                </svg>
            </div>

            <!-- Metadata Rows -->
            <div class="user-meta-list">
                <div class="user-meta-item">
                    <div class="user-meta-left">
                        <div class="user-meta-icon"><i class="bi bi-stars"></i></div>
                        <span class="user-meta-label">Reputation</span>
                    </div>
                    <span class="user-meta-value text-warning">{{ number_format($user->reputation) }} pts</span>
                </div>

                <div class="user-meta-item">
                    <div class="user-meta-left">
                        <div class="user-meta-icon"><i class="bi bi-geo-alt"></i></div>
                        <span class="user-meta-label">Location</span>
                    </div>
                    <span class="user-meta-value" title="{{ $user->city ?: 'Global' }}">{{ $user->city ?: 'Global' }}</span>
                </div>

                <div class="user-meta-item">
                    <div class="user-meta-left">
                        <div class="user-meta-icon"><i class="bi bi-calendar3"></i></div>
                        <span class="user-meta-label">Member Since</span>
                    </div>
                    <span class="user-meta-value">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
            </div>

            <!-- Action Footer -->
            <div class="user-card-footer">
                @if($isOwner)
                    <a href="{{ route('profile.edit') }}" class="dg-btn-cta border-0 w-100 justify-content-center text-white text-decoration-none">
                        <i class="bi bi-pencil-square me-1"></i> Edit Profile &amp; Settings
                    </a>
                @else
                    @auth
                        <button class="btn {{ auth()->user()->isFollowing($user) ? 'btn-outline-secondary' : 'btn-primary' }} rounded-pill fw-semibold w-100 py-2 btn-follow-toggle"
                            data-user-id="{{ $user->id }}">
                            @if(auth()->user()->isFollowing($user))
                                <i class="bi bi-person-check me-1"></i> Following
                            @else
                                <i class="bi bi-person-plus me-1"></i> Follow {{ $user->user_name }}
                            @endif
                        </button>
                    @endauth
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Overview, Badges & Activity -->
    <div class="col-xl-8 col-lg-7 d-flex flex-column gap-4">
        <!-- Card 1: Community Overview & Stats -->
        <div class="user-section-card">
            <div class="user-card-header-flex">
                <div class="user-card-header-left">
                    <div class="user-section-icon-box"><i class="bi bi-bar-chart-line"></i></div>
                    <div>
                        <h5 class="user-section-title">Community Overview</h5>
                        <p class="user-section-subtitle">Questions, peer answers, and network impact</p>
                    </div>
                </div>
                <span class="user-section-pill">
                    <i class="bi bi-shield-check"></i> {{ ucfirst($user->level ?? 'newcomer') }} Tier
                </span>
            </div>

            @if($user->bio)
                <div class="user-bio-box">{{ $user->bio }}</div>
            @endif

            <div class="row row-cols-2 row-cols-sm-3 g-3">
                <div class="col">
                    <div class="user-stat-tile">
                        <div class="fw-bold fs-5" style="color: var(--text-primary);">{{ $stats['questions_count'] }}</div>
                        <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Questions</div>
                    </div>
                </div>
                <div class="col">
                    <div class="user-stat-tile">
                        <div class="fw-bold fs-5" style="color: var(--text-primary);">{{ $stats['answers_count'] }}</div>
                        <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Answers</div>
                    </div>
                </div>
                <div class="col">
                    <div class="user-stat-tile">
                        <div class="fw-bold fs-5 text-success">{{ $stats['accepted_answers_count'] }}</div>
                        <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Accepted</div>
                    </div>
                </div>
                <div class="col">
                    <a href="{{ route('users.followers', $user->id) }}" class="text-decoration-none user-stat-link d-block h-100">
                        <div class="user-stat-tile">
                            <div class="fw-bold fs-5" style="color: var(--text-primary);">{{ $user->followers_count }}</div>
                            <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Followers</div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="{{ route('users.following', $user->id) }}" class="text-decoration-none user-stat-link d-block h-100">
                        <div class="user-stat-tile">
                            <div class="fw-bold fs-5" style="color: var(--text-primary);">{{ $user->following_count }}</div>
                            <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Following</div>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <div class="user-stat-tile">
                        <div class="fw-bold fs-5 text-warning">{{ $stats['badges_count'] }}</div>
                        <div class="small" style="color: var(--text-muted); font-size: 0.78rem;">Badges</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Earned Badges -->
        <div class="user-section-card">
            <div class="user-card-header-flex">
                <div class="user-card-header-left">
                    <div class="user-section-icon-box" style="background: rgba(245, 158, 11, 0.14); color: #f59e0b;">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <div>
                        <h5 class="user-section-title">Earned Badges</h5>
                        <p class="user-section-subtitle">Milestones unlocked through community contributions</p>
                    </div>
                </div>
                <span class="profile-meta-chip">{{ $user->badges->count() }} unlocked</span>
            </div>

            @if($user->badges->isNotEmpty())
                <div class="row row-cols-1 row-cols-sm-2 g-3">
                    @foreach($user->badges as $badge)
                        <div class="col">
                            <div class="user-badge-tile">
                                <div class="user-badge-icon">
                                    <i class="{{ $badge->icon ?? 'bi bi-patch-check-fill' }}"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-bold small text-truncate" style="color: var(--text-primary);">{{ $badge->name }}</div>
                                    <div class="small" style="color: var(--text-secondary); font-size: 0.76rem; line-height: 1.35;">{{ $badge->description }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="small mb-0" style="color: var(--text-muted);">No badges earned yet. Ask questions, post helpful answers, and receive upvotes to unlock achievements!</p>
            @endif
        </div>

        <!-- Card 3: Activity & History -->
        <div class="user-section-card">
            <div class="user-card-header-flex mb-3">
                <div class="user-card-header-left">
                    <div class="user-section-icon-box"><i class="bi bi-activity"></i></div>
                    <div>
                        <h5 class="user-section-title">Activity &amp; History</h5>
                        <p class="user-section-subtitle">Recent questions, answers, and reputation changes</p>
                    </div>
                </div>
            </div>

            <ul class="nav profile-pill-tabs mb-3" id="profileTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="questions-tab" data-bs-toggle="tab" data-bs-target="#tab-questions" type="button" role="tab">
                        <i class="bi bi-patch-question me-1"></i>Questions ({{ $questions->total() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="answers-tab" data-bs-toggle="tab" data-bs-target="#tab-answers" type="button" role="tab">
                        <i class="bi bi-chat-dots me-1"></i>Answers ({{ $answers->total() }})
                    </button>
                </li>
                @if($isOwner)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reputation-tab" data-bs-toggle="tab" data-bs-target="#tab-reputation" type="button" role="tab">
                            <i class="bi bi-stars me-1"></i><span class="d-none d-sm-inline">Reputation History</span><span class="d-sm-none">Reputation</span>
                        </button>
                    </li>
                @endif
            </ul>

            <div class="tab-content" id="profileTabContent">
                <!-- Questions Tab -->
                <div class="tab-pane fade show active" id="tab-questions" role="tabpanel">
                    @forelse($questions as $question)
                        <div class="profile-activity-row d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('questions.show', [$question->id, $question->slug]) }}" class="fw-semibold text-decoration-none text-break d-block" style="color: var(--text-primary);">
                                    {{ $question->title }}
                                </a>
                                <div class="d-flex align-items-center flex-wrap gap-2 small mt-1" style="color: var(--text-muted);">
                                    <span>{{ $question->created_at->format('M d, Y') }}</span>
                                    <span>·</span>
                                    <span>{{ $question->category->name }}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="profile-meta-chip">
                                    <i class="bi bi-heart-fill text-danger" style="font-size:0.65rem;"></i> {{ $question->vote_score }} likes
                                </span>
                                <span class="badge rounded-pill {{ $question->is_answered ? 'bg-success' : 'text-secondary border' }}" style="{{ !$question->is_answered ? 'background: var(--bg-secondary);' : '' }}">
                                    {{ $question->answer_count }} answers
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="small py-3 mb-0" style="color: var(--text-muted);">No questions posted yet.</p>
                    @endforelse

                    <div class="mt-3">
                        {{ $questions->links() }}
                    </div>
                </div>

                <!-- Answers Tab -->
                <div class="tab-pane fade" id="tab-answers" role="tabpanel">
                    @forelse($answers as $answer)
                        <div class="profile-activity-row">
                            <a href="{{ route('questions.show', [$answer->question->id, $answer->question->slug]) }}" class="fw-semibold text-decoration-none small d-block mb-1 text-break" style="color: var(--text-primary);">
                                On: {{ $answer->question->title }}
                            </a>
                            <p class="small mb-2 text-truncate" style="color: var(--text-secondary);">{{ Str::limit(strip_tags($answer->answer), 140) }}</p>
                            <div class="d-flex align-items-center flex-wrap gap-2 small" style="color: var(--text-muted);">
                                <span>{{ $answer->created_at->diffForHumans() }}</span>
                                <span>·</span>
                                <span class="profile-meta-chip">
                                    <i class="bi bi-heart-fill text-danger" style="font-size:0.65rem;"></i> {{ $answer->vote_score }} likes
                                </span>
                                @if($answer->is_accepted)
                                    <span class="badge rounded-pill bg-success"><i class="bi bi-check-lg"></i> Accepted</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="small py-3 mb-0" style="color: var(--text-muted);">No answers posted yet.</p>
                    @endforelse

                    <div class="mt-3">
                        {{ $answers->links() }}
                    </div>
                </div>

                <!-- Reputation History Tab -->
                @if($isOwner)
                    <div class="tab-pane fade" id="tab-reputation" role="tabpanel">
                        <div class="d-flex flex-column gap-2">
                            @forelse($reputations as $rep)
                                <div class="profile-rep-row d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                                    <div class="small min-w-0 text-break" style="color: var(--text-primary);">
                                        {{ $rep->reason }}
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                        <span class="badge rounded-pill {{ $rep->points >= 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $rep->points >= 0 ? '+' . $rep->points : $rep->points }}
                                        </span>
                                        <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $rep->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="small py-3 mb-0" style="color: var(--text-muted);">No reputation transactions recorded yet.</p>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
