import './bootstrap';
import Chart from 'chart.js/auto';

window.Chart = Chart;

// Format Rupiah helper untuk tooltip grafik JS
window.formatRupiah = function (value) {
    const num = Number(value || 0);
    const sign = num < 0 ? '-' : '';
    return sign + 'Rp ' + Math.abs(Math.round(num)).toLocaleString('id-ID');
};

// Toggle visibility password
document.addEventListener('click', (event) => {
    const toggleBtn = event.target.closest('[data-toggle-password]');
    if (!toggleBtn) return;

    const targetId = toggleBtn.getAttribute('data-toggle-password');
    const input = document.getElementById(targetId);
    if (!input) return;

    const isPassword = input.getAttribute('type') === 'password';
    input.setAttribute('type', isPassword ? 'text' : 'password');

    const eyeOpen = toggleBtn.querySelector('[data-eye-open]');
    const eyeClosed = toggleBtn.querySelector('[data-eye-closed]');
    if (eyeOpen && eyeClosed) {
        eyeOpen.classList.toggle('hidden', isPassword);
        eyeClosed.classList.toggle('hidden', !isPassword);
    }
});

// Toggle menu mobile landing page
document.addEventListener('click', (event) => {
    const btn = event.target.closest('[data-mobile-menu-toggle]');
    if (!btn) return;

    const menu = document.getElementById('mobile-landing-menu');
    if (menu) {
        menu.classList.toggle('hidden');
    }
});

// Dropdown toggle (Profil di topbar)
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-dropdown-toggle]');
    if (trigger) {
        const id = trigger.getAttribute('data-dropdown-toggle');
        const menu = document.getElementById(id);
        document.querySelectorAll('[data-dropdown-menu]').forEach((el) => {
            if (el.id !== id) el.classList.add('hidden');
        });
        if (menu) menu.classList.toggle('hidden');
        return;
    }

    if (!event.target.closest('[data-dropdown-menu]')) {
        document.querySelectorAll('[data-dropdown-menu]').forEach((el) => el.classList.add('hidden'));
    }
});

// Modal open / close
document.addEventListener('click', (event) => {
    const openBtn = event.target.closest('[data-modal-open]');
    if (openBtn) {
        const id = openBtn.getAttribute('data-modal-open');
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }
        return;
    }

    const closeBtn = event.target.closest('[data-modal-close]');
    if (closeBtn) {
        const modal = closeBtn.closest('[data-modal]');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }
    }
});

// Toggle sheet Liquid Glass "Menu" di mobile bottom bar
document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-glass-sheet-toggle]');
    if (toggle) {
        const sheet = document.getElementById(toggle.getAttribute('data-glass-sheet-toggle'));
        if (sheet) {
            sheet.classList.toggle('hidden');
        }
        return;
    }

    if (event.target.closest('[data-glass-sheet-close]')) {
        document.querySelectorAll('[data-glass-sheet]').forEach((el) => el.classList.add('hidden'));
    }
});

// Tutup modal / dropdown dengan Escape
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('[data-dropdown-menu]').forEach((el) => el.classList.add('hidden'));
    document.querySelectorAll('[data-glass-sheet]').forEach((el) => el.classList.add('hidden'));
    document.querySelectorAll('[data-modal]').forEach((modal) => {
        if (!modal.classList.contains('hidden')) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }
    });
});

// Toggle sembunyikan saldo (persisten di localStorage)
function applyBalanceVisibility(hidden) {
    document.querySelectorAll('[data-balance-value]').forEach((el) => {
        const real = el.getAttribute('data-balance-real');
        const mask = el.getAttribute('data-balance-mask') || 'Rp ••••••••';
        el.textContent = hidden ? mask : real;
    });
    document.querySelectorAll('[data-balance-toggle]').forEach((btn) => {
        const eyeOpen = btn.querySelector('[data-eye-open]');
        const eyeClosed = btn.querySelector('[data-eye-closed]');
        if (eyeOpen && eyeClosed) {
            eyeOpen.classList.toggle('hidden', hidden);
            eyeClosed.classList.toggle('hidden', !hidden);
        }
        btn.setAttribute('aria-pressed', hidden ? 'true' : 'false');
    });
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('[data-balance-value]')) {
        const hidden = localStorage.getItem('monexia_hide_balance') === '1';
        applyBalanceVisibility(hidden);
    }
});

document.addEventListener('click', (event) => {
    const btn = event.target.closest('[data-balance-toggle]');
    if (!btn) return;
    const next = localStorage.getItem('monexia_hide_balance') !== '1';
    localStorage.setItem('monexia_hide_balance', next ? '1' : '0');
    applyBalanceVisibility(next);
});

// Segmented tab filter untuk Transaksi Terbaru di Dashboard
document.addEventListener('click', (event) => {
    const tab = event.target.closest('[data-tx-tab]');
    if (!tab) return;

    const filter = tab.getAttribute('data-tx-tab');
    const group = tab.closest('[data-tx-tab-group]');
    if (!group) return;

    group.querySelectorAll('[data-tx-tab]').forEach((btn) => {
        const active = btn === tab;
        btn.classList.toggle('bg-lavender', active);
        btn.classList.toggle('text-canvas', active);
        btn.classList.toggle('text-ink-secondary', !active);
    });

    let visibleIdx = 0;
    group.querySelectorAll('[data-tx-row]').forEach((row) => {
        const type = row.getAttribute('data-tx-row');
        const show = filter === 'all' || type === filter;
        row.classList.toggle('hidden', !show);
        if (show) {
            row.style.setProperty('--stagger-i', visibleIdx++);
            row.classList.remove('dp-stagger-item');
            // Replay layout stagger animation on tab switch
            void row.offsetWidth;
            row.classList.add('dp-stagger-item');
        }
    });
});

// =========================================================================
// Stagger 40ms Otomatis untuk Konten Dashboard/Admin + Lazy Reveal Landing
// =========================================================================
document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
        document.querySelectorAll('[data-lazy-reveal]').forEach((el) => el.classList.add('is-visible'));
        return;
    }

    // 1. Lazy Scroll Reveal khusus halaman utama (muncul perlahan saat di-scroll)
    const lazyElements = document.querySelectorAll('[data-lazy-reveal]');
    if (lazyElements.length > 0 && 'IntersectionObserver' in window) {
        // Assign stagger index per parent group (40ms antar item)
        const groups = new Set();
        lazyElements.forEach((el) => {
            const group = el.closest('[data-lazy-stagger]') || el.parentElement;
            if (group) groups.add(group);
        });

        groups.forEach((group) => {
            const items = group.querySelectorAll(':scope > [data-lazy-reveal]');
            items.forEach((item, idx) => {
                if (!item.style.getPropertyValue('--stagger-i')) {
                    item.style.setProperty('--stagger-i', idx);
                }
            });
        });

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    el.classList.add('is-visible');
                    observer.unobserve(el);
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -36px 0px',
            }
        );

        lazyElements.forEach((el) => observer.observe(el));
    } else {
        lazyElements.forEach((el) => el.classList.add('is-visible'));
    }

    // 2. Stagger 40ms mengalir untuk elemen non-landing (Dashboard User & Admin)
    const main = document.querySelector('main');
    const isLanding = document.body.hasAttribute('data-landing-page') || !!document.querySelector('[data-landing-lazy]');
    if (main && !isLanding) {
        const targets = main.querySelectorAll(':scope > div, :scope > form, :scope > section, .dp-card, .dp-tile, tbody > tr');
        const animated = new Set();
        let idx = 0;

        targets.forEach((el) => {
            // Skip nested elements inside modals or already animated ancestors
            if (el.closest('[data-modal]') || el.closest('[data-dropdown-menu]')) return;
            if (el.classList.contains('dp-stagger-item')) return;
            // Avoid double-animating a container that already holds direct dp-card children
            if (el.matches(':scope > div') && el.querySelector('.dp-card')) return;
            if (animated.has(el.parentElement) && el.matches('.dp-tile')) return;

            const capIdx = Math.min(idx, 18);
            el.style.setProperty('--stagger-i', capIdx);
            el.classList.add('dp-stagger-item');
            el.addEventListener('animationend', () => el.classList.add('dp-stagger-done'), { once: true });
            animated.add(el);
            idx++;
        });
    }
});

// Floating tooltip fixed untuk sidebar scrollable (tidak terpotong overflow)
(() => {
    let tooltipEl = null;

    function getTooltip() {
        if (!tooltipEl) {
            tooltipEl = document.createElement('div');
            tooltipEl.className = 'pointer-events-none fixed z-[60] whitespace-nowrap rounded-lg border border-line-strong bg-tile px-2.5 py-1.5 text-xs font-medium text-ink shadow-xl transition-opacity duration-150 opacity-0';
            tooltipEl.setAttribute('role', 'tooltip');
            document.body.appendChild(tooltipEl);
        }
        return tooltipEl;
    }

    function showTooltip(target) {
        const text = target.getAttribute('data-sidebar-tooltip');
        if (!text) return;
        const rect = target.getBoundingClientRect();
        const tip = getTooltip();
        tip.textContent = text;
        tip.style.left = `${rect.right + 12}px`;
        tip.style.top = `${rect.top + rect.height / 2}px`;
        tip.style.transform = 'translateY(-50%)';
        tip.classList.remove('opacity-0');
        tip.classList.add('opacity-100');
    }

    function hideTooltip() {
        if (!tooltipEl) return;
        tooltipEl.classList.remove('opacity-100');
        tooltipEl.classList.add('opacity-0');
    }

    document.addEventListener('mouseover', (event) => {
        const target = event.target.closest('[data-sidebar-tooltip]');
        if (target) showTooltip(target);
    });

    document.addEventListener('mouseout', (event) => {
        const target = event.target.closest('[data-sidebar-tooltip]');
        if (target && !target.contains(event.relatedTarget)) hideTooltip();
    });

    document.addEventListener('focusin', (event) => {
        const target = event.target.closest('[data-sidebar-tooltip]');
        if (target) showTooltip(target);
    });

    document.addEventListener('focusout', (event) => {
        if (event.target.closest('[data-sidebar-tooltip]')) hideTooltip();
    });

    window.addEventListener('scroll', hideTooltip, true);
})();
