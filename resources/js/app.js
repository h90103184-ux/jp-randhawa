import '../css/responsive.css';

const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];

/* Header: mobile menu and the property-type list */
const menuButton = $('[data-menu-button]');
const menu = $('[data-menu]');
function setMenu(open) {
    menu.classList.toggle('hidden', !open);
    menuButton.setAttribute('aria-expanded', open);
    menuButton.querySelector('span').textContent = open ? 'Close' : 'Menu';
}
menuButton?.addEventListener('click', () => setMenu(menu.classList.contains('hidden')));
menu?.addEventListener('click', (e) => e.target.closest('a') && setMenu(false));

const types = $('[data-types]');
const typesButton = $('[data-types-button]');
function setTypes(open) {
    types.classList.toggle('hidden', !open);
    typesButton.setAttribute('aria-expanded', open);
}
typesButton?.addEventListener('click', () => setTypes(types.classList.contains('hidden')));
document.addEventListener('click', (e) => types && !e.target.closest('[data-types-root]') && setTypes(false));
document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (types && !types.classList.contains('hidden')) {
        setTypes(false);
        typesButton.focus();
    }
    if (menu && !menu.classList.contains('hidden')) {
        setMenu(false);
        menuButton.focus();
    }
});

/* Photos and the logo open once, when they come into view */
const seen = new IntersectionObserver(
    (entries) =>
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            seen.unobserve(entry.target);
        }),
    { rootMargin: '0px 0px -8% 0px' },
);
$$('[data-cut]').forEach((el) => {
    // A clipped element never counts as visible, so its parent is watched instead.
    const watcher = new IntersectionObserver(
        ([entry]) => {
            if (!entry.isIntersecting) return;
            el.classList.add('is-in');
            watcher.disconnect();
        },
        { rootMargin: '0px 0px -8% 0px' },
    );
    watcher.observe(el.parentElement);
});
$$('.logo-split, [data-reveal]').forEach((el) => seen.observe(el));

/* Back to top: appears after the first screen; the smooth scroll comes from app.css */
const toTop = $('[data-to-top]');
if (toTop) {
    const toggle = () => toTop.classList.toggle('is-in', window.scrollY > 500);
    window.addEventListener('scroll', toggle, { passive: true });
    toggle();
    toTop.addEventListener('click', () => {
        window.scrollTo({ top: 0 });
        $('#main').focus({ preventScroll: true });
    });
}

/* Footer: mark the box that holds both logos, so they sit side by side on small screens */
const footerImages = $$('footer img');
const homelife = footerImages.find((img) => /homelife/i.test(img.src + img.alt)) ?? footerImages[1];
if (homelife && homelife !== footerImages[0]) {
    let box = homelife.parentElement;
    while (!box.contains(footerImages[0])) box = box.parentElement;
    if (box.tagName !== 'FOOTER') box.classList.add('footer-logos');
}

/* Grid or list view, remembered on this device */
const listings = $('[data-listings]');
if (listings) {
    const buttons = $$('[data-view]');
    const setView = (view) => {
        listings.classList.toggle('is-list', view === 'list');
        buttons.forEach((b) => b.setAttribute('aria-pressed', b.dataset.view === view));
        try {
            localStorage.setItem('listing-view', view);
        } catch {}
    };
    buttons.forEach((b) => b.addEventListener('click', () => setView(b.dataset.view)));
    let saved = 'grid';
    try {
        saved = localStorage.getItem('listing-view') || 'grid';
    } catch {}
    setView(saved);
    $('[data-sort]')?.addEventListener('change', (e) => e.target.form.requestSubmit());
}

/* Leave empty fields out of the search address */
$$('form[data-search]').forEach((form) =>
    form.addEventListener('formdata', (e) => {
        for (const [key, value] of [...e.formData]) if (value === '') e.formData.delete(key);
    }),
);

/* Contact form: stop double sends, and move to the result */
$$('form[data-contact]').forEach((form) =>
    form.addEventListener('submit', () => {
        const button = $('[type=submit]', form);
        button.disabled = true;
        button.textContent = 'Sending…';
    }),
);
window.addEventListener('pageshow', (e) => {
    if (e.persisted) $$('form[data-contact] [type=submit]').forEach((b) => ((b.disabled = false), (b.textContent = 'Send message')));
});
$('[data-focus]')?.focus({ preventScroll: true });

/* All photos on one screen */
const photos = $('[data-photos]');
if (photos) {
    $('[data-open-photos]').addEventListener('click', () => photos.showModal());
    $('[data-close-photos]').addEventListener('click', () => photos.close());
}

/* Sliders and the map are only downloaded on pages that use them */
if ($('.swiper')) import('./sliders').then((m) => m.initSliders());
if ($('[data-map]')) import('./map').then((m) => m.initMap($('[data-map]')));
