// Public home page: fade sections in as they scroll into view, highlight the current menu item, shadow the sticky header.
export default function landing() {
    const root = document.querySelector('[data-landing]');
    if (!root) return;

    // Scroll reveals.
    const items = root.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        items.forEach((el) => io.observe(el));
    } else {
        items.forEach((el) => el.classList.add('is-visible'));
    }

    // Menu highlight: the section nearest the top, just under the header, is the current one.
    const links = root.querySelectorAll('[data-spy]');
    const sections = [...new Set([...links].map((a) => a.dataset.spy))]
        .map((id) => document.getElementById(id)).filter(Boolean);
    const header = root.querySelector('[data-landing-header]');
    const update = () => {
        header?.classList.toggle('is-scrolled', window.scrollY > 8);
        const line = window.scrollY + 120;
        let current = sections[0]?.id;
        sections.forEach((s) => { if (s.offsetTop <= line) current = s.id; });
        if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) current = sections.at(-1)?.id;
        links.forEach((a) => {
            const on = a.dataset.spy === current;
            a.classList.toggle('is-active', on);
            on ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current');
        });
    };
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => { update(); ticking = false; });
    }, { passive: true });
    window.addEventListener('resize', update);
    update();
}
