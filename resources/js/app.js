import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Mobile navigation drawer toggle
    const toggleButton = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (toggleButton && mobileMenu) {
        const openIcon = toggleButton.querySelector('[data-icon-open]');
        const closeIcon = toggleButton.querySelector('[data-icon-close]');

        const setMenuState = (isOpen) => {
            toggleButton.setAttribute('aria-expanded', String(isOpen));
            mobileMenu.classList.toggle('hidden', !isOpen);

            if (openIcon && closeIcon) {
                openIcon.classList.toggle('hidden', isOpen);
                closeIcon.classList.toggle('hidden', !isOpen);
            }
        };

        toggleButton.addEventListener('click', () => {
            const isExpanded = toggleButton.getAttribute('aria-expanded') === 'true';
            setMenuState(!isExpanded);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuState(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggleButton.getAttribute('aria-expanded') === 'true') {
                setMenuState(false);
                toggleButton.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768 && toggleButton.getAttribute('aria-expanded') === 'true') {
                setMenuState(false);
            }
        });
    }

    // Subtle scroll-reveal for homepage sections (skipped when reduced motion is preferred)
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealTargets = document.querySelectorAll('[data-reveal]');

    if (!prefersReducedMotion && revealTargets.length > 0 && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('reveal-ready');

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
        );

        revealTargets.forEach((el) => observer.observe(el));
    }
});
