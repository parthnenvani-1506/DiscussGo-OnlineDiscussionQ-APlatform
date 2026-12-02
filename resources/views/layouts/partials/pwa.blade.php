<!-- PWA Bottom Floating Install Suggestion Banner -->
<div id="pwaInstallToastBanner" class="pwa-install-banner" style="display: none;" role="region" aria-label="Install DiscussHub App">
    <div class="pwa-install-content">
        <div class="pwa-install-icon-wrap">
            <img src="{{ asset('favicon.png') }}" alt="DiscussHub" class="pwa-install-brand-img">
        </div>
        <div class="pwa-install-info">
            <div class="pwa-install-title">Install DiscussHub</div>
            <div class="pwa-install-desc">Add to Home Screen for fast standalone access &amp; smooth offline loading</div>
        </div>
    </div>
    <div class="pwa-install-actions">
        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1" onclick="triggerPwaInstall()">
            <i class="bi bi-download"></i>
            <span>Install</span>
        </button>
        <button type="button" class="pwa-install-dismiss" onclick="dismissPwaBanner()" title="Dismiss" aria-label="Dismiss install banner">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
</div>

<!-- iOS Safari Add to Home Screen Modal -->
<div class="modal fade" id="iosInstallModal" tabindex="-1" aria-labelledby="iosInstallTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 410px;">
        <div class="modal-content border-0 shadow-lg pwa-ios-modal-content">
            <div class="modal-header border-0 pb-0 justify-content-end">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pt-1 pb-4 px-4">
                <div class="pwa-ios-logo-box mx-auto mb-3">
                    <img src="{{ asset('favicon.png') }}" alt="DiscussHub" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <h5 class="fw-bold mb-2 pwa-ios-title" id="iosInstallTitle">Install on your iPhone / iPad</h5>
                <p class="small mb-4 pwa-ios-subtitle" style="line-height: 1.45;">
                    Install DiscussHub as a standalone app on your home screen for full-screen performance:
                </p>

                <div class="pwa-ios-steps text-start mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3 small">
                        <span class="pwa-ios-step-num">1</span>
                        <span>Tap the <strong>Share</strong> button <i class="bi bi-box-arrow-up text-primary mx-1"></i> in Safari's toolbar.</span>
                    </div>
                    <div class="d-flex align-items-center gap-3 small">
                        <span class="pwa-ios-step-num">2</span>
                        <span>Scroll down and tap <strong>Add to Home Screen</strong> <i class="bi bi-plus-square text-primary mx-1"></i>.</span>
                    </div>
                </div>

                <button type="button" class="btn btn-primary rounded-pill w-100 fw-semibold py-2" data-bs-dismiss="modal" onclick="dismissPwaBanner()">
                    Got It
                </button>
            </div>
        </div>
    </div>
</div>
