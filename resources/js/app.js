// Палітра зберігається тільки в цьому браузері.
const root = document.documentElement;
const toggle = document.querySelector('#theme-toggle');
function updateThemeLabel() {
    const dark = root.classList.contains('dark');
    toggle.setAttribute('aria-pressed', String(dark));
    toggle.title = dark ? 'Увімкнути світлу тему' : 'Увімкнути темну тему';
}
updateThemeLabel();
toggle.addEventListener('click', () => {
    const dark = root.classList.toggle('dark');
    try { localStorage.setItem('searchhub-theme', dark ? 'dark' : 'light'); } catch {}
    updateThemeLabel();
});

const menu = document.querySelector('#main-menu');
const menuToggle = document.querySelector('#menu-toggle');
const profile = document.querySelector('.profile');
function showMenu(open) {
    menu.classList.toggle('is-open', open);
    menuToggle.setAttribute('aria-expanded', String(open));
}
menuToggle.addEventListener('click', () => showMenu(!menu.classList.contains('is-open')));
document.addEventListener('click', event => {
    if (!menuToggle.contains(event.target)) showMenu(false);
    if (profile && !profile.contains(event.target)) profile.open = false;
});
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (profile?.open) {
        profile.open = false;
        profile.querySelector('summary').focus();
    }
    if (menu.classList.contains('is-open')) {
        showMenu(false);
        menuToggle.focus();
    }
});
document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

// Попередній перегляд перед відправленням форми.
const preview = document.querySelector('#preview');
const initialImage = preview?.getAttribute('src');
let previewUrl;
document.querySelector('#image')?.addEventListener('change', event => {
    const file = event.target.files[0];
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = null;
    if (file && ['image/jpeg','image/png','image/webp'].includes(file.type)) {
        previewUrl = URL.createObjectURL(file);
    }
    preview.hidden = !(previewUrl || initialImage);
    if (!preview.hidden) preview.src = previewUrl || initialImage;
});

// Приклади заповнюють форму, але не відправляють запит автоматично.
document.querySelectorAll('[data-query]').forEach(example => {
    example.addEventListener('click', () => {
        const field = document.querySelector('#practice input');
        field.value = example.dataset.query;
        field.focus({ preventScroll: true });
    });
});

import { startJourney } from './journey.js';
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
const track = document.querySelector('.journey');
if (track) startJourney(track, reduced);

// Починаємо рух лише тоді, коли користувач дійшов до карток.
if ('IntersectionObserver' in window && 'animate' in Element.prototype) {
    const observe = new IntersectionObserver(entries => {
        const arrivals = entries.filter(e => e.isIntersecting);
        arrivals.forEach(({target}, i) => {
            observe.unobserve(target);
            if (reduced.matches || target.contains(document.activeElement)) return;
            const reveal = target.animate([
                { opacity: 0, translate: '0 32px' },
                { opacity: 1, translate: '0 0' }
            ], {
                duration: 630, delay: (i % 3) * 95,
                easing: 'cubic-bezier(.15,.72,.22,1)', fill: 'backwards'
            });
            target.addEventListener('focusin', event => {
                if (event.target.matches(':focus-visible')) reveal.finish();
            }, {once: true});
        });
    }, {threshold: .035});
    document.querySelectorAll('.cards > article,.cards > a,.metrics article,.experiment,.steps details')
        .forEach(element => observe.observe(element));
}
