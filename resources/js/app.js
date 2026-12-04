
// ---- Hamburger menu ----
const toggle = document.getElementById('nav-toggle');
const menu = document.getElementById('mobile-menu');

function setMenu(open) {
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
}

toggle?.addEventListener('click', () => {
    setMenu(toggle.getAttribute('aria-expanded') !== 'true');
});

// tutup menu jika navigasi di tekan
menu?.querySelectorAll('a').forEach((a) => {
    a.addEventListener('click', () => setMenu(false));
});

// scrollspy links aktif ketika di halaman section
const navLinks = document.querySelectorAll('[data-nav-link]');
const sections = [...navLinks].map((link) => document.getElementById(link.dataset.navLink)).filter(Boolean);

const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            navLinks.forEach((link) => {
                link.classList.toggle(
                    "text-accent",
                    link.dataset.navLink === entry.target.id,
                );
            });
        });
    },
    { rootMargin: "-45% 0px -50% 0px" },
);
sections.forEach((section) => observer.observe(section));

//Scroll-Triggered Animation 
const animObserver = new IntersectionObserver(
    (entries, obs) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("in-view");
            obs.unobserve(entry.target);
        });
    },
    { threshold: 0.15 },
);

document
    .querySelectorAll("[data-anim]")
    .forEach((el) => animObserver.observe(el));
