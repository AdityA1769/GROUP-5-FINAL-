/* ============================================================
   SWMS — Student Welfare Management System
   Main Application JavaScript v2.0
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // ── 1. Sidebar Toggle ──────────────────────────────────────
    const sidebarToggle  = document.getElementById('sidebarCollapse');
    const sidebar        = document.getElementById('sidebar');
    const contentWrapper = document.getElementById('content-wrapper');

    // Create overlay element for mobile
    let overlay = document.getElementById('sidebar-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'sidebar-overlay';
        document.body.appendChild(overlay);
    }

    function openSidebar() {
        sidebar.classList.add('active');
        contentWrapper.classList.add('active');
        overlay.classList.add('show');
        document.body.style.overflow = window.innerWidth <= 991.98 ? 'hidden' : '';
    }

    function closeSidebar() {
        sidebar.classList.remove('active');
        contentWrapper.classList.remove('active');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    function isMobile() { return window.innerWidth <= 991.98; }

    if (sidebarToggle && sidebar && contentWrapper) {
        sidebarToggle.addEventListener('click', function () {
            const isOpen = sidebar.classList.contains('active');
            if (isOpen) {
                closeSidebar();
            } else {
                openSidebar();
                // On desktop toggle sidebar collapse (icon-only mode would go here)
                if (!isMobile()) {
                    // Desktop: just toggle padding
                    sidebar.classList.toggle('active');
                    contentWrapper.classList.toggle('active');
                    overlay.classList.remove('show');
                    document.body.style.overflow = '';
                }
            }
        });
    }

    // Close sidebar when overlay is clicked
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    // Handle window resize
    window.addEventListener('resize', function () {
        if (!isMobile()) {
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        }
    });

    // ── 2. Active Navigation Highlight ────────────────────────
    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('#sidebar .menu-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && href !== '#' && currentPath && href.includes(currentPath)) {
            link.classList.add('active');
        }
    });

    // ── 3. Toast Notification System ──────────────────────────
    // Create toast container
    let toastContainer = document.getElementById('swms-toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'swms-toast-container';
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        toastContainer.style.cssText = 'z-index: 1200; gap: 10px; display: flex; flex-direction: column;';
        document.body.appendChild(toastContainer);
    }

    const TOAST_ICONS = {
        success: { icon: 'fa-circle-check',       color: '#059669', bg: 'rgba(5,150,105,0.09)'  },
        danger:  { icon: 'fa-circle-exclamation', color: '#dc2626', bg: 'rgba(220,38,38,0.09)'  },
        warning: { icon: 'fa-triangle-exclamation',color: '#d97706', bg: 'rgba(217,119,6,0.09)'  },
        info:    { icon: 'fa-circle-info',         color: '#0891b2', bg: 'rgba(8,145,178,0.09)'  },
        primary: { icon: 'fa-star',                color: '#1d4ed8', bg: 'rgba(29,78,216,0.09)'  },
    };

    window.showToast = function (title, message, type = 'success') {
        const cfg    = TOAST_ICONS[type] || TOAST_ICONS.info;
        const toastId = 'toast-' + Date.now();

        const html = `
            <div id="${toastId}" class="toast align-items-center border-0 show"
                 role="alert" aria-live="assertive" aria-atomic="true"
                 style="border-radius:14px; background:#fff; min-width:300px;
                        box-shadow:0 16px 40px rgba(0,0,0,0.10); border:1.5px solid #e2e8f0 !important;">
                <div class="toast-body d-flex align-items-start gap-3 p-3">
                    <div style="width:38px;height:38px;border-radius:10px;background:${cfg.bg};
                                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid ${cfg.icon}" style="color:${cfg.color};font-size:1.1rem;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="fw-bold text-dark mb-0" style="font-size:0.88rem;line-height:1.3;">${title}</div>
                        <div class="text-muted mt-1" style="font-size:0.8rem;line-height:1.4;">${message}</div>
                    </div>
                    <button type="button" class="btn-close" style="font-size:0.65rem;margin:2px 0 0 4px;" onclick="this.closest('.toast').remove()"></button>
                </div>
                <div style="height:3px;border-radius:0 0 14px 14px;background:${cfg.color};
                            animation:toastProgress ${type==='danger'?6:4}s linear forwards;transform-origin:left;"></div>
            </div>`;

        toastContainer.insertAdjacentHTML('beforeend', html);

        const el = document.getElementById(toastId);
        el.style.animation = 'slideUp 0.25s cubic-bezier(0.4,0,0.2,1)';

        const delay = type === 'danger' ? 6000 : 4000;
        setTimeout(() => {
            if (el) {
                el.style.opacity = '0';
                el.style.transform = 'translateY(8px)';
                el.style.transition = 'all 0.25s ease';
                setTimeout(() => el.remove(), 250);
            }
        }, delay);
    };

    // Inject progress keyframe
    const styleSheet = document.styleSheets[0];
    try {
        styleSheet.insertRule('@keyframes toastProgress { from { transform: scaleX(1); } to { transform: scaleX(0); } }', 0);
    } catch(e) { /* ignore */ }

    // ── 4. Approve / Reject button handlers ───────────────────
    document.querySelectorAll('.btn-approve-mock').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const row     = this.closest('tr');
            const name    = this.dataset.student || 'Application';
            if (!confirm(`Approve welfare application for ${name}?`)) return;
            const badge   = row?.querySelector('.badge-pill-custom');
            if (badge) { badge.className = 'badge-pill-custom bg-success-light text-success'; badge.textContent = 'Approved'; }
            const cell    = this.closest('td');
            if (cell) cell.innerHTML = `<span class="text-success fw-bold"><i class="fa-solid fa-check me-1"></i>Approved</span>`;
            window.showToast('Approved ✓', `Welfare request for ${name} approved.`, 'success');
        });
    });

    document.querySelectorAll('.btn-reject-mock').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const row     = this.closest('tr');
            const name    = this.dataset.student || 'Application';
            if (!confirm(`Reject welfare application for ${name}?`)) return;
            const badge   = row?.querySelector('.badge-pill-custom');
            if (badge) { badge.className = 'badge-pill-custom bg-danger-light text-danger'; badge.textContent = 'Rejected'; }
            const cell    = this.closest('td');
            if (cell) cell.innerHTML = `<span class="text-danger fw-bold"><i class="fa-solid fa-xmark me-1"></i>Rejected</span>`;
            window.showToast('Rejected', `Welfare request for ${name} has been rejected.`, 'danger');
        });
    });

    // ── 5. HOD Recommendation Modal ───────────────────────────
    const recModal = document.getElementById('recommendationModal');
    if (recModal) {
        recModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const student = btn?.dataset.student;
            const scheme  = btn?.dataset.scheme;
            const n = recModal.querySelector('#recStudentName');
            const s = recModal.querySelector('#recSchemeName');
            if (n) n.textContent = student || '—';
            if (s) s.textContent = scheme  || '—';
        });

        const recForm = document.getElementById('mockRecommendationForm');
        if (recForm) {
            recForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const status = document.getElementById('recStatus')?.value || 'Under Review';
                const notes  = document.getElementById('recNotes')?.value  || '';
                const name   = recModal.querySelector('#recStudentName')?.textContent || '—';
                const modal  = bootstrap.Modal.getInstance(recModal);
                if (modal) modal.hide();
                const map = {
                    'Recommended':     { cls: 'bg-success-light text-success', label: 'Recommended' },
                    'Not Recommended': { cls: 'bg-danger-light text-danger',   label: 'Rejected'    },
                    'Under Review':    { cls: 'bg-warning-light text-warning',  label: 'Under Review'},
                };
                const cfg = map[status] || map['Under Review'];
                document.querySelectorAll('tbody tr').forEach(row => {
                    if (row.textContent.includes(name)) {
                        const badge = row.querySelector('.badge-pill-custom');
                        if (badge) { badge.className = 'badge-pill-custom ' + cfg.cls; badge.textContent = cfg.label; }
                        const ac = row.querySelector('.hod-action-cell');
                        if (ac && notes) ac.innerHTML = `<span class="text-secondary small" title="${notes}">📝 ${notes.slice(0,40)}…</span>`;
                    }
                });
                window.showToast('Recommendation Saved', `HOD recommendation for ${name} has been logged.`, 'success');
            });
        }
    }

    // ── 6. Global table search helper (#tableSearch) ──────────
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    // ── 7. Smooth scroll anchor links ─────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    });

    // ── 8. Progress bars — animate on page load ───────────────
    document.querySelectorAll('.progress-bar[data-width]').forEach(bar => {
        bar.style.width = '0%';
        setTimeout(() => { bar.style.width = bar.dataset.width; }, 200);
    });

    // ── 9. Tooltip initialisation ──────────────────────────────
    const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipEls.forEach(el => new bootstrap.Tooltip(el, { trigger: 'hover', placement: el.dataset.bsPlacement || 'top' }));

    // ── 10. Card counter animations ────────────────────────────
    function animateCount(el) {
        const target = parseInt(el.dataset.count || el.textContent, 10);
        if (isNaN(target)) return;
        let start = 0;
        const step = Math.ceil(target / 30);
        const interval = setInterval(() => {
            start += step;
            if (start >= target) { el.textContent = target; clearInterval(interval); return; }
            el.textContent = start;
        }, 30);
    }

    // Run on intersection for stat numbers
    if ('IntersectionObserver' in window) {
        const counterObs = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCount(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        document.querySelectorAll('.stat-count-animated').forEach(el => counterObs.observe(el));
    }

    // ── 11. Card hover ripple effect ───────────────────────────
    document.querySelectorAll('.dashboard-card').forEach(card => {
        card.addEventListener('mouseenter', function () {
            this.style.willChange = 'transform';
        });
        card.addEventListener('mouseleave', function () {
            this.style.willChange = '';
        });
    });

});
