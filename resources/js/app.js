document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initMobileMenu();
    initContactForm();
    initRevealAnimations();
    initHeroMotion();
});

function initNavigation() {
    const nav = document.querySelector('#mainNav');
    const links = document.querySelectorAll('a[href*="#"]');

    if (!nav) {
        return;
    }

    const updateNav = () => {
        nav.classList.toggle('is-scrolled', window.scrollY > 32);
    };

    updateNav();
    window.addEventListener('scroll', updateNav, { passive: true });

    links.forEach((link) => {
        link.addEventListener('click', (event) => {
            const url = new URL(link.href);

            if (url.pathname !== window.location.pathname || !url.hash) {
                return;
            }

            const target = document.querySelector(url.hash);

            if (!target) {
                return;
            }

            event.preventDefault();
            window.scrollTo({
                top: target.getBoundingClientRect().top + window.scrollY - 88,
                behavior: 'smooth',
            });
        });
    });
}

function initMobileMenu() {
    const button = document.querySelector('.mobile-menu-button');
    const menu = document.querySelector('.mobile-menu');

    if (!button || !menu) {
        return;
    }

    const icon = button.querySelector('i');

    button.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('hidden') === false;

        button.setAttribute('aria-expanded', String(isOpen));

        if (icon) {
            icon.className = isOpen ? 'fas fa-times' : 'fas fa-bars';
        }
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');

            if (icon) {
                icon.className = 'fas fa-bars';
            }
        });
    });
}

function initContactForm() {
    const form = document.querySelector('.contact-form');

    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        const initialText = button ? button.textContent : '';

        if (button) {
            button.classList.add('loading');
            button.textContent = 'Envoi en cours...';
        }

        setTimeout(() => {
            form.reset();

            if (button) {
                button.classList.remove('loading');
                button.textContent = initialText;
            }

            showNotification('Votre demande a bien été préparée. Merci !');
        }, 700);
    });
}

function initRevealAnimations() {
    const targets = document.querySelectorAll([
        '.feature-card',
        '.price-card',
        '.partner-grid div',
        '.process-list div',
        '.section-heading',
        '.insight-band',
        '.faq-list details',
        '.contact-form',
        '.problem-grid article',
        '.audience-grid article',
        '.security-grid article',
        '.testimonial-grid article',
        '.image-frame',
    ].join(','));

    if (!targets.length || !('IntersectionObserver' in window)) {
        targets.forEach((target) => target.classList.add('is-visible'));
        return;
    }

    document.body.classList.add('reveal-ready');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px',
    });

    targets.forEach((target, index) => {
        target.style.transitionDelay = `${Math.min(index % 6, 5) * 70}ms`;
        observer.observe(target);
    });
}

function initHeroMotion() {
    const hero = document.querySelector('.hero-section');
    const media = document.querySelector('.hero-media img');

    if (!hero || !media) {
        return;
    }

    window.addEventListener('scroll', () => {
        const progress = Math.min(window.scrollY / Math.max(hero.offsetHeight, 1), 1);

        media.style.transform = `scale(${1.02 + progress * 0.035}) translateY(${progress * 18}px)`;
    }, { passive: true });
}

function showNotification(message) {
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = [
        'position:fixed',
        'right:16px',
        'bottom:16px',
        'z-index:80',
        'max-width:360px',
        'padding:14px 16px',
        'border-radius:8px',
        'background:#101010',
        'color:#ffffff',
        'box-shadow:0 20px 50px rgba(0,0,0,.22)',
        'font-weight:800',
    ].join(';');

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, 3200);
}
