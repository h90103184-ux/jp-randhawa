<x-layout title="Page not found" :noindex="true">
    <section class="on-dark relative flex min-h-[36rem] items-center overflow-hidden text-white">
        <img src="{{ asset('images/types/single-family.webp') }}" alt="" width="1500" height="1000" class="absolute inset-0 size-full object-cover">
        <div class="absolute inset-0 bg-linear-to-r from-maroon via-maroon/80 to-red/40"></div>
        <div class="wrap relative py-20">
            <h1 class="rise h-page">No home at this address</h1>
            <p class="rise mt-4 max-w-prose text-lg text-white/90" style="--d: .15s">The page may have moved, or the property may be off the market.</p>
            <div class="rise mt-7 flex flex-wrap gap-3" style="--d: .3s">
                <a class="btn btn-white" href="{{ route('properties.index') }}">See all properties</a>
                <a class="btn btn-glass" href="{{ route('home') }}">Go to the home page</a>
            </div>
        </div>
    </section>
</x-layout>
