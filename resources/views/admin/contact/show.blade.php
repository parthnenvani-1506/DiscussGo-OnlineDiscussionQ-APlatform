@extends('layouts.admin')

@section('title', 'Read Message - DiscussHub Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <!-- Header & Back Navigation -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="user-avatar-tiny" style="width: 42px; height: 42px; font-size: 16px; border-radius: 12px;">
                    {{ strtoupper(substr($contact->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="fw-bold mb-0" style="color: var(--admin-text-primary); font-size: 1.35rem; letter-spacing: -0.3px;">
                        Message from {{ $contact->name }}
                    </h2>
                    <p class="small text-muted mb-0 mt-0.5">
                        <a href="mailto:{{ $contact->email }}" class="text-decoration-none text-muted fw-medium">{{ $contact->email }}</a>
                        <span>· <i class="bi bi-clock me-1"></i>{{ $contact->created_at->format('M d, Y · H:i') }} ({{ $contact->created_at->diffForHumans() }})</span>
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.contact.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 shadow-none fw-medium d-inline-flex align-items-center">
                <i class="bi bi-arrow-left fs-6 me-2"></i>
                <span>Back to Messages</span>
            </a>
        </div>

        <!-- Message Card -->
        <div class="dg-card overflow-hidden mb-4">
            <div class="dash-card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="dash-card-icon blue"><i class="bi bi-envelope-open"></i></div>
                    <h5 class="fw-bold mb-0" style="font-size: 15px; color: var(--admin-text-primary);">
                        Subject: {{ $contact->subject }}
                    </h5>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">
                    <i class="bi bi-check2-circle me-1"></i>Read
                </span>
            </div>

            <div class="p-4">
                <!-- Message Body -->
                <div class="p-3.5 rounded-3 border mb-4" style="background: var(--admin-canvas-bg); font-size: 14px; line-height: 1.7; color: var(--admin-text-primary);">
                    {!! nl2br(e($contact->message)) !!}
                </div>

                <!-- Action Footer -->
                <div class="d-flex align-items-center justify-content-between pt-3 border-top flex-wrap gap-2">
                    <a href="mailto:{{ $contact->email }}?subject=Re: {{ urlencode($contact->subject ?? 'Inquiry') }}" class="btn btn-sm btn-primary text-white rounded-pill px-4 py-1.5 shadow-none fw-medium d-inline-flex align-items-center">
                        <i class="bi bi-reply-fill fs-6 me-2"></i>
                        <span>Reply via Email</span>
                    </a>

                    <form action="{{ route('admin.contact.destroy', $contact) }}" method="POST" onsubmit="return confirm('Delete this message permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1.5 shadow-none fw-medium d-inline-flex align-items-center">
                            <i class="bi bi-trash fs-6 me-2"></i>
                            <span>Delete Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
