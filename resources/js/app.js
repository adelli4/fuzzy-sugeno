const promotionChart = document.getElementById('promotion-distribution-chart');

const scrollRevealTargets = document.querySelectorAll('[data-scroll-reveal]');
const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

if (scrollRevealTargets.length > 0 && !reducedMotionQuery.matches && 'IntersectionObserver' in window) {
    const scrollRevealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
    });

    scrollRevealTargets.forEach((target) => scrollRevealObserver.observe(target));
    document.documentElement.classList.add('motion-ready');
}

const scrollTopLink = document.querySelector('[data-scroll-top]');

if (scrollTopLink) {
    scrollTopLink.addEventListener('click', (event) => {
        event.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: reducedMotionQuery.matches ? 'auto' : 'smooth',
        });
    });
}

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const passwordInput = document.getElementById(toggle.getAttribute('aria-controls'));

    if (!(passwordInput instanceof HTMLInputElement)) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'text';
        const eyeIcon = toggle.querySelector('[data-password-eye]');
        const eyeOffIcon = toggle.querySelector('[data-password-eye-off]');

        passwordInput.type = isVisible ? 'password' : 'text';
        toggle.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
        toggle.setAttribute('aria-pressed', String(!isVisible));
        eyeIcon?.classList.toggle('hidden', !isVisible);
        eyeOffIcon?.classList.toggle('hidden', isVisible);
    });
});

const liveClock = document.querySelector('[data-live-clock]');

if (liveClock) {
    const timeFormatter = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hourCycle: 'h23',
    });

    const updateLiveClock = () => {
        const now = new Date();
        const time = `${timeFormatter.format(now)} WIB`;

        liveClock.dateTime = now.toISOString();
        liveClock.textContent = time;
    };

    updateLiveClock();
    window.setInterval(updateLiveClock, 1000);
}

if (promotionChart) {
    import('chart.js/auto').then(({ default: Chart }) => {
        const labels = JSON.parse(promotionChart.dataset.labels || '[]');
        const values = JSON.parse(promotionChart.dataset.values || '[]');

        new Chart(promotionChart, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Pelanggan',
                    data: values,
                    backgroundColor: ['#aeb2bb', '#c57b8d', '#842d45', '#f3c64e'],
                    borderRadius: 2,
                    maxBarThickness: 48,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#475569' },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#64748b' },
                        grid: { color: '#e2e8f0' },
                    },
                },
            },
        });
    });
}

const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
const mobileMenuSheet = document.getElementById('mobile-menu-sheet');

if (
    mobileMenuToggle instanceof HTMLButtonElement
    && typeof HTMLDialogElement !== 'undefined'
    && mobileMenuSheet instanceof HTMLDialogElement
) {
    const closeButton = mobileMenuSheet.querySelector('[data-bottom-sheet-close]');
    const dragHandle = mobileMenuSheet.querySelector('[data-sheet-handle]');
    let dragStartY = null;
    let dragOffset = 0;
    let activePointerId = null;

    const closeSheet = () => {
        if (mobileMenuSheet.open) {
            mobileMenuSheet.close();
        }
    };

    mobileMenuToggle.addEventListener('click', () => {
        if (mobileMenuSheet.open) {
            closeSheet();
            return;
        }

        mobileMenuSheet.showModal();
        mobileMenuToggle.setAttribute('aria-expanded', 'true');
        closeButton?.focus();
    });

    closeButton?.addEventListener('click', closeSheet);

    mobileMenuSheet.addEventListener('close', () => {
        mobileMenuToggle.setAttribute('aria-expanded', 'false');

        if (window.innerWidth < 768) {
            mobileMenuToggle.focus({ preventScroll: true });
        }
    });

    mobileMenuSheet.addEventListener('click', (event) => {
        if (event.target === mobileMenuSheet) {
            closeSheet();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            closeSheet();
        }
    });

    if (dragHandle) {
        const resetDrag = (shouldClose) => {
            if (dragStartY === null) {
                return;
            }

            const dismiss = shouldClose && dragOffset > 96;
            dragStartY = null;
            dragOffset = 0;
            activePointerId = null;
            mobileMenuSheet.classList.remove('is-dragging');
            mobileMenuSheet.style.removeProperty('--sheet-drag-offset');

            if (dismiss) {
                closeSheet();
            }
        };

        dragHandle.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'mouse' && event.button !== 0) {
                return;
            }

            dragStartY = event.clientY;
            activePointerId = event.pointerId;
            mobileMenuSheet.classList.add('is-dragging');
            dragHandle.setPointerCapture(event.pointerId);
        });

        dragHandle.addEventListener('pointermove', (event) => {
            if (dragStartY === null || event.pointerId !== activePointerId) {
                return;
            }

            dragOffset = Math.max(0, event.clientY - dragStartY);
            mobileMenuSheet.style.setProperty('--sheet-drag-offset', `${dragOffset}px`);
        });

        dragHandle.addEventListener('pointerup', () => resetDrag(true));
        dragHandle.addEventListener('pointercancel', () => resetDrag(false));
        dragHandle.addEventListener('lostpointercapture', () => resetDrag(false));
    }
}

const fuzzyExampleButtons = document.querySelectorAll('[data-fuzzy-example]');
const monthlySpendInput = document.getElementById('total_belanja');
const monthlyFrequencyInput = document.getElementById('frekuensi');
const fuzzyExampleStatus = document.getElementById('fuzzy-example-status');

if (monthlySpendInput && monthlyFrequencyInput && fuzzyExampleStatus) {
    fuzzyExampleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            monthlySpendInput.value = button.dataset.spend || '';
            monthlyFrequencyInput.value = button.dataset.frequency || '';
            fuzzyExampleStatus.textContent = `${button.dataset.label || 'Contoh'} dimuat. Masukkan kode responden Anda sebelum menghitung.`;
        });
    });
}
