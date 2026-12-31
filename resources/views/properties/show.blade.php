@php
    $photo = $property->images->first();
    $details = $property->details ?? [];
    $overview = $details['Overview'] ?? [];
    // Named rows become tables; plain lists become tick lists.
    [$lists, $tables] = collect($details)->except('Overview')->partition(fn ($group) => is_array($group) && array_is_list($group))->map->all();
    // A list whose lines are split with | is a grid, such as the rooms of a house.
    [$grids, $checks] = collect($lists)->partition(fn ($rows) => str_contains($rows[0], '|'))->map->all();

    // Structured data for search engines. Listings without a public price get no offer.
    $isRent = $property->status === App\Enums\ListingStatus::Rent;
    $jsonLd = $property->is_sample ? [] : [
        array_filter([
            '@type' => 'RealEstateListing',
            'name' => $property->title,
            'url' => route('properties.show', $property),
            'description' => Str::limit($property->description, 500),
            'datePosted' => $property->published_at->toDateString(),
            'image' => $property->images->map->url->all(),
            'contentLocation' => array_filter([
                '@type' => 'Place',
                'address' => array_filter([
                    '@type' => 'PostalAddress',
                    'streetAddress' => $property->address,
                    'addressLocality' => $property->city,
                    'addressRegion' => $property->province,
                    'postalCode' => $property->postal_code,
                    'addressCountry' => 'CA',
                ]),
                'geo' => $property->latitude && $property->longitude
                    ? ['@type' => 'GeoCoordinates', 'latitude' => $property->latitude, 'longitude' => $property->longitude] : null,
            ]),
            'offers' => $property->price > 0 ? array_filter([
                '@type' => 'Offer',
                'price' => $property->price,
                'priceCurrency' => 'CAD',
                'priceSpecification' => $isRent ? ['@type' => 'UnitPriceSpecification', 'price' => $property->price, 'priceCurrency' => 'CAD', 'unitCode' => 'MON'] : null,
                'businessFunction' => 'http://purl.org/goodrelations/v1#'.($isRent ? 'LeaseOut' : 'Sell'),
                'availability' => 'https://schema.org/'.($property->sold_on ? 'SoldOut' : 'InStock'),
                'offeredBy' => ['@id' => route('home').'#agent'],
            ]) : null,
        ]),
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Properties', 'item' => route('properties.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $property->title],
        ]],
    ];
@endphp
<x-layout :title="$property->title" :json-ld="$jsonLd" :image-alt="$photo && ! $property->is_sample ? $photo->alt : null" :noindex="$property->is_sample" :image="$photo && ! $property->is_sample ? $photo->url : null"
    :description="Str::limit($property->kind.' '.strtolower($property->status_label).' in '.$property->city.', '.$property->formatted_price.'. '.$property->description, 155)">
    <div class="grad-light">
    <article class="wrap py-10 lg:py-14">
        <a class="link" href="{{ route('properties.index') }}">All properties</a>
        <div class="mt-6 mb-8 flex flex-wrap items-end justify-between gap-x-12 gap-y-4">
            <div>
                <h1 class="h-page max-w-[24ch]">{{ $property->title }}</h1>
                <p class="mt-3 text-lg text-slate">{{ $property->location }}</p>
                @unless ($property->is_sample)
                    <p class="mt-1 font-semibold">{{ config('agent.brokerage') }}</p>
                @endunless
            </div>
            <div class="lg:text-right">
                <p class="flex items-center gap-2 font-semibold lg:justify-end">
                    @if ($property->is_new)<span class="rounded-full bg-red px-3 py-0.5 text-sm font-bold text-white">New</span>@endif
                    @if ($property->sold_on)<span class="rounded-full bg-black px-3 py-0.5 text-sm font-bold text-white">Sold</span>@else{{ $property->status_label }}@endif
                </p>
                <p class="text-4xl font-extrabold tracking-tight text-red tabular-nums sm:text-5xl">{{ $property->formatted_price }}</p>
                @if ($property->list_price)<p class="mt-1 text-slate">List ${{ number_format($property->list_price) }}</p>@endif
                @isset($overview['Taxes'])<p class="mt-1 text-slate">Taxes {{ $overview['Taxes'] }}</p>@endisset
                <p class="text-slate">{{ $property->reference }}</p>
            </div>
        </div>

        @if ($property->is_sample)
            <p class="mb-6 rounded-xl bg-white px-5 py-3 font-medium ring-1 ring-line">This is a sample listing that shows the layout. It is not a real property.</p>
        @endif
        @if ($property->notice)
            <p class="mb-6 rounded-xl bg-white px-5 py-3 font-medium ring-1 ring-line">{{ $property->notice }}</p>
        @endif

        @if ($overview)
            <dl class="mb-8 gap-px overflow-hidden rounded-2xl bg-line ring-1 ring-line" style="display: flex; flex-wrap: wrap">
                @foreach (Arr::except($overview, 'Taxes') + array_filter([
                    'Bedrooms' => $property->bedrooms,
                    'Bathrooms' => $property->bathrooms,
                    'Garages' => $property->garages,
                    'Year built' => $property->year_built,
                ]) + ['Days on market' => $property->days_on_market] as $label => $value)
                    <div class="bg-white px-5 py-4" style="flex: 1 1 9rem"><dt class="text-slate">{{ $label }}</dt><dd class="text-lg font-bold">{{ $value }}</dd></div>
                @endforeach
            </dl>
        @endif

        <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,25rem)] lg:gap-12">
            <div class="min-w-0">
                @if ($property->images->isNotEmpty())
                    <section data-slider aria-label="Photos">
                        <div class="relative">
                        <div class="swiper main overflow-hidden rounded-3xl bg-maroon">
                            <div class="swiper-wrapper">
                                @foreach ($property->images as $image)
                                    <div class="swiper-slide">
                                        <div class="relative aspect-4/3 overflow-hidden sm:aspect-16/9">
                                            <img src="{{ $image->url }}" alt="" loading="lazy" class="absolute inset-0 size-full scale-125 object-cover opacity-60 blur-2xl">
                                            <img src="{{ $image->url }}" alt="{{ $image->alt }}" @if (! $loop->first) loading="lazy" @endif class="absolute inset-0 size-full object-contain">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @if ($property->images->count() > 1)
                            <x-photo-arrows />
                        @endif
                        </div>
                        @if ($property->images->count() > 1)
                            <div class="swiper thumbs mt-3">
                                <div class="swiper-wrapper">
                                    @foreach ($property->images as $image)
                                        <button type="button" class="swiper-slide overflow-hidden rounded-lg" aria-label="Show photo {{ $loop->iteration }}"><img src="{{ $image->url }}" alt="" loading="lazy" class="relative -z-10 aspect-3/2 w-full object-cover"></button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                <span data-count class="font-semibold tabular-nums"></span>
                                <button type="button" class="btn btn-line" data-open-photos>See all {{ $property->images->count() }} photos</button>
                            </div>
                        @endif
                    </section>
                @endif

                <section class="mt-14">
                    <h2 class="text-3xl">{{ $overview ? 'Client Remarks' : 'Details' }}</h2>
                    <p class="mt-4 max-w-[70ch] text-lg whitespace-pre-line">{{ $property->description }}</p>
                </section>

                @unless ($overview)
                    <dl class="mt-8 grid border-t-2 border-black sm:grid-cols-2 sm:gap-x-10">
                        @foreach (array_filter([
                            'Listing number' => $property->reference,
                            'Type' => $property->kind,
                            'Bedrooms' => $property->bedrooms,
                            'Bathrooms' => $property->bathrooms,
                            'Garages' => $property->garages,
                            'Area' => $property->area_sqft ? number_format($property->area_sqft).' sq ft' : null,
                            'Year built' => $property->year_built,
                            'City' => $property->city,
                        ]) as $label => $value)
                            <div class="flex justify-between gap-4 border-b border-line py-3"><dt class="shrink-0 text-slate">{{ $label }}</dt><dd class="text-right font-semibold">{{ $value }}</dd></div>
                        @endforeach
                    </dl>
                @endunless

                {{-- Long rows go first across the full width; short ones sit in two columns --}}
                @foreach ($tables as $name => $rows)
                    @php [$long, $short] = collect($rows)->partition(fn ($value) => mb_strlen($value) > 60); @endphp
                    <section class="mt-14">
                        <h2 class="text-3xl">{{ $name }}</h2>
                        <dl class="mt-6 grid border-t-2 border-black sm:grid-cols-2 sm:gap-x-10">
                            @foreach ($short as $label => $value)
                                <div class="grid grid-cols-2 gap-4 border-b border-line py-3"><dt class="text-slate">{{ $label }}</dt><dd class="font-semibold">{{ $value === '' ? '–' : $value }}</dd></div>
                            @endforeach
                            @foreach ($long as $label => $value)
                                <div class="grid gap-x-4 gap-y-1 border-b border-line py-3 sm:col-span-2 sm:grid-cols-[calc(25%-1.5rem)_1fr]"><dt class="text-slate">{{ $label }}</dt><dd class="font-semibold wrap-anywhere">{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                    </section>
                @endforeach

                @foreach ($grids as $name => $rows)
                    @php $rows = array_map(fn ($row) => array_map('trim', explode('|', $row)), $rows); @endphp
                    <section class="mt-14">
                        <h2 class="text-3xl">{{ $name }}</h2>
                        <div class="mt-6 border-t-2 border-black" style="overflow-x: auto" tabindex="0" role="region" aria-label="{{ $name }}">
                            <table style="width: 100%; min-width: {{ count($rows[0]) > 3 ? '40rem' : '0' }}; border-collapse: collapse; text-align: left">
                                <thead><tr class="border-b border-line">@foreach ($rows[0] as $cell)<th scope="col" class="py-3 text-slate" style="padding-right: 1rem; font-weight: 400">{{ $cell }}</th>@endforeach</tr></thead>
                                <tbody>
                                    @foreach (array_slice($rows, 1) as $row)
                                        <tr class="border-b border-line">@foreach ($row as $cell)<td class="py-3 font-semibold" style="padding-right: 1rem">{{ $cell === '' ? '–' : $cell }}</td>@endforeach</tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endforeach

                @if ($property->features->isNotEmpty() || $checks)
                    <div class="mt-14 grid gap-10 sm:grid-cols-2">
                        @foreach (array_filter(['Features' => $property->features->pluck('name')->all()] + $checks) as $name => $items)
                            <section @class(['sm:col-span-2' => ! $checks])>
                                <h2 class="text-3xl">{{ $name }}</h2>
                                <ul class="mt-5 flex flex-wrap gap-x-10 gap-y-2.5">
                                    @foreach ($items as $item)
                                        <li class="flex items-center gap-3"><svg width="16" height="13" fill="none" stroke="#da1218" stroke-width="3" aria-hidden="true"><path d="m1 6 5 5 9-10"/></svg>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endforeach
                    </div>
                @endif

                @if ($property->latitude && $property->longitude)
                    <section class="mt-14">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="text-3xl">Map</h2>
                            @if ($property->address)
                                <a class="btn btn-line" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?{{ http_build_query(['api' => 1, 'destination' => $property->address.', '.$property->city.', '.$property->province.' '.$property->postal_code]) }}">Directions</a>
                            @endif
                        </div>
                        <div data-map data-lat="{{ $property->latitude }}" data-lng="{{ $property->longitude }}" data-zoom="{{ $property->address ? 15 : 12 }}" data-label="{{ $property->title }}" data-price="{{ $property->address ? $property->short_price : '' }}" class="mt-5 h-96 overflow-hidden rounded-3xl bg-ice" role="region" aria-label="Map"></div>
                        @unless ($property->address)
                            <p class="mt-2 text-slate">The pin shows the city, not the exact address.</p>
                        @endunless
                    </section>
                @endif
            </div>

            <aside class="self-start rounded-3xl bg-white p-6 ring-1 ring-line lg:sticky lg:top-24">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/brand/jp-original.webp') }}" alt="" width="438" height="481" class="size-20 rounded-full object-cover">
                    <div>
                        <p class="text-xl leading-tight font-bold">{{ config('agent.listing_name') }}</p>
                        <p class="text-slate">{{ config('agent.listing_title') }}</p>
                        <a class="link" href="tel:{{ config('agent.phone_link') }}">{{ config('agent.phone') }}</a>
                    </div>
                </div>
                <div class="mt-4 mb-6 border-b border-line pb-5 text-[0.95rem]">
                    <p class="font-semibold">{{ config('agent.brokerage') }}</p>
                    <p>{{ config('agent.office_address') }}</p>
                    <p>O. <a class="hover:text-red" href="tel:{{ config('agent.office_phone_link') }}">{{ config('agent.office_phone') }}</a> &nbsp; F. {{ config('agent.office_fax') }}</p>
                    <p><a class="break-all hover:text-red" href="mailto:{{ config('agent.listing_email') }}">{{ config('agent.listing_email') }}</a></p>
                </div>
                <h2 class="mb-4 text-2xl">{{ $property->sold_on ? 'Looking for something similar?' : 'Ask about this listing' }}</h2>
                <x-contact-form :property="$property" />
            </aside>
        </div>

        @if ($property->source_note)
            <p class="mt-14 border-t border-line pt-6 text-sm text-slate">{{ $property->source_note }}</p>
        @endif
    </article>
    </div>

    @if ($similar->isNotEmpty())
        <section class="py-20">
            <div class="wrap">
                <h2 class="h-section mb-10">Similar properties</h2>
                <div class="listings">
                    @foreach ($similar as $item)
                        <x-property-card :property="$item" :delay="$loop->index * 0.12" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($property->images->count() > 1)
        <dialog data-photos aria-label="All photos" class="m-auto h-dvh max-h-none w-screen max-w-none bg-white backdrop:bg-black/70">
            <div class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-line bg-white px-5 py-3 sm:px-8">
                <p class="text-lg font-bold">{{ $property->title }}, {{ $property->images->count() }} photos</p>
                <button type="button" class="btn btn-line" data-close-photos>Close</button>
            </div>
            <div class="mx-auto max-w-6xl columns-1 gap-4 p-5 sm:columns-2 sm:p-8 lg:columns-3">
                @foreach ($property->images as $image)
                    <img src="{{ $image->url }}" alt="{{ $image->alt }}" loading="lazy" class="mb-4 w-full rounded-2xl">
                @endforeach
            </div>
        </dialog>
    @endif
</x-layout>
