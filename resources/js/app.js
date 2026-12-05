// const toggle = document.getElementById('nav-toggle');
// const menu = document.getElementById('mobile-menu');

// toggle?.addEventListener('click', () => {
//     const isHidden = menu.classList.toggle('hidden');
//     toggle.setAttribute('aria-expanded', String(!isHidden));
// })

// // hidded menu ketika click navigasi
// menu?.querySelectorAll('a').forEach((a) => {
//     a.addEventListener('click', ()=>{
//         menu.classList.add('hidden');
//         toggle.setAttribute('aria-expanded', 'false');
//     });
// });

// scrollspy links aktif ketika di halaman section
// const navlinks = document.querySelectorAll('[data-nav-link]');
// const sections = [...navlinks].map((link) => document.getElementById('link.dataset.navlink')).filter(Boolean);

// const observer = new IntersectionObserver(
//     (entries) => {
//         entries.forEach((entry) => {
//             if (!entry.isIntersecting) return;
//             navlinks.forEach((link) => {
//                 link.addEventListener.toggle(
//                     "text-accent",
//                     link.dataset.navlink === entry.target.id,
//                 );
//             });
//         });
//     },
//     { rootMargin: "-45% 0px -50% 0px" },
// );
// sections.forEach((section) => observer.observe(section));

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

menu?.querySelectorAll('a').forEach((a) => {
    a.addEventListener('click', () => setMenu(false));
});