/* Agrillion Global Theme JS */
(function () {
    'use strict';

    // Mobile hamburger
    const btn    = document.getElementById('hamburger-btn');
    const menu   = document.getElementById('mobile-menu');
    if (btn && menu) {
        btn.addEventListener('click', function () {
            const open = menu.style.display === 'block';
            menu.style.display = open ? 'none' : 'block';
            btn.setAttribute('aria-expanded', String(!open));
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Mobile nav list styling
    const mobileList = document.querySelector('.mobile-nav-list');
    if (mobileList) {
        mobileList.style.listStyle = 'none';
        mobileList.querySelectorAll('a').forEach(function (a) {
            a.style.cssText = 'display:block;padding:10px 8px;border-radius:8px;color:#cbd5e1;font-size:15px;font-weight:500;';
            a.addEventListener('mouseenter', function () { this.style.color = 'var(--color-accent)'; });
            a.addEventListener('mouseleave', function () { this.style.color = '#cbd5e1'; });
        });
    }
})();
