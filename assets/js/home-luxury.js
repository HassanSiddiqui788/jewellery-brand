/**
 * JARWAYA JEWELS — Public Homepage Interactive Motion & Scroll Reveals
 * Lightweight IntersectionObserver + GPU-safe micro-parallax (homepage only).
 */
(function () {
    'use strict';

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function initScrollReveals() {
        var targets = document.querySelectorAll('body.page-home-luxury .hl-reveal');
        if (!targets.length) return;

        if (prefersReduced || !('IntersectionObserver' in window)) {
            targets.forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

        targets.forEach(function (el) {
            observer.observe(el);
        });
    }

    function initSubtleParallax() {
        if (prefersReduced || window.innerWidth < 1024) return;
        var atelierCard = document.querySelector('body.page-home-luxury .hl-hero-atelier-card');
        if (!atelierCard) return;

        var ticking = false;
        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(function () {
                var offset = Math.min(28, Math.max(0, window.scrollY * 0.08));
                atelierCard.style.transform = 'translate3d(0, ' + (-offset) + 'px, 0)';
                ticking = false;
            });
        }, { passive: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initScrollReveals();
            initSubtleParallax();
        });
    } else {
        initScrollReveals();
        initSubtleParallax();
    }
})();
