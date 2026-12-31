@php use App\Enums\PropertyType; @endphp
<x-layout title="Real Estate Agent in Brampton, Ontario"
    :description="config('agent.name').' helps you buy, sell or rent homes and commercial property in Brampton and the Greater Toronto Area. Call '.config('agent.phone').'.'">
    {{-- Main banner --}}
    <section class="grad-red">
               <x-hero-banner />
        <div class="wrap py-9 lg:py-10">
            <div class="rise rounded-3xl bg-white px-5 shadow-2xl shadow-maroon/50 sm:px-7" style="--d: 0.15s"><x-search-bar /></div>
        </div>
    </section>

    <div class="grad-light">
        {{-- Property types --}}
        <section class="wrap pt-20 lg:pt-28">
            <h2 class="h-section">What are you looking for?</h2>
            <div class="mt-9 grid auto-rows-44 grid-cols-2 gap-3 sm:auto-rows-56 sm:gap-4 lg:grid-cols-5">
                @foreach ([PropertyType::SingleFamily, PropertyType::Villa, PropertyType::Condominium, PropertyType::Apartment, PropertyType::ApartmentBuilding, PropertyType::Office, PropertyType::Shop] as $type)
                    <div @class(['col-span-2 row-span-2' => $loop->first])>
                        <a data-cut style="--d: {{ $loop->index * 0.07 }}s" href="{{ route('properties.index', ['type' => $type->value]) }}"
                            class="tile relative block size-full overflow-hidden rounded-2xl bg-maroon text-white lg:rounded-3xl">
                            <img src="{{ asset('images/types/'.$type->value.'.webp') }}" alt="" width="1500" height="1000" loading="lazy" class="absolute inset-0 size-full object-cover">
                            <span class="absolute inset-x-0 bottom-0 z-10 p-4 sm:p-5">
                                <span @class(['block leading-tight font-bold', 'text-3xl sm:text-4xl' => $loop->first, 'text-lg sm:text-xl' => ! $loop->first])>{{ $type->label() }}</span>
                                <span class="mt-0.5 block text-white/85">{{ $counts[$type->value] ?? 0 }} listed</span>
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Latest --}}
        <section class="wrap pt-20 pb-8 lg:pt-28 lg:pb-10">
            <div class="mb-9 flex flex-wrap items-end justify-between gap-4">
                <h2 class="h-section">Latest properties</h2>
                <a class="btn btn-line max-md:hidden" href="{{ route('properties.index') }}">See all properties</a>
            </div>
            @if ($latest->isEmpty())
                <p class="max-w-prose text-slate">New listings are on the way. <a class="link" href="#contact">Tell JP what you need</a> and he will let you know first.</p>
            @else
                <div class="listings">
                    @foreach ($latest as $property)
                        <x-property-card :property="$property" :delay="($loop->index % 3) * 0.12" />
                    @endforeach
                </div>
            @endif
            {{-- Phones: the same link, large and below the properties --}}
            <a class="btn see-all mt-10 w-full md:hidden" data-reveal href="{{ route('properties.index') }}">
                See all properties
                <svg width="18" height="16" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m10 1 7 7-7 7M17 8H0"/></svg>
            </a>
        </section>
    </div>

    {{-- About --}}
    <section id="about" class="wrap pt-8 pb-16 lg:pt-10 lg:pb-24">
        <div style="display: flex; flex-wrap: wrap; align-items: flex-start; gap: 3rem 5rem;">
            <div style="flex: 0 1 438px;">
                <img src="{{ asset('images/brand/jp-original.webp') }}" alt="Portrait of JP Randhawa" width="438" height="481" loading="lazy" class="rounded-3xl">
            </div>
            <div style="flex: 1 1 min(100%, 26rem); min-width: 0;">
                <h2 class="h-section">About JP Randhawa</h2>
                <div class="about-card mt-6 space-y-4 text-lg">
                    <p>JP Randhawa is a dedicated and multi-award-winning Sales Representative with Homelife/Miracle Realty Ltd. Brokerage in Brampton, Ontario, proudly serving clients across the Greater Toronto Area as their trusted “Home Finder.” With a strong career path focused on residential and commercial real estate, he specializes in helping clients buy, sell, and invest with confidence, combining deep local market knowledge, MLS expertise, and a client-first approach. Affiliated with Homelife’s Higher Standards brand and independently owned and operated brokerage, JP brings proven experience, professionalism, and results-driven service to every transaction. Clients consistently praise his reliability, clear communication, market insight, and commitment to delivering successful outcomes, making him a highly trusted and well-regarded realtor known for positive feedback and lasting client relationships.</p>
                </div>
                <dl class="mt-6 grid gap-x-8 gap-y-6 rounded-3xl bg-linear-to-br from-ice to-white p-7 ring-1 ring-line sm:grid-cols-2">
                    <div><dt class="text-slate">Cell</dt><dd class="text-xl font-bold"><a class="hover:text-red" href="tel:{{ config('agent.phone_link') }}">{{ config('agent.phone') }}</a></dd></div>
                    <div><dt class="text-slate">Email</dt><dd class="text-lg font-bold break-all"><a class="hover:text-red" href="mailto:{{ config('agent.email') }}">{{ config('agent.email') }}</a></dd></div>
                    <div><dt class="text-slate">Works in</dt><dd class="text-lg font-bold">Residential and commercial</dd></div>
                    <div><dt class="text-slate">Recognition</dt><dd class="text-lg font-bold">{{ config('agent.recognition') }}</dd></div>
                </dl>
            </div>
        </div>
    </section>

    {{-- Brokerage --}}
    <section class="wrap pb-16 lg:pb-24" aria-labelledby="brokerage-title">
        <div class="brokerage" data-reveal>
            <div class="brokerage-logo">
                <img src="{{ asset('images/brand/homelife-miracle.webp') }}" alt="{{ config('agent.brokerage') }}. Independently owned and operated" width="674" height="502" loading="lazy">
            </div>
            <div class="p-7 sm:p-10 lg:p-14">
                <h2 id="brokerage-title" class="text-3xl sm:text-4xl">Backed by HomeLife/Miracle Realty</h2>
                <p class="mt-4 max-w-prose text-lg">{{ config('agent.name') }} is a Sales Representative with {{ config('agent.brokerage') }}, an independently owned and operated HomeLife office in Brampton.</p>
                <dl class="mt-8 grid gap-x-8 gap-y-5 border-t border-line pt-6 sm:grid-cols-2">
                    <div><dt class="text-slate">Office</dt><dd class="font-bold">{{ config('agent.office_address') }}</dd></div>
                    <div><dt class="text-slate">Office phone</dt><dd class="font-bold"><a class="hover:text-red" href="tel:{{ config('agent.office_phone_link') }}">{{ config('agent.office_phone') }}</a></dd></div>
                </dl>
            </div>
        </div>
    </section>

    {{-- Testimonials: hidden until a real one is published --}}
    @if ($testimonials->isNotEmpty())
        <section class="grad-light py-20 lg:py-24" data-slider aria-label="Client reviews">
            <div class="wrap">
                <h2 class="h-section">What clients say</h2>
                <div class="swiper main mt-10">
                    <div class="swiper-wrapper">
                        @foreach ($testimonials as $testimonial)
                            <figure class="swiper-slide">
                                <blockquote class="max-w-[60ch] text-2xl leading-snug font-medium sm:text-3xl">{{ $testimonial->quote }}</blockquote>
                                <figcaption class="mt-6"><span class="font-bold">{{ $testimonial->client_name }}</span>@if ($testimonial->client_detail)<br><span class="text-slate">{{ $testimonial->client_detail }}</span>@endif</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
                @if ($testimonials->count() > 1)
                    <div class="mt-9"><x-slider-buttons label="review" /></div>
                @endif
            </div>
        </section>
    @endif

    <x-contact-panel />
</x-layout>
