@php
    use App\Enums\PropertyType;
    $current = fn (string $pattern) => request()->routeIs($pattern) ? 'page' : 'false';
@endphp
<header class="sticky top-0 z-40 border-b border-line bg-white/90 backdrop-blur-lg">
    <div class="wrap flex min-h-20 items-center justify-between gap-6 py-2">
        <a href="{{ route('home') }}" class="shrink-0">
            <img src="{{ asset('images/brand/logo.png') }}" alt="JP Randhawa, Your Home Finder" width="400" height="325" class="h-16 w-auto">
        </a>

        <nav aria-label="Main" class="hidden items-center gap-8 lg:flex">
            <a class="nav-link" href="{{ route('home') }}" aria-current="{{ $current('home') }}">Home</a>
            <div class="relative flex items-center gap-1" data-types-root>
                <a class="nav-link" href="{{ route('properties.index') }}" aria-current="{{ $current('properties.*') }}">Properties</a>
                <button type="button" class="grid size-8 place-items-center" data-types-button aria-expanded="false" aria-controls="type-list" aria-label="Property types">
                    <svg width="12" height="8" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m1 1 5 5 5-5"/></svg>
                </button>
                <div id="type-list" data-types class="absolute top-full left-0 mt-4 hidden w-max rounded-2xl border border-line bg-white p-7 shadow-xl">
                    <div class="flex gap-14">
                        @foreach (PropertyType::GROUPS as $group => $label)
                            <div>
                                <a class="font-bold hover:text-red" href="{{ route('properties.index', ['type' => $group]) }}">{{ $label }}</a>
                                <ul class="mt-2 text-slate">
                                    @foreach (PropertyType::inGroup($group) as $type)
                                        <li><a class="block py-1 hover:text-red" href="{{ route('properties.index', ['type' => $type->value]) }}">{{ $type->label() }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <a class="nav-link" href="{{ route('home') }}#about">About JP</a>
            <a class="nav-link" href="{{ route('contact') }}" aria-current="{{ $current('contact') }}">Contact</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="tel:{{ config('agent.phone_link') }}" class="hidden px-2 py-2 font-bold whitespace-nowrap hover:text-red sm:block">{{ config('agent.phone') }}</a>
            <a href="{{ route('contact') }}" class="btn btn-red hidden xl:inline-flex">Schedule an appointment</a>
            <button type="button" class="btn btn-line lg:hidden" data-menu-button aria-expanded="false" aria-controls="mobile-menu"><span>Menu</span></button>
        </div>
    </div>

    <nav id="mobile-menu" data-menu aria-label="Mobile" class="hidden max-h-[calc(100dvh-5rem)] overflow-y-auto border-t border-line bg-white lg:hidden">
        <div class="wrap py-5 text-xl font-semibold">
            <a class="block border-b border-line py-3.5" href="{{ route('home') }}">Home</a>
            <a class="block pt-3.5 pb-1" href="{{ route('properties.index') }}">Properties</a>
            <div class="grid grid-cols-2 gap-x-4 border-b border-line pb-3.5 text-base font-medium text-slate">
                @foreach (PropertyType::cases() as $type)
                    <a class="py-2" href="{{ route('properties.index', ['type' => $type->value]) }}">{{ $type->label() }}</a>
                @endforeach
            </div>
            <a class="block border-b border-line py-3.5" href="{{ route('home') }}#about">About JP</a>
            <a class="block border-b border-line py-3.5" href="{{ route('contact') }}">Contact</a>
            <a class="btn btn-red mt-5 w-full" href="tel:{{ config('agent.phone_link') }}">Call {{ config('agent.phone') }}</a>
        </div>
    </nav>
</header>
