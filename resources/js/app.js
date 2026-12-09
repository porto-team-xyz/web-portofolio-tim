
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



// ---- Filter + pagination proyek ----
const PROJECT_PAGE_SIZE = 3;

const filterButtons = document.querySelectorAll('[data-filter]');
const projectCards = document.querySelectorAll('[data-members]');
const projectPager = document.getElementById('project-pager');
const projectPrev = document.getElementById('project-prev');
const projectNext = document.getElementById('project-next');
const projectPageLabel = document.getElementById('project-page');

let projectFilter = 'all';
let projectPage = 1;

function cardMatches(card, filter) {
    if (filter === 'all') return true;
    if (filter === '@tim') return card.dataset.team === 'true';
    return card.dataset.members.split('|').includes(filter);
}

function renderProjects() {
    const matched = [...projectCards].filter((card) => cardMatches(card, projectFilter));
    const totalPages = Math.max(1, Math.ceil(matched.length / PROJECT_PAGE_SIZE));

    projectPage = Math.min(projectPage, totalPages);

    const start = (projectPage - 1) * PROJECT_PAGE_SIZE;
    const visible = matched.slice(start, start + PROJECT_PAGE_SIZE);

    projectCards.forEach((card) => {
        const position = visible.indexOf(card);
        card.classList.toggle('hidden', position === -1);
        if (position !== -1) card.style.animationDelay = `${position * 120}ms`;
    });

    projectPager.hidden = totalPages <= 1;
    projectPageLabel.textContent = `${projectPage} / ${totalPages}`;
    projectPrev.disabled = projectPage === 1;
    projectNext.disabled = projectPage === totalPages;
}

filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
        projectFilter = button.dataset.filter;
        projectPage = 1;
        renderProjects();

        filterButtons.forEach((b) => {
            const isActive = b === button;
            b.classList.toggle('btn-primary', isActive);
            b.classList.toggle('btn-ghost', !isActive);
            b.setAttribute('aria-pressed', String(isActive));
        });
    });
});

projectPrev?.addEventListener('click', () => {
    projectPage -= 1;
    renderProjects();
});

projectNext?.addEventListener('click', () => {
    projectPage += 1;
    renderProjects();
});

if (projectCards.length) renderProjects();