document.addEventListener('DOMContentLoaded', () => {
    /* Fade-in saat halaman dimuat */
    requestAnimationFrame(() => {
        document.body.classList.add('page-loaded');
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            document.body.classList.remove('page-leaving');
            document.body.classList.add('page-loaded');
        }
    });

    /* Bayangan navbar saat scroll */
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        const toggleNavScroll = () => {
            if (window.scrollY > 18) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        toggleNavScroll();
        window.addEventListener('scroll', toggleNavScroll, { passive: true });
    }

    /* Scroll reveal kartu dan section */
    const targetSelector = [
        '.finding-card',
        '.stat-card',
        '.problem-card',
        '.how-card',
        '.how-card-full',
        '.skillgap-card',
        '.app-card',
        '.detail-card',
        '.side-card',
        '.card-glass',
        '.chat-panel'
    ].join(', ');

    const elements = document.querySelectorAll(targetSelector);

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry, idx) => {
                if (entry.isIntersecting) {
                    const delay = (idx % 4) * 75;
                    setTimeout(() => {
                        entry.target.classList.add('is-visible');
                    }, delay);
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        });

        elements.forEach((el) => {
            el.classList.add('reveal-item');
            observer.observe(el);
        });
    }

    /* Fade-out saat pindah halaman internal */
    document.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');

            if (
                !href ||
                href.startsWith('#') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                link.target === '_blank' ||
                e.ctrlKey ||
                e.metaKey ||
                e.shiftKey
            ) {
                return;
            }

            const targetUrl = new URL(link.href, window.location.origin);
            if (targetUrl.origin !== window.location.origin || targetUrl.href === window.location.href) {
                return;
            }

            e.preventDefault();
            document.body.classList.remove('page-loaded');
            document.body.classList.add('page-leaving');

            setTimeout(() => {
                window.location.href = targetUrl.href;
            }, 260);
        });
    });
});