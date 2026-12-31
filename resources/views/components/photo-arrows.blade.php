{{-- Previous and next arrows on top of the listing photo. The styles are here so no "npm run build" is needed. --}}
<style>
    .photo-arrow {
        position: absolute; top: 50%; z-index: 10; translate: 0 -50%;
        display: grid; place-items: center; width: 3.25rem; height: 3.25rem;
        border-radius: 50%; background: #fff; color: #000; cursor: pointer;
        box-shadow: 0 2px 14px rgb(0 0 0 / .35); transition: background-color .2s, color .2s;
    }
    .photo-arrow[data-prev] { left: 1rem; }
    .photo-arrow[data-next] { right: 1rem; }
    @media (hover: hover) { .photo-arrow:hover { background: #da1218; color: #fff; } }
    .photo-arrow:focus-visible { outline: 3px solid #da1218; outline-offset: 3px; }
    @media (max-width: 639px) {
        .photo-arrow { width: 2.75rem; height: 2.75rem; }
        .photo-arrow[data-prev] { left: .6rem; }
        .photo-arrow[data-next] { right: .6rem; }
    }
</style>
<button type="button" data-prev class="photo-arrow" aria-label="Previous photo"><svg width="12" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m10 2-8 8 8 8"/></svg></button>
<button type="button" data-next class="photo-arrow" aria-label="Next photo"><svg width="12" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 2 8 8-8 8"/></svg></button>
