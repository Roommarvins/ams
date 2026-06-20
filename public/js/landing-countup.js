(function () {
    'use strict';

    const DURATION_MS = 1200;

    function easeOutCubic(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    function formatNumber(value) {
        return new Intl.NumberFormat().format(Math.round(value));
    }

    function animateCounter(el) {
        const target = parseInt(el.dataset.countTo, 10);
        const suffix = el.dataset.suffix || '';

        if (Number.isNaN(target)) {
            return;
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            el.textContent = formatNumber(target) + suffix;
            return;
        }

        const startTime = performance.now();

        function tick(now) {
            const progress = Math.min((now - startTime) / DURATION_MS, 1);
            const current = easeOutCubic(progress) * target;

            el.textContent = formatNumber(current) + suffix;

            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        }

        requestAnimationFrame(tick);
    }

    function init() {
        const counters = document.querySelectorAll('[data-count-to]');

        if (!counters.length) {
            return;
        }

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    animateCounter(entry.target);
                    obs.unobserve(entry.target);
                });
            },
            { threshold: 0.25 }
        );

        counters.forEach((el) => observer.observe(el));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
