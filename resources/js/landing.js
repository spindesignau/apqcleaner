// Public home page: interactive hero (pointer spotlight, drifting layers, rotating service name), scroll reveals, current-menu highlight, scroll progress, counters, parallax, photo tilt, button ripple.
export default function landing() {
    const root = document.querySelector('[data-landing]');
    if (!root) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Counters: count up to the number once, when it scrolls into view.
    const count = (el) => {
        const end = parseInt(el.dataset.landingCount, 10);
        if (reduce || Number.isNaN(end)) { el.textContent = el.dataset.landingCount; return; }
        const start = end > 1900 ? end - 60 : 0;
        const t0 = performance.now();
        const step = (now) => {
            const k = Math.min(1, (now - t0) / 1400);
            el.textContent = Math.round(start + (end - start) * (1 - Math.pow(1 - k, 3)));
            if (k < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };


    // Interactive hero: spotlight and layers follow the pointer (mouse only); the service name rotates.
    const hero = root.querySelector('[data-hero]');
    if (hero && !reduce && window.matchMedia('(hover: hover)').matches) {
        hero.addEventListener('pointermove', (e) => {
            const r = hero.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width;
            const y = (e.clientY - r.top) / r.height;
            hero.style.setProperty('--hx', `${(x * 100).toFixed(1)}%`);
            hero.style.setProperty('--hy', `${(y * 100).toFixed(1)}%`);
            hero.style.setProperty('--dx', (x - 0.5).toFixed(3));
            hero.style.setProperty('--dy', (y - 0.5).toFixed(3));
        });
        hero.addEventListener('pointerleave', () => { hero.style.setProperty('--dx', 0); hero.style.setProperty('--dy', 0); });
    }
    const rot = root.querySelector('[data-rotate]');
    if (rot && !reduce) {
        let words = [];
        try { words = JSON.parse(rot.dataset.words || '[]'); } catch (e) { words = []; }
        let n = 0;
        if (words.length > 1) {
            setInterval(() => {
                rot.classList.add('is-out');
                setTimeout(() => { n = (n + 1) % words.length; rot.textContent = words[n]; rot.classList.remove('is-out'); }, 380);
            }, 2800);
        }
    }

    // Value tiles: tap to bring a photo to life on touch screens (hover and keyboard focus work in CSS).
    root.querySelectorAll('[data-tile]').forEach((el) => {
        el.addEventListener('click', () => el.classList.toggle('is-on'));
        el.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); el.classList.toggle('is-on'); } });
    });

    // Scroll reveals.
    const items = root.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                entry.target.querySelectorAll('[data-landing-count]').forEach(count);
                if (entry.target.matches('[data-landing-count]')) count(entry.target);
                io.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        items.forEach((el) => io.observe(el));
    } else {
        items.forEach((el) => el.classList.add('is-visible'));
        root.querySelectorAll('[data-landing-count]').forEach(count);
    }

    // Menu highlight, header shadow, scroll progress bar and parallax.
    const links = root.querySelectorAll('[data-spy]');
    const sections = [...new Set([...links].map((a) => a.dataset.spy))]
        .map((id) => document.getElementById(id)).filter(Boolean);
    const header = root.querySelector('[data-landing-header]');
    const bar = root.querySelector('[data-landing-progress]');
    const layers = [...root.querySelectorAll('[data-parallax]')];
    const update = () => {
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        header?.classList.toggle('is-scrolled', y > 8);
        bar?.style.setProperty('--p', max > 0 ? Math.min(1, y / max).toFixed(4) : 0);

        const line = y + 120;
        let current = sections[0]?.id;
        sections.forEach((s) => { if (s.offsetTop <= line) current = s.id; });
        if (window.innerHeight + y >= document.documentElement.scrollHeight - 4) current = sections.at(-1)?.id;
        links.forEach((a) => {
            const on = a.dataset.spy === current;
            a.classList.toggle('is-active', on);
            on ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current');
        });

        if (!reduce) {
            layers.forEach((el) => {
                const r = el.parentElement.getBoundingClientRect();
                if (r.bottom < -200 || r.top > window.innerHeight + 200) return;
                const speed = parseFloat(el.dataset.parallax) || 0.1;
                el.style.setProperty('--py', `${((r.top + r.height / 2 - window.innerHeight / 2) * -speed).toFixed(1)}px`);
            });
        }
    };
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => { update(); ticking = false; });
    }, { passive: true });
    window.addEventListener('resize', update);
    update();

    // Photo tilt that follows the pointer (mouse only).
    if (!reduce && window.matchMedia('(hover: hover)').matches) {
        root.querySelectorAll('[data-tilt]').forEach((el) => {
            el.addEventListener('pointermove', (e) => {
                const r = el.getBoundingClientRect();
                el.style.setProperty('--ry', `${(((e.clientX - r.left) / r.width) - 0.5) * 8}deg`);
                el.style.setProperty('--rx', `${(0.5 - ((e.clientY - r.top) / r.height)) * 6}deg`);
            });
            el.addEventListener('pointerleave', () => { el.style.setProperty('--rx', '0deg'); el.style.setProperty('--ry', '0deg'); });
        });
    }

    // Glow that follows the pointer over cards and tiles (mouse only).
    if (!reduce && window.matchMedia('(hover: hover)').matches) {
        root.querySelectorAll('[data-spot]').forEach((el) => {
            el.addEventListener('pointermove', (e) => {
                const r = el.getBoundingClientRect();
                el.style.setProperty('--mx', `${e.clientX - r.left}px`);
                el.style.setProperty('--my', `${e.clientY - r.top}px`);
            });
        });
    }

    // Ripple on gold buttons.
    if (!reduce) {
        root.querySelectorAll('.btn-gold').forEach((btn) => {
            btn.addEventListener('pointerdown', (e) => {
                const r = btn.getBoundingClientRect();
                const size = Math.max(r.width, r.height);
                const dot = document.createElement('span');
                dot.className = 'ripple-dot';
                dot.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - r.left - size / 2}px;top:${e.clientY - r.top - size / 2}px`;
                btn.appendChild(dot);
                dot.addEventListener('animationend', () => dot.remove());
            });
        });
    }
}
