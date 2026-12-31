{{--
    Main banner. The picture always fills the full width. The banner is never taller than what is left
    under the 5rem header, so the buttons show without scrolling; the picture loses its lower edge instead.
    The logos, heading and buttons are real elements. Their sizes are in --p: one pixel of a 1376 x 768 design.
--}}
<style>
    .hero { --strip: 10.6vw; container-type: inline-size; }
    .hero-stage {
        --h: min(55.814cqw, max(100dvh - 5rem - 1px, 15rem)); /* 768 / 1376 = 55.814% */
        --p: calc(min(100cqw, var(--h) * 1.988) / 1376);
        position: relative; height: var(--h); overflow: hidden; background: #610004; color: #fff;
    }
    .hero-art { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 50% 12%; }
    .hero-stage::after { content: ""; position: absolute; inset: 0; background: linear-gradient(90deg, rgb(80 0 3 / 0.8), rgb(80 0 3 / 0.66) 30%, rgb(80 0 3 / 0.45) 46%, transparent 62%); }
    .hero-copy { position: absolute; z-index: 1; left: 4.94cqw; bottom: calc(var(--p) * 34); }
    .hero-copy img { display: block; width: auto; }
    .hero-homelife { height: calc(var(--p) * 75); }
    .hero-award { height: calc(var(--p) * 95); margin-top: calc(var(--p) * 18); }
    .hero-copy h1 { margin-top: calc(var(--p) * 24); font-size: calc(var(--p) * 108); line-height: 1.02; white-space: nowrap; text-shadow: 0 0.03em 0.05em rgb(0 0 0 / 0.75), 0 0.04em 0.16em rgb(0 0 0 / 0.6); }
    .hero-copy p { margin-top: calc(var(--p) * 18); font-size: calc(var(--p) * 33); line-height: 1.3; white-space: nowrap; text-shadow: 0 0.05em 0.2em rgb(0 0 0 / 0.7); }
    .hero-links { display: flex; gap: calc(var(--p) * 22); margin-top: calc(var(--p) * 28); }
    .hero-link { position: relative; display: grid; place-items: center; height: calc(var(--p) * 80); padding-inline: calc(var(--p) * 40); border: max(1px, var(--p) * 2) solid #fff; border-radius: 999px; font-size: calc(var(--p) * 28); font-weight: 600; line-height: 1; white-space: nowrap; transition: background 0.2s, color 0.2s; }
    .hero-link-contact { background: #fff; color: #000; }
    .hero-link-contact:hover { background: var(--color-gold); border-color: var(--color-gold); }
    .hero-link-properties { background: rgb(74 1 4 / 0.6); }
    .hero-link-properties:hover { background: #fff; color: #000; }
    .hero-link:focus-visible { outline: 3px solid #fff; outline-offset: 3px; }
    .hero-strip { height: var(--strip); border-top: 4px solid #a99170; background: #fff; }
    .hero-strip > div { display: flex; align-items: center; justify-content: space-between; height: 100%; max-width: 85rem; margin-inline: auto; padding: 0.3rem 1.25rem; }
    .hero-strip img { height: 100%; width: auto; }
    @media (max-width: 47.99rem) {
        /* The buttons are small on a phone, so the area that can be tapped is taller. */
        .hero-link::after { content: ""; position: absolute; inset: -0.7rem 0; }
        .hero-strip > div > img { height: auto; width: 50%; }
        .hero-strip a { height: auto !important; width: 37%; }
        .hero-strip a img { height: auto; width: 100%; }
    }
    @media (min-width: 48rem) {
        .hero { --strip: 8.5vw; }
        .hero-strip { border-top-width: 5px; }
        .hero-strip > div { padding: 0.35rem 2rem; }
    }
    @media (min-width: 64rem) { .hero { --strip: clamp(4.5rem, 13dvh, 7rem); } }
</style>
<div class="hero">
    <div class="hero-stage">
        <img class="hero-art" src="{{ asset('images/brand/hero/top-header-clean.jpg') }}" width="1376" height="768" fetchpriority="high" alt="JP Randhawa in front of the city">
        <div class="hero-copy">
            <img class="hero-homelife" src="{{ asset('images/brand/hero/homelife.webp') }}" width="452" height="84" alt="HomeLife/Miracle Realty Ltd., Brokerage">
            <img class="hero-award" src="{{ asset('images/brand/hero/award.webp') }}" width="314" height="116" alt="Multi award winner">
            <h1>Find a home<br>that feels right</h1>
            <p>Buy, sell or rent with one agent beside you, from<br>the first viewing to the keys.</p>
            <div class="hero-links">
                <a href="#contact" class="hero-link hero-link-contact">Schedule an appointment</a>
                <a href="{{ route('properties.index') }}" class="hero-link hero-link-properties">See properties</a>
            </div>
        </div>
    </div>
    <div class="hero-strip">
        <div>
            <img src="{{ asset('images/brand/hero/name.webp') }}" width="715" height="140" alt="JP Randhawa, Your Home Finder">
            <a href="tel:{{ config('agent.phone_link') }}" style="height: 100%"><img src="{{ asset('images/brand/hero/cell.webp') }}" width="505" height="140" alt="Cell {{ config('agent.phone') }}, www.jprandhawa.ca"></a>
        </div>
    </div>
</div>
