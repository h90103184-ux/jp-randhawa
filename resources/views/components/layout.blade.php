@props(['title' => null, 'description' => null, 'image' => null, 'imageAlt' => null, 'noindex' => false, 'canonical' => null, 'jsonLd' => []])
@php
    $fullTitle = $title ? $title.' | '.config('agent.name') : config('agent.name').', '.config('agent.tagline');
    $description ??= 'Homes and commercial spaces for sale and rent with '.config('agent.name').', '.config('agent.brokerage').'. Call '.config('agent.phone').'.';
    $canonical ??= url()->current();
    $office = config('agent.office');
    $agentData = array_filter([
        '@type' => 'RealEstateAgent',
        '@id' => route('home').'#agent',
        'name' => config('agent.name'),
        'url' => route('home'),
        'image' => asset('images/brand/jp-original.webp'),
        'logo' => asset('images/brand/logo.png'),
        'address' => $office,
        'areaServed' => ['Brampton', 'Greater Toronto Area'],
        'telephone' => config('agent.phone_link'),
        'email' => config('agent.email'),
        'parentOrganization' => ['@type' => 'Organization', 'name' => config('agent.brokerage'), 'address' => $office, 'telephone' => config('agent.office_phone_link')],
        'sameAs' => array_values(config('agent.social')),
    ]);
    $site = ['@type' => 'WebSite', '@id' => route('home').'#website', 'name' => config('agent.name'), 'url' => route('home'), 'inLanguage' => 'en-CA', 'publisher' => ['@id' => route('home').'#agent']];
    $structuredData = ['@context' => 'https://schema.org', '@graph' => [$agentData, $site, ...$jsonLd]];
@endphp
<!DOCTYPE html>
<html lang="en-CA">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if ($noindex)
        <meta name="robots" content="noindex">
    @endif
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('agent.name') }}">
    <meta property="og:locale" content="en_CA">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $image ?? asset('images/brand/share.jpg') }}">
    <meta property="og:image:alt" content="{{ $imageAlt ?? config('agent.name').', '.config('agent.tagline') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <script>document.documentElement.classList.add('js')</script>
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) !!}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#main" class="btn btn-red sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-6 focus:py-3">Skip to content</a>
    <x-header />
    <main id="main" tabindex="-1" class="outline-none">{{ $slot }}</main>
    <x-footer />
    <button type="button" class="to-top" data-to-top aria-label="Back to top">
        <svg width="16" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 17V2M1.5 8.5 8 2l6.5 6.5"/></svg>
    </button>
</body>
</html>
