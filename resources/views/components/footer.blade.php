@php use App\Enums\PropertyType; @endphp
<footer class="on-dark grad-dark text-white">
    @if (config('agent.social'))
        <div class="wrap pt-16">
            <h2 class="text-2xl sm:text-3xl">Follow JP Randhawa</h2>
            <ul class="social-cards mt-7">
                @foreach (config('agent.social') as $name => $url)
                    @php $handle = basename(parse_url($url, PHP_URL_PATH)); @endphp
                    <li>
                        <a class="social-card" href="{{ $url }}" target="_blank" rel="me noopener">
                            <x-social-icon :name="$name" />
                            <span class="mt-4 text-lg leading-tight font-bold">{{ $name }}</span>
                            <span class="mt-1 max-w-full text-sm break-words text-white/75">{!! preg_replace('/([_.])/', '$1<wbr>', e($name === 'LinkedIn' ? config('agent.name') : ($name === 'Facebook' ? $handle : '@'.ltrim($handle, '@')))) !!}</span>
                            <span class="sr-only">(opens in a new tab)</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="wrap grid grid-cols-2 gap-x-6 gap-y-12 py-16 lg:grid-cols-[1.4fr_1fr_1fr_1.5fr]">
        <div class="max-lg:col-span-2">
            <img src="{{ asset('images/brand/logo-white.png') }}" alt="JP Randhawa, Your Home Finder" width="400" height="325" class="h-28 w-auto" loading="lazy">
            <div class="mt-7 inline-block rounded-2xl bg-white p-4">
                <img src="{{ asset('images/brand/homelife-miracle.webp') }}" alt="{{ config('agent.brokerage') }}. Independently owned and operated" width="674" height="502" class="h-auto w-44" loading="lazy">
            </div>
        </div>
        @foreach (PropertyType::GROUPS as $group => $label)
            <div>
                <a href="{{ route('properties.index', ['type' => $group]) }}" class="text-lg font-bold hover:underline">{{ $label }}</a>
                <ul class="mt-3 text-white/75">
                    @foreach (PropertyType::inGroup($group) as $type)
                        <li><a class="inline-block py-1 hover:text-white hover:underline" href="{{ route('properties.index', ['type' => $type->value]) }}">{{ $type->label() }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
        <div class="max-lg:col-span-2">
            <p class="text-lg font-bold">{{ config('agent.name') }}</p>
            <p class="mt-3 text-white/75">{{ config('agent.brokerage') }}<br>{{ config('agent.office_address') }}</p>
            <p class="mt-3"><a class="inline-block py-1 hover:underline" href="tel:{{ config('agent.phone_link') }}">{{ config('agent.phone') }}</a></p>
            <p><a class="inline-block py-1 hover:underline" href="tel:{{ config('agent.office_phone_link') }}">Office {{ config('agent.office_phone') }}</a></p>
            <p><a class="inline-block py-1 break-all hover:underline" href="mailto:{{ config('agent.email') }}">{{ config('agent.email') }}</a></p>
        </div>
    </div>
    <div class="border-t border-white/20">
        <div class="wrap flex flex-wrap justify-between gap-x-10 gap-y-2 py-6 text-sm text-white/75">
            <p>&copy; {{ date('Y') }} {{ config('agent.name') }}</p>
            <p>Not intended to solicit buyers or sellers already under contract with a brokerage.</p>
        </div>
    </div>
</footer>
