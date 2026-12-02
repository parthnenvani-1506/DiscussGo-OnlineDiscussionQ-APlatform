/**
 * DiscussHub - Frontend Application Core Script
 */

// Base URL helper — reads from meta tag set by Laravel
function url(path) {
    const base = document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '';
    return base + '/' + path.replace(/^\//, '');
}

document.addEventListener('DOMContentLoaded', () => {
    // 0. Dynamic Preloader Management
    initPreloader();

    // 1. Theme Management (Light / Dark mode)
    initTheme();

    // 2. AJAX Voting System
    initVoting();

    // 3. AJAX Bookmarking
    initBookmarks();

    // 4. AI Duplicate Detection & Tag Suggestions
    initAIQuestionAssistance();

    // 5. AI Answer Summarizer
    initAISummarizer();

    // 6. Flash Alerts Auto-dismiss
    initFlashAlerts();

    // 7. 3D Navbar Motion & Keyboard Shortcuts
    initNavbarMotion();

    // 8. Runtime Navbar Live Search (Multi-Category Autocomplete)
    initNavbarLiveSearch();

    // 9. Reputation Badge Number Formatting + Tooltips
    initReputationBadges();

    // 10. Universal In-Page Realtime Search & Filter Engine
    initUniversalRealtimeSearch();

    // 11. 3D Hero Isometric Physics & Interactive Showcase Motion
    initHeroInteractiveMotion();

    // 12. Full Question Card Clickable Navigation
    initQuestionCardNavigation();

    // 13. Smart Sticky Sidebar (Natural Scroll & Bottom End-Lock Engine)
    initSmartStickySidebar();

    // 14. Progressive Web App (PWA) Service Worker & Install Suggestion
    initPwaInstallation();
});

/* ==========================================================================
   Hero 3D Isometric Interactive Motion & Parallax Physics Engine
   ========================================================================== */
function initHeroInteractiveMotion() {
    const scene = document.getElementById('hero-3d-scene');
    const card = document.getElementById('hero-3d-card');
    const chipTop = document.getElementById('chip-top');
    const chipBottom = document.getElementById('chip-bottom');
    const demoLikeBtn = document.getElementById('hero-demo-like-btn');
    const demoLikeCount = document.getElementById('hero-demo-like-count');

    if (!scene || !card) return;

    let isHovering = false;
    let rafId = null;

    // Smooth Spring physics values
    let currentX = -8;
    let currentY = 4;
    let targetX = -8;
    let targetY = 4;

    function onMouseMove(e) {
        if (window.innerWidth < 992) return;
        const rect = scene.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        // Calculate rotation angles (range -12deg to +12deg)
        targetY = ((x - centerX) / centerX) * 14;
        targetX = -((y - centerY) / centerY) * 12;

        // Dynamic specular highlight coords in percentage
        const mousePercentX = ((x / rect.width) * 100).toFixed(1);
        const mousePercentY = ((y / rect.height) * 100).toFixed(1);
        card.style.setProperty('--mouse-x', `${mousePercentX}%`);
        card.style.setProperty('--mouse-y', `${mousePercentY}%`);

        if (!isHovering) {
            isHovering = true;
            loop();
        }
    }

    function loop() {
        if (!isHovering) return;

        // Eased interpolation (lerp)
        currentX += (targetX - currentX) * 0.12;
        currentY += (targetY - currentY) * 0.12;

        card.style.transform = `rotateX(${currentX.toFixed(2)}deg) rotateY(${currentY.toFixed(2)}deg) translateZ(16px)`;

        if (chipTop) {
            const shiftX = (currentY * 0.4).toFixed(1);
            const shiftY = (-currentX * 0.4).toFixed(1);
            chipTop.style.transform = `translate3d(${shiftX}px, ${shiftY}px, 45px) rotate(2deg)`;
        }

        if (chipBottom) {
            const shiftX = (-currentY * 0.35).toFixed(1);
            const shiftY = (currentX * 0.35).toFixed(1);
            chipBottom.style.transform = `translate3d(${shiftX}px, ${shiftY}px, 35px) rotate(-2deg)`;
        }

        rafId = requestAnimationFrame(loop);
    }

    function onMouseLeave() {
        isHovering = false;
        if (rafId) cancelAnimationFrame(rafId);

        card.style.transition = 'transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.6s ease';
        card.style.transform = 'rotateY(-8deg) rotateX(4deg) translateZ(10px)';

        if (chipTop) {
            chipTop.style.transition = 'transform 0.6s ease';
            chipTop.style.transform = 'translateZ(40px) rotate(2deg)';
        }

        if (chipBottom) {
            chipBottom.style.transition = 'transform 0.6s ease';
            chipBottom.style.transform = 'translateZ(30px) rotate(-2deg)';
        }

        setTimeout(() => {
            card.style.transition = '';
            if (chipTop) chipTop.style.transition = '';
            if (chipBottom) chipBottom.style.transition = '';
        }, 600);
    }

    scene.addEventListener('mousemove', onMouseMove, { passive: true });
    scene.addEventListener('mouseleave', onMouseLeave);

    // Interactive Demo Like Simulation Button
    if (demoLikeBtn && demoLikeCount) {
        let isLiked = false;
        let likes = 48;

        demoLikeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            isLiked = !isLiked;
            likes = isLiked ? 49 : 48;
            demoLikeCount.textContent = likes;

            const icon = demoLikeBtn.querySelector('i');
            if (isLiked) {
                demoLikeBtn.style.color = '#ef4444';
                if (icon) icon.className = 'bi bi-heart-fill text-danger hero-heart-icon';
                if (window.showToast) {
                    showToast('Liked demo solution (+1)', 'success');
                }
            } else {
                demoLikeBtn.style.color = '#f87171';
                if (window.showToast) {
                    showToast('Removed like from demo', 'info');
                }
            }
        });
    }
}

/* ==========================================================================
   0. 3D Navbar Motion & Micro-Interactions
   ========================================================================== */
function initNavbarMotion() {
    const navbar = document.querySelector('.dg-navbar');
    const searchInput = document.querySelector('.dg-search-input');
    const brand = document.querySelector('.dg-brand');
    const brandLogo = document.querySelector('.dg-brand-logo');

    // 1. Dynamic Scroll Compaction & Elevation
    if (navbar) {
        const handleScroll = () => {
            if (window.scrollY > 15) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();
    }

    // 2. Global Keyboard Shortcut for Search (Ctrl+K or /)
    if (searchInput) {
        document.addEventListener('keydown', (e) => {
            // Ignore if active in another input/textarea
            const tag = document.activeElement?.tagName.toLowerCase();
            const isEditing = tag === 'input' || tag === 'textarea' || document.activeElement?.isContentEditable;

            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            } else if (e.key === '/' && !isEditing) {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }

    // 3. Mobile Drawer Auto-Close on Link Click
    const mobileCollapse = document.getElementById('navbarContent');
    if (mobileCollapse && window.bootstrap) {
        const navLinks = mobileCollapse.querySelectorAll('.nav-link, .dg-btn-cta, .dropdown-item');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                const bsCollapse = bootstrap.Collapse.getInstance(mobileCollapse);
                if (bsCollapse && window.innerWidth < 992) {
                    bsCollapse.hide();
                }
            });
        });
    }
}

/* ==========================================================================
   0.1 Runtime Navbar Live Search (Categories, Questions, Answers, Tags, Users)
   ========================================================================== */
function initNavbarLiveSearch() {
    const searchWrapper = document.querySelector('.dg-search-wrapper');
    const searchInput = document.getElementById('dg-search-input');
    const dropdown = document.getElementById('dg-search-dropdown');
    const resultsContent = document.getElementById('dg-search-results-content');
    const spinner = document.getElementById('dg-search-spinner');
    const clearBtn = document.getElementById('dg-search-clear-btn');
    const kbd = searchWrapper ? searchWrapper.querySelector('.dg-search-kbd') : null;

    if (!searchInput || !dropdown || !resultsContent) return;

    let abortController = null;
    let debounceTimer = null;
    let selectedIndex = -1;

    // Safe HTML Escaper
    function escapeHtml(text) {
        if (!text) return '';
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    // Match Highlighter
    function highlightMatch(text, query) {
        if (!text) return '';
        if (!query) return escapeHtml(text);
        const cleanQuery = query.replace(/[#@]/g, '').trim();
        if (!cleanQuery) return escapeHtml(text);

        const escapedText = escapeHtml(text);
        const regex = new RegExp(`(${cleanQuery.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
        return escapedText.replace(regex, '<span class="dg-search-highlight">$1</span>');
    }

    function showDropdown() {
        dropdown.classList.remove('d-none');
        searchInput.setAttribute('aria-expanded', 'true');
    }

    function hideDropdown() {
        dropdown.classList.add('d-none');
        searchInput.setAttribute('aria-expanded', 'false');
        selectedIndex = -1;
    }

    function getSelectableItems() {
        return dropdown.querySelectorAll('.dg-search-item, .dg-search-footer');
    }

    function updateSelection() {
        const items = getSelectableItems();
        items.forEach((item, idx) => {
            if (idx === selectedIndex) {
                item.classList.add('is-selected');
                item.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            } else {
                item.classList.remove('is-selected');
            }
        });
    }

    function updateClearButtonState() {
        if (clearBtn) {
            if (searchInput.value.trim().length > 0) {
                clearBtn.classList.remove('d-none');
                if (kbd) kbd.classList.add('d-none');
            } else {
                clearBtn.classList.add('d-none');
                if (kbd) kbd.classList.remove('d-none');
            }
        }
    }

    // Execute Live Search Request
    async function performSearch(query) {
        const trimmed = query.trim();
        if (trimmed.length === 0) {
            hideDropdown();
            if (spinner) spinner.classList.add('d-none');
            return;
        }

        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();

        if (spinner) spinner.classList.remove('d-none');

        try {
            const liveSearchEndpoint = url('search/live') + '?q=' + encodeURIComponent(trimmed);
            const res = await fetch(liveSearchEndpoint, {
                signal: abortController.signal,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            const data = await res.json();
            renderResults(data);
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.warn('[DiscussHub Search] Live search failed:', err);
            }
        } finally {
            if (spinner) spinner.classList.add('d-none');
        }
    }

    // Render grouped categories, questions, answers, tags, and users
    function renderResults(data) {
        selectedIndex = -1;
        const q = data.query || '';

        if (data.total_count === 0) {
            resultsContent.innerHTML = `
                <div class="dg-search-empty">
                    <i class="bi bi-search dg-search-empty-icon"></i>
                    <div class="dg-search-empty-text">No matches found for "<strong>${escapeHtml(q)}</strong>"</div>
                    <div class="dg-search-empty-sub">Press <kbd>Enter ↵</kbd> to perform a full discussion search</div>
                </div>
                <a href="${data.full_search_url}" class="dg-search-footer">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-arrow-right-circle"></i>
                        <span>Search everything for "<strong>${escapeHtml(q)}</strong>"</span>
                    </div>
                    <kbd>Enter ↵</kbd>
                </a>
            `;
            showDropdown();
            return;
        }

        let html = '';

        // 1. Categories
        if (data.categories && data.categories.length > 0) {
            html += `
                <div class="dg-search-section">
                    <div class="dg-search-header dg-header-cat">
                        <span class="dg-search-header-icon"><i class="bi bi-grid-fill"></i></span>
                        <span>Categories</span>
                    </div>
            `;
            data.categories.forEach(cat => {
                html += `
                    <a href="${cat.url}" class="dg-search-item" data-type="category" role="option">
                        <span class="dg-search-item-icon"><i class="bi bi-folder2-open"></i></span>
                        <div class="dg-search-item-info">
                            <div class="dg-search-item-title">${highlightMatch(cat.name, q)}</div>
                            <div class="dg-search-item-sub">${escapeHtml(cat.description || 'Topic Category')}</div>
                        </div>
                        <span class="dg-search-item-badge badge-primary">${cat.questions_count} Qs</span>
                    </a>
                `;
            });
            html += `</div>`;
        }

        // 2. Questions
        if (data.questions && data.questions.length > 0) {
            html += `
                <div class="dg-search-section">
                    <div class="dg-search-header dg-header-question">
                        <span class="dg-search-header-icon"><i class="bi bi-patch-question-fill"></i></span>
                        <span>Questions</span>
                    </div>
            `;
            data.questions.forEach(question => {
                const statusBadge = question.is_answered
                    ? `<span class="dg-search-item-badge badge-success"><i class="bi bi-check-circle-fill"></i> Solved</span>`
                    : `<span class="dg-search-item-badge badge-warning">${question.answer_count} answers</span>`;

                html += `
                    <a href="${question.url}" class="dg-search-item" data-type="question" role="option">
                        <span class="dg-search-item-icon"><i class="bi bi-chat-square-text"></i></span>
                        <div class="dg-search-item-info">
                            <div class="dg-search-item-title">${highlightMatch(question.title, q)}</div>
                            <div class="dg-search-item-sub">${question.category ? escapeHtml(question.category) + ' • ' : ''}by ${escapeHtml(question.user_name)}</div>
                        </div>
                        ${statusBadge}
                    </a>
                `;
            });
            html += `</div>`;
        }

        // 3. Answers
        if (data.answers && data.answers.length > 0) {
            html += `
                <div class="dg-search-section">
                    <div class="dg-search-header dg-header-answer">
                        <span class="dg-search-header-icon"><i class="bi bi-chat-left-quote-fill"></i></span>
                        <span>Answers</span>
                    </div>
            `;
            data.answers.forEach(ans => {
                const badge = ans.is_accepted 
                    ? `<span class="dg-search-item-badge badge-success"><i class="bi bi-check2-all"></i> Accepted</span>`
                    : `<span class="dg-search-item-badge">${ans.vote_score} votes</span>`;

                html += `
                    <a href="${ans.url}" class="dg-search-item" data-type="answer" role="option">
                        <span class="dg-search-item-icon"><i class="bi bi-quote"></i></span>
                        <div class="dg-search-item-info">
                            <div class="dg-search-item-title">${highlightMatch(ans.snippet, q)}</div>
                            <div class="dg-search-item-sub">In: ${escapeHtml(ans.question_title)} • by ${escapeHtml(ans.user_name)}</div>
                        </div>
                        ${badge}
                    </a>
                `;
            });
            html += `</div>`;
        }

        // 4. Hashtags / Tags
        if (data.hashtags && data.hashtags.length > 0) {
            html += `
                <div class="dg-search-section">
                    <div class="dg-search-header dg-header-tag">
                        <span class="dg-search-header-icon"><i class="bi bi-hash"></i></span>
                        <span>Hashtags & Tags</span>
                    </div>
            `;
            data.hashtags.forEach(tag => {
                html += `
                    <a href="${tag.url}" class="dg-search-item" data-type="tag" role="option">
                        <span class="dg-search-item-icon"><i class="bi bi-tag-fill"></i></span>
                        <div class="dg-search-item-info">
                            <div class="dg-search-item-title">#${highlightMatch(tag.name, q)}</div>
                            <div class="dg-search-item-sub">${escapeHtml(tag.slug)}</div>
                        </div>
                        <span class="dg-search-item-badge badge-primary">${tag.usage_count} questions</span>
                    </a>
                `;
            });
            html += `</div>`;
        }

        // 5. Users
        if (data.users && data.users.length > 0) {
            html += `
                <div class="dg-search-section">
                    <div class="dg-search-header dg-header-user">
                        <span class="dg-search-header-icon"><i class="bi bi-people-fill"></i></span>
                        <span>Users</span>
                    </div>
            `;
            data.users.forEach(u => {
                const avatarMarkup = u.avatar_url 
                    ? `<img src="${u.avatar_url}" class="dg-search-item-avatar" alt="${escapeHtml(u.user_name)}">`
                    : `<span class="dg-search-item-initial">${escapeHtml(u.initial)}</span>`;

                html += `
                    <a href="${u.url}" class="dg-search-item" data-type="user" role="option">
                        ${avatarMarkup}
                        <div class="dg-search-item-info">
                            <div class="dg-search-item-title">@${highlightMatch(u.user_name, q)}</div>
                            <div class="dg-search-item-sub">${escapeHtml(u.level)} • ${escapeHtml(u.role)}</div>
                        </div>
                        <span class="dg-search-item-badge"><i class="bi bi-stars text-warning"></i> ${u.reputation} rep</span>
                    </a>
                `;
            });
            html += `</div>`;
        }

        // Full Search Footer
        html += `
            <a href="${data.full_search_url}" class="dg-search-footer">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-arrow-right-circle"></i>
                    <span>See all results for "<strong>${escapeHtml(q)}</strong>"</span>
                </div>
                <kbd>Enter ↵</kbd>
            </a>
        `;

        resultsContent.innerHTML = html;
        showDropdown();
    }

    // Input Typing Handler with Debounce
    searchInput.addEventListener('input', (e) => {
        const val = e.target.value;
        updateClearButtonState();

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            performSearch(val);
        }, 220);
    });

    // Input Focus Handler (Reopen if query exists)
    searchInput.addEventListener('focus', () => {
        updateClearButtonState();
        if (searchInput.value.trim().length > 0 && resultsContent.children.length > 0) {
            showDropdown();
        }
    });

    // Clear Button Click
    if (clearBtn) {
        clearBtn.addEventListener('click', (e) => {
            e.preventDefault();
            searchInput.value = '';
            updateClearButtonState();
            hideDropdown();
            searchInput.focus();
        });
    }

    // Keyboard Navigation (Arrow Keys, Enter, Esc)
    searchInput.addEventListener('keydown', (e) => {
        const isVisible = !dropdown.classList.contains('d-none');

        if (e.key === 'ArrowDown') {
            if (!isVisible) {
                if (searchInput.value.trim().length > 0) performSearch(searchInput.value);
                return;
            }
            e.preventDefault();
            const items = getSelectableItems();
            if (items.length === 0) return;

            selectedIndex++;
            if (selectedIndex >= items.length) selectedIndex = 0;
            updateSelection();
        } else if (e.key === 'ArrowUp') {
            if (!isVisible) return;
            e.preventDefault();
            const items = getSelectableItems();
            if (items.length === 0) return;

            selectedIndex--;
            if (selectedIndex < 0) selectedIndex = items.length - 1;
            updateSelection();
        } else if (e.key === 'Enter') {
            if (isVisible && selectedIndex >= 0) {
                const items = getSelectableItems();
                if (items[selectedIndex]) {
                    e.preventDefault();
                    items[selectedIndex].click();
                }
            }
        } else if (e.key === 'Escape') {
            if (isVisible) {
                e.preventDefault();
                hideDropdown();
            }
        }
    });

    // Dismiss Dropdown on Click Outside
    document.addEventListener('click', (e) => {
        if (!searchWrapper.contains(e.target)) {
            hideDropdown();
        }
    });
}

/* ==========================================================================
   0.2 Universal In-Page Realtime Search & Filter Engine
   ========================================================================== */
function initUniversalRealtimeSearch() {
    const realtimeForms = document.querySelectorAll('.dg-realtime-search-form');
    if (!realtimeForms.length) return;

    realtimeForms.forEach(form => {
        const textInputs = form.querySelectorAll('input[type="text"], input[type="search"], .dg-realtime-input');
        const selectInputs = form.querySelectorAll('select');
        let resultsContainer = document.getElementById('dg-realtime-results-container');
        
        let abortController = null;
        let debounceTimer = null;

        async function fetchRealtimeResults(targetUrl) {
            if (!resultsContainer) {
                resultsContainer = document.getElementById('dg-realtime-results-container');
            }
            if (!resultsContainer) return;

            if (abortController) {
                abortController.abort();
            }
            abortController = new AbortController();

            resultsContainer.classList.add('dg-realtime-loading');

            try {
                const res = await fetch(targetUrl, {
                    signal: abortController.signal,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html, application/xhtml+xml'
                    }
                });

                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                const htmlText = await res.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(htmlText, 'text/html');

                const newContainer = doc.getElementById('dg-realtime-results-container');
                if (newContainer && resultsContainer) {
                    resultsContainer.innerHTML = newContainer.innerHTML;
                }

                // Update search heading if present (e.g. "Showing X discussions")
                const oldHeading = document.querySelector('.col-lg-8 .mb-4 p, .d-flex.align-items-center.justify-content-between p');
                const newHeading = doc.querySelector('.col-lg-8 .mb-4 p, .d-flex.align-items-center.justify-content-between p');
                if (oldHeading && newHeading) {
                    oldHeading.innerHTML = newHeading.innerHTML;
                }

                // Update browser URL without reload
                window.history.replaceState(null, '', targetUrl);

                // Re-bind likes/votes or tooltips if any
                initVoting();
                initBookmarks();
                initReputationBadges();
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.warn('[Realtime Search] Fetch error:', err);
                }
            } finally {
                if (resultsContainer) {
                    resultsContainer.classList.remove('dg-realtime-loading');
                }
            }
        }

        function triggerSearch() {
            const formData = new FormData(form);
            const params = new URLSearchParams();

            for (const [key, val] of formData.entries()) {
                if (val !== '') {
                    params.append(key, val);
                }
            }

            const action = form.getAttribute('action') || window.location.pathname;
            const targetUrl = action + (params.toString() ? '?' + params.toString() : '');
            fetchRealtimeResults(targetUrl);
        }

        // Debounced text input
        textInputs.forEach(input => {
            input.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(triggerSearch, 260);
            });

            // Prevent form submit reload on Enter key press
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(debounceTimer);
                    triggerSearch();
                }
            });
        });

        // Instant select filter change
        selectInputs.forEach(select => {
            select.addEventListener('change', () => {
                clearTimeout(debounceTimer);
                triggerSearch();
            });
        });

        // Prevent standard form submission
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            clearTimeout(debounceTimer);
            triggerSearch();
        });
    });

    // Delegate pagination link clicks inside realtime containers for AJAX pagination
    document.addEventListener('click', (e) => {
        const pageLink = e.target.closest('#dg-realtime-results-container .pagination a.page-link');
        if (pageLink && pageLink.href) {
            e.preventDefault();
            const resultsContainer = document.getElementById('dg-realtime-results-container');
            if (!resultsContainer) return;

            resultsContainer.classList.add('dg-realtime-loading');
            fetch(pageLink.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html, application/xhtml+xml'
                }
            })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContainer = doc.getElementById('dg-realtime-results-container');
                if (newContainer) {
                    resultsContainer.innerHTML = newContainer.innerHTML;
                    window.history.pushState(null, '', pageLink.href);
                    resultsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    initVoting();
                    initBookmarks();
                    initReputationBadges();
                }
            })
            .catch(err => console.warn('[Realtime Pagination Error]', err))
            .finally(() => {
                if (resultsContainer) {
                    resultsContainer.classList.remove('dg-realtime-loading');
                }
            });
        }
    });
}

/* ==========================================================================
   1. Theme Management
   ========================================================================== */
function initTheme() {
    const themeToggleBtn = document.getElementById('theme-toggle-btn');
    const htmlElement = document.documentElement;

    // Check saved preference or default to clean light mode
    const savedTheme = localStorage.getItem('discusshub_theme') || 'light';

    htmlElement.setAttribute('data-theme', savedTheme);
    htmlElement.setAttribute('data-bs-theme', savedTheme);
    updateThemeIcon(savedTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-bs-theme') || 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            htmlElement.setAttribute('data-theme', newTheme);
            htmlElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('discusshub_theme', newTheme);
            updateThemeIcon(newTheme);
        });
    }
}

function updateThemeIcon(theme) {
    const icon = document.getElementById('theme-toggle-icon');
    if (icon) {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill text-secondary';
    }
}

/* ==========================================================================
   2. AJAX Like System (Quora-style — hearts only, no downvote)
   ========================================================================== */
function initVoting() {
    document.querySelectorAll('.btn-like').forEach(button => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();
            const btn = e.currentTarget;
            const likeableType = btn.dataset.type;
            const likeableId   = btn.dataset.id;
            const countEl      = btn.querySelector('.like-count');
            const iconEl       = btn.querySelector('i');
            const csrfToken    = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                const response = await fetch(url('/like'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        likeable_type: likeableType,
                        likeable_id:   likeableId,
                    })
                });

                if (response.status === 401) {
                    window.location.href = '/login';
                    return;
                }

                const data = await response.json();

                if (response.ok && data.success) {
                    // Update count
                    if (countEl) countEl.textContent = data.new_count;

                    // Toggle heart icon
                    if (data.liked) {
                        btn.classList.add('liked');
                        if (iconEl) { iconEl.className = 'bi bi-heart-fill'; }
                        showToast('Liked!', 'success');
                    } else {
                        btn.classList.remove('liked');
                        if (iconEl) { iconEl.className = 'bi bi-heart'; }
                        showToast('Like removed.', 'info');
                    }
                } else {
                    showToast(data.error || 'Unable to register like.', 'warning');
                }
            } catch (err) {
                console.error(err);
                showToast('Network error.', 'danger');
            }
        });
    });
}

/* ==========================================================================
   3. AJAX Bookmarking
   ========================================================================== */
function initBookmarks() {
    document.querySelectorAll('.btn-bookmark-toggle').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const questionId = btn.dataset.questionId;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                const response = await fetch(url('/bookmarks/toggle'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ question_id: questionId })
                });

                if (response.status === 401) {
                    window.location.href = '/login';
                    return;
                }

                const data = await response.json();

                if (data.success) {
                    const icon = btn.querySelector('i');
                    const text = btn.querySelector('.bookmark-text');

                    if (data.bookmarked) {
                        if (icon) icon.className = 'bi bi-bookmark-fill text-primary';
                        if (text) text.textContent = 'Saved';
                        btn.classList.add('bookmarked');
                        showToast('Question saved to bookmarks!', 'success');
                    } else {
                        if (icon) icon.className = 'bi bi-bookmark';
                        if (text) text.textContent = 'Save';
                        btn.classList.remove('bookmarked');
                        showToast('Removed from bookmarks.', 'info');
                    }
                }
            } catch (err) {
                console.error(err);
                showToast('Failed to toggle bookmark.', 'danger');
            }
        });
    });
}

/* ==========================================================================
   4. AI Question Creation Assistant (Duplicates, Tags, Quality Score)
   ========================================================================== */
function initAIQuestionAssistance() {
    const titleInput = document.getElementById('question-title-input');
    const descInput = document.getElementById('question-desc-input');
    const duplicateBox = document.getElementById('ai-duplicate-results');
    const tagSuggestionBox = document.getElementById('ai-suggested-tags-box');
    const qualityScoreBar = document.getElementById('ai-quality-score-bar');
    const qualityScoreText = document.getElementById('ai-quality-score-text');
    const qualityTipsList = document.getElementById('ai-quality-tips-list');

    if (!titleInput) return;

    let debounceTimer;

    const performAIChecks = () => {
        const title = titleInput.value.trim();
        const desc = descInput ? descInput.value.trim() : '';

        if (title.length < 6) {
            if (duplicateBox) duplicateBox.classList.add('d-none');
            return;
        }

        // 1. Duplicate Check
        fetch(url('/api/ai/check-duplicate'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ title: title, description: desc })
        })
        .then(res => res.json())
        .then(data => {
            if (!duplicateBox) return;

            if (data.similar_questions && data.similar_questions.length > 0) {
                duplicateBox.classList.remove('d-none');
                let html = `
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-bold text-secondary small"><i class="bi bi-diagram-3 text-primary me-1"></i> Similar Discussions Found (${data.similar_questions.length})</span>
                        ${data.is_duplicate ? '<span class="badge bg-danger">Potential Duplicate (' + data.max_score + '%)</span>' : ''}
                    </div>
                    <ul class="list-unstyled mb-0 small">
                `;

                data.similar_questions.forEach(q => {
                    html += `
                        <li class="py-1 d-flex align-items-center justify-content-between border-bottom">
                            <a href="${q.url}" target="_blank" class="text-decoration-none text-truncate me-2">${q.title}</a>
                            <span class="badge bg-light text-dark border">${q.similarity}% match</span>
                        </li>
                    `;
                });

                html += `</ul>`;
                duplicateBox.innerHTML = html;
            } else {
                duplicateBox.classList.add('d-none');
            }
        })
        .catch(console.error);

        // 2. Tag Suggestions
        if (tagSuggestionBox) {
            fetch(url('/api/ai/suggest-tags'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ title: title, description: desc })
            })
            .then(res => res.json())
            .then(data => {
                if (data.tags && data.tags.length > 0) {
                    tagSuggestionBox.classList.remove('d-none');
                    let tagHtml = `<span class="small fw-bold text-secondary me-2"><i class="bi bi-tags text-primary"></i> Suggested Tags:</span>`;
                    data.tags.forEach(t => {
                        tagHtml += `
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 me-1 mb-1 btn-add-tag rounded-pill" data-tag-id="${t.id}" data-tag-name="${t.name}">
                                + #${t.name}
                            </button>
                        `;
                    });
                    tagSuggestionBox.innerHTML = tagHtml;

                    // Bind tag click handlers
                    tagSuggestionBox.querySelectorAll('.btn-add-tag').forEach(tagBtn => {
                        tagBtn.addEventListener('click', () => {
                            const tagSelect = document.getElementById('tags-select');
                            if (tagSelect) {
                                const option = tagSelect.querySelector(`option[value="${tagBtn.dataset.tagId}"]`);
                                if (option) {
                                    option.selected = true;
                                    tagBtn.classList.remove('btn-outline-primary');
                                    tagBtn.classList.add('btn-primary', 'disabled');
                                }
                            }
                        });
                    });
                }
            })
            .catch(console.error);
        }

        // 3. Realtime Quality Evaluator
        if (qualityScoreBar && qualityScoreText) {
            fetch(url('/api/ai/quality-check'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ title: title, description: desc })
            })
            .then(res => res.json())
            .then(data => {
                const score = data.score || 50;
                qualityScoreBar.style.width = score + '%';
                qualityScoreBar.className = 'progress-bar ' + (score >= 80 ? 'bg-success' : (score >= 50 ? 'bg-primary' : 'bg-warning'));
                qualityScoreText.textContent = `${score}/100`;

                if (qualityTipsList && data.tips) {
                    if (data.tips.length > 0) {
                        qualityTipsList.innerHTML = data.tips.map(t => `<li class="small text-muted"><i class="bi bi-info-circle text-primary me-1"></i> ${t}</li>`).join('');
                    } else {
                        qualityTipsList.innerHTML = '<li class="small text-success"><i class="bi bi-check-circle-fill me-1"></i> Excellent question structure! Ready to publish.</li>';
                    }
                }
            })
            .catch(console.error);
        }
    };

    titleInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(performAIChecks, 600);
    });

    if (descInput) {
        descInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(performAIChecks, 800);
        });
    }
}

/* ==========================================================================
   5. AI Answer Summarization Trigger
   ========================================================================== */
function initAISummarizer() {
    const summarizeBtn = document.getElementById('btn-generate-ai-summary');
    const summaryContainer = document.getElementById('ai-summary-content');
    const summarySpinner = document.getElementById('ai-summary-spinner');

    if (!summarizeBtn || !summaryContainer) return;

    summarizeBtn.addEventListener('click', async () => {
        const questionId = summarizeBtn.dataset.questionId;
        summarizeBtn.disabled = true;
        if (summarySpinner) summarySpinner.classList.remove('d-none');

        try {
            const response = await fetch(url(`/api/ai/summarize/${questionId}?force=1`), {
                headers: { 'Accept': 'application/json' }
            });

            const data = await response.json();

            if (data.success) {
                summaryContainer.innerHTML = `<p class="mb-0 text-secondary">${data.summary}</p>`;
                showToast('AI Summary generated successfully!', 'success');
            } else {
                showToast(data.message || 'Could not summarize answers.', 'warning');
            }
        } catch (err) {
            console.error(err);
            showToast('AI service currently unavailable.', 'danger');
        } finally {
            summarizeBtn.disabled = false;
            if (summarySpinner) summarySpinner.classList.add('d-none');
        }
    });
}

/* ==========================================================================
   6. Notification Toast Helper (MKS-1 Style)
   ========================================================================== */
function showToast(message, type = 'success') {
    let container = document.getElementById('dg-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'dg-toast-container';
        document.body.appendChild(container);
    }

    const normalizedType = type === 'error' ? 'danger' : (['success', 'danger', 'warning', 'info'].includes(type) ? type : 'success');

    const svgMap = {
        success: '<svg viewBox="0 0 24 24" class="dg-toast-svg" fill="none"><path d="M4.5 12.75l6 6 9-13.5" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        danger: '<svg viewBox="0 0 24 24" class="dg-toast-svg" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
        warning: '<svg viewBox="0 0 24 24" class="dg-toast-svg" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        info: '<svg viewBox="0 0 24 24" class="dg-toast-svg" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
    };

    const toast = document.createElement('div');
    toast.className = `dg-toast is-${normalizedType}`;
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');

    toast.innerHTML = svgMap[normalizedType];

    const msgEl = document.createElement('span');
    msgEl.className = 'dg-toast-message';
    msgEl.textContent = String(message);
    toast.appendChild(msgEl);

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('dg-toast-leaving');
        setTimeout(() => toast.remove(), 220);
    }, 3500);
}
window.showToast = showToast;

function initFlashAlerts() {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
}

/* ==========================================================================
   Follow / Unfollow Toggle
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.btn-follow-toggle').forEach(btn => {
        btn.addEventListener('click', async () => {
            const userId = btn.dataset.userId;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                const response = await fetch(url(`/follow/${userId}`), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (response.status === 401) {
                    window.location.href = '/login';
                    return;
                }

                const data = await response.json();

                if (data.following !== undefined) {
                    if (data.following) {
                        btn.innerHTML = '<i class="bi bi-person-check me-1"></i> Following';
                        btn.classList.remove('btn-primary');
                        btn.classList.add('btn-outline-secondary');
                        showToast('You are now following this user.', 'success');
                    } else {
                        btn.innerHTML = '<i class="bi bi-person-plus me-1"></i> Follow';
                        btn.classList.remove('btn-outline-secondary');
                        btn.classList.add('btn-primary');
                        showToast('You unfollowed this user.', 'info');
                    }
                } else if (data.error) {
                    showToast(data.error, 'warning');
                }
            } catch (err) {
                console.error(err);
                showToast('Failed to update follow status.', 'danger');
            }
        });
    });
});

/* ==========================================================================
   AI Generate Answer Button
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const generateBtn = document.getElementById('btn-generate-answer');
    if (!generateBtn) return;

    generateBtn.addEventListener('click', async () => {
        const questionId = generateBtn.dataset.questionId;
        const generateUrl = generateBtn.dataset.url;
        const spinner = document.getElementById('generate-spinner');
        const disclaimer = document.getElementById('ai-generate-disclaimer');
        const answerTextarea = document.querySelector('textarea[name="answer"]');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        generateBtn.disabled = true;
        if (spinner) spinner.classList.remove('d-none');

        try {
            const response = await fetch(generateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });

            const data = await response.json();

            if (data.success && data.draft) {
                if (answerTextarea) {
                    answerTextarea.value = data.draft;
                    answerTextarea.focus();
                }
                if (disclaimer) disclaimer.classList.remove('d-none');
                showToast('AI draft generated! Review and edit before posting.', 'success');
            } else {
                showToast(data.error || 'Could not generate AI draft.', 'warning');
            }
        } catch (err) {
            console.error(err);
            showToast('AI service unavailable. Please write your answer manually.', 'info');
        } finally {
            generateBtn.disabled = false;
            if (spinner) spinner.classList.add('d-none');
        }
    });
});

/* ==========================================================================
   Share Link (Copy to Clipboard)
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const shareBtn = document.getElementById('btn-share-question');
    if (shareBtn) {
        shareBtn.addEventListener('click', () => {
            const url = shareBtn.dataset.url || window.location.href;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    showToast('Link copied to clipboard!', 'success');
                    shareBtn.innerHTML = '<i class="bi bi-check2 text-success"></i> Copied!';
                    setTimeout(() => { shareBtn.innerHTML = '<i class="bi bi-share"></i> Share'; }, 2500);
                });
            } else {
                // Fallback for older browsers
                const el = document.createElement('textarea');
                el.value = url;
                document.body.appendChild(el);
                el.select();
                document.execCommand('copy');
                document.body.removeChild(el);
                showToast('Link copied!', 'success');
            }
        });
    }
});

/* ==========================================================================
   8. Reputation Badge Formatting + Tooltips
   Converts raw numbers to compact form: 1 000 → 1k, 1 500 000 → 1.5m, etc.
   Full exact number is always shown in the Bootstrap tooltip on hover.
   ========================================================================== */
function formatReputation(n) {
    n = parseInt(n, 10);
    if (isNaN(n)) return n;

    if (n >= 1_000_000_000) {
        const v = n / 1_000_000_000;
        return (Number.isInteger(v) ? v : v.toFixed(1).replace(/\.0$/, '')) + 'b';
    }
    if (n >= 1_000_000) {
        const v = n / 1_000_000;
        return (Number.isInteger(v) ? v : v.toFixed(1).replace(/\.0$/, '')) + 'm';
    }
    if (n >= 1_000) {
        const v = n / 1_000;
        return (Number.isInteger(v) ? v : v.toFixed(1).replace(/\.0$/, '')) + 'k';
    }
    return n.toString();
}

function initReputationBadges() {
    // Format all reputation display values
    document.querySelectorAll('.rep-badge-fmt').forEach(badge => {
        const raw = parseInt(badge.getAttribute('data-rep'), 10);
        if (isNaN(raw)) return;

        const valueEl = badge.querySelector('.rep-value');
        if (valueEl) {
            valueEl.textContent = formatReputation(raw);
        }

        // Ensure tooltip title uses the full comma-formatted exact number
        const exact = raw.toLocaleString('en-US');
        badge.setAttribute('title', exact + ' reputation points');

        // Initialise Bootstrap 5 tooltip — let data-bs-placement drive direction
        // so each badge appears in the correct position for its context.
        if (window.bootstrap && window.bootstrap.Tooltip) {
            // Destroy any existing instance first (safe for re-init)
            const existing = bootstrap.Tooltip.getInstance(badge);
            if (existing) existing.dispose();

            new bootstrap.Tooltip(badge, {
                trigger:   'hover focus',
                html:      false,
                animation: true,
            });
        }
    });
}

/* ==========================================================================
   Tag Deduplication UI (FR-05-AI)
   Fires on the Ask Question / Edit Question tag input
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const tagsSelect = document.getElementById('tags-select');
    if (!tagsSelect) return;

    // Create a text input for manual tag entry above the select
    const tagInputWrapper = document.createElement('div');
    tagInputWrapper.className = 'mb-2';
    tagInputWrapper.innerHTML = `
        <input type="text" id="tag-check-input" class="form-control form-control-dg"
            placeholder="Type a tag name to check for duplicates (then select from list below)">
        <div id="tag-merge-suggestion" class="mt-2 d-none"></div>
    `;
    tagsSelect.parentNode.insertBefore(tagInputWrapper, tagsSelect);

    const tagCheckInput = document.getElementById('tag-check-input');
    const suggestionBox = document.getElementById('tag-merge-suggestion');
    let debounceTimer;

    tagCheckInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        const name = tagCheckInput.value.trim();
        if (name.length < 2) { suggestionBox.classList.add('d-none'); return; }

        debounceTimer = setTimeout(async () => {
            try {
                const res = await fetch(url('/api/tags/check-duplicate'), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content },
                    body: JSON.stringify({ name })
                });
                const data = await res.json();

                if (data.exact_match && data.canonical_tag) {
                    suggestionBox.classList.remove('d-none');
                    suggestionBox.innerHTML = `
                        <div class="p-2 rounded bg-success-subtle border border-success d-flex align-items-center justify-content-between gap-2 small">
                            <span><i class="bi bi-check-circle text-success me-1"></i>
                                <strong>"${data.canonical_tag.name}"</strong> already exists — using it.</span>
                            <button type="button" class="btn btn-sm btn-success py-0 px-2" onclick="selectTagInList(${data.canonical_tag.id})">
                                Add Tag
                            </button>
                        </div>`;
                } else if (data.suggestions && data.suggestions.length > 0) {
                    const s = data.suggestions[0];
                    suggestionBox.classList.remove('d-none');
                    suggestionBox.innerHTML = `
                        <div class="p-2 rounded bg-warning-subtle border border-warning small">
                            <i class="bi bi-lightbulb text-warning me-1"></i>
                            <strong>"${name}"</strong> is ${s.score}% similar to existing tag <strong>"${s.tag.name}"</strong>
                            <div class="d-flex gap-2 mt-2">
                                <button type="button" class="btn btn-sm btn-warning py-0 px-2" onclick="selectTagInList(${s.tag.id}); document.getElementById('tag-check-input').value=''; document.getElementById('tag-merge-suggestion').classList.add('d-none');">
                                    Use "${s.tag.name}"
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="document.getElementById('tag-merge-suggestion').classList.add('d-none');">
                                    Keep mine
                                </button>
                            </div>
                        </div>`;
                } else {
                    suggestionBox.classList.add('d-none');
                }
            } catch (e) { suggestionBox.classList.add('d-none'); }
        }, 600);
    });
});

function selectTagInList(tagId) {
    const select = document.getElementById('tags-select');
    if (!select) return;
    const option = select.querySelector(`option[value="${tagId}"]`);
    if (option) option.selected = true;
    showToast('Tag added to selection.', 'success');
}

/* ==========================================================================
   DISCUSSHUB DYNAMIC PRELOADER CONTROLLER
   - Dual Concentric Spinner Rings with Centered Favicon
   - Non-static event-driven hide (DOMContentLoaded / window load)
   - Dynamic activation on page navigation & form submissions
   ========================================================================== */
window.DiscussHubPreloader = {
    overlay: null,
    minTimeMs: 120,
    startTime: window.__dh_preloader_start_time || Date.now(),
    maxTimeoutId: null,
    initialized: false,

    init() {
        this.overlay = document.getElementById('dh-preloader');
        if (!this.overlay) return;

        // Safety fallback: Auto-dismiss after 10 seconds max if external CDN resources stall
        if (!this.maxTimeoutId) {
            this.maxTimeoutId = setTimeout(() => this.hide(), 10000);
        }

        // Hide preloader only once the page and its resources finish loading (matching browser tab spinner)
        if (document.readyState === 'complete') {
            this.scheduleHide();
        } else {
            window.addEventListener('load', () => this.scheduleHide(), { once: true });
        }

        // Bind interactive navigation, form, and bfcache restore listeners once
        if (!this.initialized) {
            this.initialized = true;
            this.bindNavigationEvents();
        }
    },

    scheduleHide() {
        const elapsed = Date.now() - (this.startTime || Date.now());
        const remaining = Math.max(0, this.minTimeMs - elapsed);
        setTimeout(() => this.hide(), remaining);
    },

    show() {
        if (!this.overlay) this.overlay = document.getElementById('dh-preloader');
        if (this.overlay) {
            this.overlay.classList.remove('dh-hidden');
        }
        // Always arm a safety timeout on show() so a canceled/stalled navigation never locks the UI
        if (this.maxTimeoutId) {
            clearTimeout(this.maxTimeoutId);
        }
        this.maxTimeoutId = setTimeout(() => this.hide(), 10000);
    },

    hide() {
        if (this.maxTimeoutId) {
            clearTimeout(this.maxTimeoutId);
            this.maxTimeoutId = null;
        }
        if (!this.overlay) this.overlay = document.getElementById('dh-preloader');
        if (this.overlay) {
            this.overlay.classList.add('dh-hidden');
        }
    },

    async withLoader(asyncFn) {
        this.show();
        try {
            return await asyncFn();
        } finally {
            this.hide();
        }
    },

    bindNavigationEvents() {
        // Always hide preloader when navigating back/forward via bfcache (Back button / tab restore)
        window.addEventListener('pageshow', (e) => {
            if (e.persisted) {
                this.hide();
            } else {
                this.scheduleHide();
            }
        });

        window.addEventListener('popstate', () => {
            this.hide();
        });

        // Intercept internal link navigation to show loader
        document.addEventListener('click', (e) => {
            if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
                return;
            }

            const link = e.target.closest('a');
            if (!link) return;

            const href = link.getAttribute('href');
            const target = link.getAttribute('target');
            const download = link.getAttribute('download');

            if (!href || href.startsWith('#') || href.startsWith('javascript:') ||
                href.startsWith('mailto:') || href.startsWith('tel:') ||
                target === '_blank' || download !== null || link.classList.contains('no-loader') ||
                link.classList.contains('dg-brand') || link.closest('.dg-brand') ||
                link.querySelector('.dg-brand-logo') || link.querySelector('.dg-footer-logo') ||
                link.dataset.bsToggle || link.dataset.bsDismiss) {
                return;
            }

            // Do not show loader if navigating to the exact same page
            try {
                const targetUrl = new URL(link.href, window.location.origin);
                if (targetUrl.origin !== window.location.origin) {
                    return;
                }
                if (targetUrl.pathname === window.location.pathname &&
                    targetUrl.search === window.location.search &&
                    targetUrl.hash === window.location.hash) {
                    return;
                }
            } catch (err) {
                return;
            }

            this.show();
        });

        // Intercept form submissions (only if not prevented by confirm() / validation / AJAX)
        document.addEventListener('submit', (e) => {
            if (e.defaultPrevented) return;
            const form = e.target;
            if (!form || form.classList.contains('no-loader') || form.getAttribute('target') === '_blank') {
                return;
            }
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                return;
            }
            this.show();
        });
    }
};

function initPreloader() {
    window.DiscussHubPreloader.init();
}

// Immediate execution if window loaded before script execution
if (document.readyState === 'complete' || document.readyState === 'interactive') {
    window.DiscussHubPreloader.init();
}

/* ==========================================================================
   12. Entire Question Card Clickable Navigation Engine
   ========================================================================== */
function initQuestionCardNavigation() {
    document.addEventListener('click', (e) => {
        const card = e.target.closest('.question-item');
        if (!card) return;

        // Ignore clicks on inner interactive targets (category badge, tags, author link, buttons, etc.)
        const interactive = e.target.closest('a, button, input, select, textarea, label, [role="button"], .dropdown, .dropdown-menu');
        if (interactive && interactive !== card) {
            return;
        }

        // Ignore click if user is selecting text
        const selection = window.getSelection();
        if (selection && selection.toString().trim().length > 0) {
            return;
        }

        const href = card.getAttribute('data-href') || card.querySelector('.question-title-link')?.getAttribute('href');
        if (!href) return;

        // Support Ctrl/Cmd + click to open in new tab
        if (e.metaKey || e.ctrlKey) {
            window.open(href, '_blank');
        } else if (e.button === 0) {
            if (window.DiscussHubPreloader) {
                window.DiscussHubPreloader.show();
            }
            window.location.href = href;
        }
    });

    // Middle mouse button click support
    document.addEventListener('auxclick', (e) => {
        if (e.button !== 1) return;
        const card = e.target.closest('.question-item');
        if (!card) return;

        const interactive = e.target.closest('a, button, input, select, textarea');
        if (interactive && interactive !== card) return;

        const href = card.getAttribute('data-href') || card.querySelector('.question-title-link')?.getAttribute('href');
        if (href) {
            window.open(href, '_blank');
        }
    });
}

/* ==========================================================================
   13. Smart Sticky Sidebar - Natural Page Scroll & Bottom End-Lock Engine
   ========================================================================== */
function initSmartStickySidebar() {
    const sidebars = document.querySelectorAll('.dg-sticky-sidebar');
    if (!sidebars.length) return;

    const navbar = document.querySelector('.dg-navbar');
    const topMargin = navbar ? navbar.offsetHeight + 18 : 86;
    const bottomMargin = 24;

    function updateStickyPositions() {
        if (window.innerWidth < 992) {
            sidebars.forEach(sidebar => {
                sidebar.style.position = '';
                sidebar.style.top = '';
            });
            return;
        }

        const vh = window.innerHeight;

        sidebars.forEach(sidebar => {
            const sidebarH = sidebar.offsetHeight;
            const availableH = vh - topMargin - bottomMargin;

            sidebar.style.position = 'sticky';

            if (sidebarH <= availableH) {
                // If sidebar fits completely on screen, pin neatly below navbar
                sidebar.style.top = `${topMargin}px`;
            } else {
                // If sidebar is taller than viewport, scroll naturally through all widgets
                // until bottom widget is reached, then lock bottom edge firmly so right side is never empty!
                const bottomPinnedTop = vh - sidebarH - bottomMargin;
                sidebar.style.top = `${bottomPinnedTop}px`;
            }
        });
    }

    // Event listeners
    window.addEventListener('resize', updateStickyPositions, { passive: true });
    window.addEventListener('orientationchange', updateStickyPositions, { passive: true });

    // Handle dynamic DOM changes or image loads inside sidebar
    if (window.ResizeObserver) {
        const ro = new ResizeObserver(() => {
            updateStickyPositions();
        });
        sidebars.forEach(sidebar => ro.observe(sidebar));
    }

    // Initial calculation
    updateStickyPositions();

    // Re-verify after font/image load
    window.addEventListener('load', updateStickyPositions, { once: true });
}

/* ==========================================================================
   14. Progressive Web App (PWA) Install Lifecycle & Service Worker
   ========================================================================== */
let deferredPwaPrompt = null;

function isPwaStandalone() {
    return window.matchMedia('(display-mode: standalone)').matches ||
           window.navigator.standalone === true ||
           document.referrer.includes('android-app://');
}

function isIosDevice() {
    const ua = window.navigator.userAgent.toLowerCase();
    return /iphone|ipad|ipod/.test(ua) && !window.MSStream;
}

function initPwaInstallation() {
    // Register Service Worker safely
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register(url('/sw.js')).catch(() => {});
        }, { once: true });
    }

    if (isPwaStandalone()) {
        hideAllPwaInstallPrompts();
        return;
    }

    const banner = document.getElementById('pwaInstallToastBanner');
    const dismissedAt = localStorage.getItem('discusshub_pwa_dismissed');
    const cooldownPassed = !dismissedAt || (Date.now() - parseInt(dismissedAt, 10)) > 3 * 24 * 60 * 60 * 1000;

    // Chromium / Android / Desktop beforeinstallprompt
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPwaPrompt = e;

        if (cooldownPassed) {
            setTimeout(() => {
                if (banner && !isPwaStandalone()) banner.style.display = 'flex';
            }, 1800);
        }
    });

    // iOS Safari fallback suggestion
    if (isIosDevice() && !isPwaStandalone() && cooldownPassed) {
        setTimeout(() => {
            if (banner && !isPwaStandalone()) banner.style.display = 'flex';
        }, 2500);
    }

    window.addEventListener('appinstalled', () => {
        hideAllPwaInstallPrompts();
        deferredPwaPrompt = null;
        if (typeof window.showToast === 'function') {
            window.showToast('DiscussHub App installed successfully!', 'success');
        }
    });
}

window.triggerPwaInstall = function () {
    if (deferredPwaPrompt) {
        deferredPwaPrompt.prompt();
        deferredPwaPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                hideAllPwaInstallPrompts();
            }
            deferredPwaPrompt = null;
        });
    } else if (isIosDevice()) {
        const modalEl = document.getElementById('iosInstallModal');
        if (modalEl && window.bootstrap) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    } else if (typeof window.showToast === 'function') {
        window.showToast('To install, open your browser menu (⋮ or Share) and select "Install App" or "Add to Home Screen".', 'info');
    }
};

window.dismissPwaBanner = function () {
    const banner = document.getElementById('pwaInstallToastBanner');
    if (banner) {
        banner.style.transition = 'opacity 300ms ease, transform 300ms ease';
        banner.style.opacity = '0';
        banner.style.transform = 'translateY(24px) scale(0.96)';
        setTimeout(() => {
            banner.style.display = 'none';
        }, 300);
    }
    localStorage.setItem('discusshub_pwa_dismissed', Date.now().toString());
};

function hideAllPwaInstallPrompts() {
    const banner = document.getElementById('pwaInstallToastBanner');
    if (banner) banner.style.display = 'none';
}


