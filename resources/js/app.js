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

    // Back-to-top button visibility & action
    const backToTopButton = document.querySelector('[data-back-to-top]');
    if (backToTopButton) {
        const toggleBackToTop = () => {
            const shouldShow = window.scrollY > 400;
            backToTopButton.classList.toggle('hidden', !shouldShow);
            backToTopButton.classList.toggle('inline-flex', shouldShow);
        };

        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        toggleBackToTop();

        backToTopButton.addEventListener('click', () => {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    }

    // Sticky header elevation on scroll
    const siteHeader = document.querySelector('[data-site-header]');
    if (siteHeader) {
        const toggleHeaderShadow = () => {
            const scrolled = window.scrollY > 12;
            siteHeader.classList.toggle('shadow-sm', scrolled);
        };

        window.addEventListener('scroll', toggleHeaderShadow, { passive: true });
        toggleHeaderShadow();
    }

    // Subtle scroll-reveal animations (respecting reduced-motion)
    const revealItems = document.querySelectorAll('.reveal');
    if (revealItems.length > 0) {
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealItems.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
            );

            revealItems.forEach((el) => observer.observe(el));
        }
    }

    // Admin topbar dropdown toggle
    const adminMenuToggle = document.querySelector('[data-admin-menu-toggle]');
    const adminMenu = document.querySelector('[data-admin-menu]');
    if (adminMenuToggle && adminMenu) {
        adminMenuToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = !adminMenu.classList.contains('hidden');
            adminMenu.classList.toggle('hidden', isOpen);
            adminMenuToggle.setAttribute('aria-expanded', String(!isOpen));
        });

        document.addEventListener('click', (event) => {
            if (!adminMenu.contains(event.target) && !adminMenuToggle.contains(event.target)) {
                adminMenu.classList.add('hidden');
                adminMenuToggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !adminMenu.classList.contains('hidden')) {
                adminMenu.classList.add('hidden');
                adminMenuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Interactive star rating picker on public review forms
    document.querySelectorAll('[data-star-rating]').forEach((container) => {
        const inputs = Array.from(container.querySelectorAll('input[type="radio"][name="rating"]'));
        const labels = Array.from(container.querySelectorAll('[data-star-label]'));
        const output = container.querySelector('[data-star-value]');

        const renderStars = (activeValue) => {
            labels.forEach((label) => {
                const value = Number(label.getAttribute('data-star-label'));
                const svg = label.querySelector('svg');
                if (!svg) return;
                const isActive = value <= activeValue;
                svg.classList.toggle('text-amber-400', isActive);
                svg.classList.toggle('text-gray-300', !isActive);
            });
            if (output) {
                output.textContent = `${activeValue} / 5`;
            }
        };

        const currentChecked = () => {
            const checked = inputs.find((input) => input.checked);
            return checked ? Number(checked.value) : 5;
        };

        renderStars(currentChecked());

        inputs.forEach((input) => {
            input.addEventListener('change', () => renderStars(Number(input.value)));
        });

        labels.forEach((label) => {
            const value = Number(label.getAttribute('data-star-label'));
            label.addEventListener('mouseenter', () => renderStars(value));
            label.addEventListener('mouseleave', () => renderStars(currentChecked()));
        });
    });
});
