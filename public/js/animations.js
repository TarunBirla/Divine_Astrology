(function () {
    'use strict';

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function initNavbarScroll() {
        var navbar = document.querySelector('.site-navbar');
        if (!navbar) return;

        function onScroll() {
            if (window.scrollY > 18) {
                navbar.classList.add('is-scrolled');
            } else {
                navbar.classList.remove('is-scrolled');
            }
        }

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    function initScrollReveal() {
        var items = document.querySelectorAll('.reveal');
        if (!items.length) return;

        if (prefersReduced || !('IntersectionObserver' in window)) {
            items.forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }

        // Apply optional small stagger to grouped children
        document.querySelectorAll('[data-reveal-stagger]').forEach(function (group) {
            var children = group.querySelectorAll('.reveal');
            children.forEach(function (child, idx) {
                child.style.transitionDelay = Math.min(idx * 75, 360) + 'ms';
            });
        });

        var observer = new IntersectionObserver(
            function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -32px 0px' }
        );

        items.forEach(function (el) {
            observer.observe(el);
        });
    }

    function initHeroSparkles() {
        if (prefersReduced || window.innerWidth < 1024) return;

        var container = document.querySelector('.hero-sparkles');
        if (!container) return;

        var spots = [
            { left: '14%', top: '26%', delay: '0s', dur: '7.2s' },
            { left: '28%', top: '68%', delay: '1.4s', dur: '8.4s' },
            { left: '46%', top: '22%', delay: '2.6s', dur: '6.8s' },
            { left: '62%', top: '72%', delay: '0.8s', dur: '9.0s' },
            { left: '78%', top: '32%', delay: '3.2s', dur: '7.6s' },
            { left: '88%', top: '58%', delay: '1.9s', dur: '8.2s' },
        ];

        spots.forEach(function (s) {
            var dot = document.createElement('span');
            dot.className = 'hero-sparkle';
            dot.style.left = s.left;
            dot.style.top = s.top;
            dot.style.animationDelay = s.delay;
            dot.style.animationDuration = s.dur;
            container.appendChild(dot);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initNavbarScroll();
        initScrollReveal();
        initHeroSparkles();
    });
})();
