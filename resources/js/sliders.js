import Swiper from 'swiper';
import { A11y, Keyboard, Navigation, Thumbs } from 'swiper/modules';

export function initSliders() {
    document.querySelectorAll('[data-slider]').forEach((root) => {
        const count = root.querySelector('[data-count]');
        const thumbsEl = root.querySelector('.thumbs');
        const thumbs = thumbsEl && new Swiper(thumbsEl, { modules: [Thumbs], slidesPerView: 4.4, spaceBetween: 10, watchSlidesProgress: true, breakpoints: { 640: { slidesPerView: 6.4 } } });
        const total = root.querySelectorAll('.main .swiper-slide').length;
        const update = (s) => count && (count.textContent = `${s.activeIndex + 1} of ${total}`);

        new Swiper(root.querySelector('.main'), {
            modules: [A11y, Keyboard, Navigation, Thumbs],
            keyboard: { enabled: true, onlyInViewport: true },
            speed: 800,
            rewind: true,
            navigation: { prevEl: root.querySelector('[data-prev]'), nextEl: root.querySelector('[data-next]') },
            ...(thumbs && { thumbs: { swiper: thumbs } }),
            on: { init: update, slideChange: update },
        });
    });
}
