@php
    $f = $filters;
    $active = collect($f)->except('sort')->isNotEmpty();
    // Search title and address of this page; the heading on the page itself stays short.
    $page = $properties->isEmpty() ? 1 : $properties->currentPage();
    $seoTitle = ($active ? $heading : 'Homes and Commercial Properties for Sale and Rent in Ontario').($page > 1 ? ', page '.$page : '');
    $canonical = route('properties.index').($page > 1 ? '?page='.$page : '');
@endphp
<x-layout :title="$seoTitle" :canonical="$canonical" :noindex="$active" description="Search homes, condos, villas, shops and offices for sale and rent with JP Randhawa.">
    <x-page-header :title="$heading" />
    <div class="grad-light">
    <div class="wrap py-10 lg:py-16">

        <form action="{{ route('properties.index') }}" data-search class="lg:grid lg:grid-cols-[19rem_minmax(0,1fr)] lg:gap-10">
            <div>
                <details class="rounded-2xl bg-white p-5 ring-1 ring-line lg:hidden" data-filter-toggle>
                    <summary class="font-bold">Filters</summary>
                </details>
                <div class="filters rounded-3xl bg-white p-5 ring-1 ring-line max-lg:mt-3 max-lg:hidden lg:p-6">
                    <div class="grid gap-5 sm:max-lg:grid-cols-2">
                        <div class="sm:max-lg:col-span-2">
                            <label class="field-label" for="q">Keyword or property ID</label>
                            <input class="field" id="q" name="q" type="search" value="{{ $f['q'] ?? '' }}">
                        </div>
                        <fieldset class="sm:max-lg:col-span-2">
                            <legend class="field-label">Buy or rent</legend>
                            <div class="grid grid-cols-3 overflow-hidden rounded-xl border border-slate/50">
                                @foreach (['' => 'Either', 'sale' => 'Buy', 'rent' => 'Rent'] as $value => $label)
                                    <label class="grid min-h-11 cursor-pointer place-items-center font-medium has-checked:bg-black has-checked:text-white has-focus-visible:outline-3 has-focus-visible:outline-red">
                                        <input class="sr-only" type="radio" name="status" value="{{ $value }}" @checked(($f['status'] ?? '') === $value)>{{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <div>
                            <label class="field-label" for="type">Property type</label>
                            <select class="field" id="type" name="type"><x-type-options :selected="$f['type'] ?? null" /></select>
                        </div>
                        @if ($businessTypes)
                            <div>
                                <label class="field-label" for="use">Business type</label>
                                <select class="field" id="use" name="use">
                                    <option value="">Any business</option>
                                    @foreach ($businessTypes as $use)
                                        <option @selected(($f['use'] ?? '') === $use)>{{ $use }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div>
                            <label class="field-label" for="city">City</label>
                            <select class="field" id="city" name="city">
                                <option value="">Any city</option>
                                @foreach ($cities as $city)
                                    <option @selected(($f['city'] ?? '') === $city)>{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:max-lg:col-span-2">
                            @foreach (['min_price' => 'Lowest price', 'max_price' => 'Highest price'] as $name => $label)
                                <div>
                                    <label class="field-label" for="{{ $name }}">{{ $label }}</label>
                                    <input class="field" id="{{ $name }}" name="{{ $name }}" inputmode="numeric" placeholder="Any" value="{{ isset($f[$name]) ? number_format($f[$name]) : '' }}">
                                </div>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-3 gap-3 sm:max-lg:col-span-2">
                            @foreach (['beds' => 'Beds', 'baths' => 'Baths', 'garages' => 'Garages'] as $name => $label)
                                <div>
                                    <label class="field-label" for="{{ $name }}">{{ $label }}</label>
                                    <select class="field bg-position-[right_0.6rem_center]! pr-6! pl-3!" id="{{ $name }}" name="{{ $name }}">
                                        <option value="">Any</option>
                                        @foreach (range(1, 6) as $n)
                                            <option value="{{ $n }}" @selected(($f[$name] ?? null) === $n)>{{ $n }}+</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        </div>
                        @if ($features->isNotEmpty())
                            <details class="sm:max-lg:col-span-2" @if (! empty($f['features'])) open @endif>
                                <summary class="py-1 font-semibold">Features</summary>
                                <div class="mt-2 grid gap-x-4 sm:max-lg:grid-cols-2">
                                    @foreach ($features as $feature)
                                        <label class="flex cursor-pointer items-center gap-3 py-1.5">
                                            <input class="size-5 accent-red" type="checkbox" name="features[]" value="{{ $feature->slug }}" @checked(in_array($feature->slug, $f['features'] ?? [], true))>{{ $feature->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    </div>
                    <button class="btn btn-red mt-6 w-full">Show properties</button>
                    @if ($active)
                        <a href="{{ route('properties.index') }}" class="btn mt-2 w-full underline underline-offset-4">Clear filters</a>
                    @endif
                </div>
            </div>

            <div class="max-lg:mt-8">
                <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
                    <p class="font-semibold" role="status">{{ $properties->total() }} {{ Str::plural('property', $properties->total()) }} found</p>
                    <div class="flex items-center gap-3">
                        <label class="sr-only" for="sort">Sort by</label>
                        <select class="field w-auto" id="sort" name="sort" data-sort>
                            @foreach (App\Models\Property::SORTS as $value => $label)
                                <option value="{{ $value === 'newest' ? '' : $value }}" @selected(($f['sort'] ?? 'newest') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="hidden overflow-hidden rounded-xl border border-slate/50 bg-white sm:flex" role="group" aria-label="View">
                            @foreach (['grid' => 'Grid', 'list' => 'List'] as $view => $label)
                                <button type="button" data-view="{{ $view }}" aria-pressed="{{ $view === 'grid' ? 'true' : 'false' }}" class="min-h-12 px-4 font-medium aria-pressed:bg-black aria-pressed:text-white">{{ $label }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>

                @if ($properties->isEmpty())
                    <div class="rounded-3xl bg-white p-8 ring-1 ring-line sm:p-12">
                        <h2 class="text-3xl">Nothing matches those filters</h2>
                        <p class="mt-3 max-w-prose text-slate">Try a wider price range or another city. JP can also look for places that are not on this site.</p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a class="btn btn-red" href="{{ route('properties.index') }}">Clear filters</a>
                            <a class="btn btn-line" href="{{ route('contact') }}">Tell JP what you need</a>
                        </div>
                    </div>
                @else
                    <div class="listings" data-listings>
                        @foreach ($properties as $property)
                            <x-property-card :property="$property" :delay="($loop->index % 3) * 0.1" />
                        @endforeach
                    </div>
                    <div class="mt-14">{{ $properties->links() }}</div>
                @endif
            </div>
        </form>
    </div>
    </div>
</x-layout>
