/* Souq motion: scroll reveal and navbar shadow. Respects prefers-reduced-motion. */
(function () {
    'use strict';

    window.souqMotion = true;
    var root = document.documentElement;

    var navbar = document.querySelector('.souq-navbar');
    if (navbar) {
        var onScroll = function () {
            navbar.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    if (!root.classList.contains('motion')) {
        return;
    }

    var observer = new IntersectionObserver(function (entries) {
        var batch = 0;
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) {
                return;
            }
            // Stagger elements that come into view together.
            entry.target.style.setProperty('--reveal-delay', Math.min(batch, 8) * 60 + 'ms');
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
            batch++;
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    document.querySelectorAll('[data-reveal]').forEach(function (el) {
        observer.observe(el);
    });
})();
