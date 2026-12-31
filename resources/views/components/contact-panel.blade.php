@props(['level' => 'h2'])
{{-- Red panel with the logo and contact details, beside the form. Used on Home and Contact. --}}
<section id="contact" class="lg:grid lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
    <div class="on-dark grad-red flex items-center px-5 py-16 text-white sm:px-8 lg:justify-end lg:py-24">
        <div class="w-full lg:max-w-md lg:pr-10">
            <div class="logo-split w-56 sm:w-72" role="img" aria-label="JP Randhawa, Your Home Finder">
                @foreach (range(1, 3) as $part)
                    <img src="{{ asset('images/brand/logo-white.png') }}" alt="" width="400" height="325">
                @endforeach
            </div>
            <dl class="mt-10 space-y-5">
                <div><dt class="text-white">Cell</dt><dd class="text-3xl font-extrabold"><a class="hover:underline" href="tel:{{ config('agent.phone_link') }}">{{ config('agent.phone') }}</a></dd></div>
                <div><dt class="text-white">Email</dt><dd class="text-lg font-bold break-all"><a class="hover:underline" href="mailto:{{ config('agent.email') }}">{{ config('agent.email') }}</a></dd></div>
                <div><dt class="text-white">Brokerage</dt><dd class="text-lg font-bold">{{ config('agent.brokerage') }}</dd><dd>{{ config('agent.office_address') }}</dd><dd><a class="hover:underline" href="tel:{{ config('agent.office_phone_link') }}">Office {{ config('agent.office_phone') }}</a></dd></div>
            </dl>
        </div>
    </div>
    <div class="bg-white px-5 py-16 sm:px-8 lg:py-24 lg:pl-16">
        <div class="max-w-2xl">
            <{{ $level }} class="h-section">Talk to JP about your next move</{{ $level }}>
            <p class="mt-4 mb-9 max-w-prose text-slate">Tell him what you are looking for, or what you want to sell. Add a day if you would like to meet.</p>
            <x-contact-form />
        </div>
    </div>
</section>
