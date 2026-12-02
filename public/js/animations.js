(function () {
    'use strict';

    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function initScrollProgressAndNavbar() {
        var navbar = document.querySelector('.site-navbar');
        var bar = document.querySelector('.scroll-progress-bar');
        var topBtn = document.getElementById('da-scroll-top-btn');

        function onScroll() {
            var y = window.scrollY || window.pageYOffset || 0;

            if (navbar) {
                if (y > 18) {
                    navbar.classList.add('is-scrolled');
                } else {
                    navbar.classList.remove('is-scrolled');
                }
            }

            if (topBtn) {
                if (y > 260) {
                    topBtn.classList.add('is-visible');
                } else {
                    topBtn.classList.remove('is-visible');
                }
            }

            if (bar && !prefersReduced) {
                var docHeight = document.documentElement.scrollHeight - window.innerHeight;
                var progress = docHeight > 0 ? Math.min(1, Math.max(0, y / docHeight)) : 0;
                bar.style.transform = 'scaleX(' + progress.toFixed(4) + ')';
            }
        }

        if (topBtn) {
            topBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
            });
        }

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    function initPageLoader() {
        var loader = document.getElementById('da-page-loader');
        if (!loader) return;

        function hideLoader() {
            loader.classList.add('is-loaded');
        }

        if (prefersReduced) {
            hideLoader();
            return;
        }

        if (document.readyState === 'complete') {
            setTimeout(hideLoader, 240);
        } else {
            window.addEventListener('load', function () {
                setTimeout(hideLoader, 240);
            });
            setTimeout(hideLoader, 900);
        }

        window.addEventListener('pageshow', function () {
            hideLoader();
        });
    }

    function initScrollReveal() {
        var items = document.querySelectorAll('.reveal, .arch-reveal, .step-draw-line');
        if (!items.length) return;

        if (prefersReduced || !('IntersectionObserver' in window)) {
            items.forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }

        document.querySelectorAll('[data-reveal-stagger]').forEach(function (group) {
            var children = group.querySelectorAll('.reveal, .step-draw-line');
            children.forEach(function (child, idx) {
                child.style.transitionDelay = Math.min(idx * 80, 420) + 'ms';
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
            { threshold: 0.1, rootMargin: '0px 0px -28px 0px' }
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
            { left: '11%', top: '24%', size: 5, delay: '0s', dur: '7.2s' },
            { left: '22%', top: '72%', size: 4, delay: '1.2s', dur: '8.1s' },
            { left: '36%', top: '18%', size: 6, delay: '2.1s', dur: '6.8s' },
            { left: '48%', top: '64%', size: 4, delay: '0.6s', dur: '8.8s' },
            { left: '58%', top: '28%', size: 5, delay: '2.9s', dur: '7.4s' },
            { left: '70%', top: '74%', size: 6, delay: '1.7s', dur: '9.1s' },
            { left: '81%', top: '22%', size: 4, delay: '3.4s', dur: '7.6s' },
            { left: '90%', top: '56%', size: 5, delay: '0.9s', dur: '8.3s' },
        ];

        spots.forEach(function (s) {
            var dot = document.createElement('span');
            dot.className = 'hero-sparkle';
            dot.style.left = s.left;
            dot.style.top = s.top;
            dot.style.width = s.size + 'px';
            dot.style.height = s.size + 'px';
            dot.style.animationDelay = s.delay;
            dot.style.animationDuration = s.dur;
            container.appendChild(dot);
        });
    }

    function initBagBadgePop() {
        if (prefersReduced) return;
        var bagBadges = document.querySelectorAll('[data-bag-badge]');
        if (!bagBadges.length) return;

        var observer = new MutationObserver(function () {
            bagBadges.forEach(function (b) {
                b.classList.remove('bag-pop');
                void b.offsetWidth;
                b.classList.add('bag-pop');
            });
        });

        bagBadges.forEach(function (badge) {
            observer.observe(badge, { characterData: true, childList: true, subtree: true });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initPageLoader();
        initScrollProgressAndNavbar();
        initScrollReveal();
        initHeroSparkles();
        initBagBadgePop();
    });
})();
