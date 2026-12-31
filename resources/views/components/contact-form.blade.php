@props(['property' => null])
<div id="contact-form">
    @if (session('sent'))
        <div data-focus tabindex="-1" role="status" class="rounded-2xl bg-linear-to-br from-ice to-white p-7 ring-1 ring-line text-black outline-none">
            <p class="text-xl font-bold">Message sent</p>
            <p class="mt-1">JP will reply by email or phone. If it is urgent, call <a class="link" href="tel:{{ config('agent.phone_link') }}">{{ config('agent.phone') }}</a>.</p>
        </div>
    @else
        <form method="post" action="{{ route('inquiries.store') }}" data-contact class="grid gap-5 sm:grid-cols-2" novalidate>
            @csrf
            <input type="hidden" name="started" value="{{ Crypt::encryptString((string) now()->timestamp) }}">
            @if ($property)
                <input type="hidden" name="property_id" value="{{ $property->id }}">
            @endif
            {{-- Hidden from people; bots fill it in --}}
            <div class="absolute left-[-9999px]" aria-hidden="true">
                <label>Website <input name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            @if ($errors->any())
                <div data-focus tabindex="-1" role="alert" class="rounded-xl border border-red bg-white p-4 font-medium outline-none sm:col-span-2">
                    {{ $errors->first('limit') ?: ($errors->first('property_id') ? 'This property is no longer listed. Use the contact page instead.' : 'Your message was not sent. Check the fields marked below.') }}
                </div>
            @endif

            @foreach ([
                ['name', 'Your name', 'text', 'name', true],
                ['email', 'Email', 'email', 'email', true],
                ['phone', 'Phone (optional)', 'tel', 'tel', false],
                ['preferred_date', 'Day to meet (optional)', 'date', 'off', false],
            ] as [$name, $label, $type, $autocomplete, $required])
                <div class="min-w-0">
                    <label class="field-label" for="c-{{ $name }}">{{ $label }}</label>
                    <input class="field" id="c-{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" value="{{ old($name) }}"
                        @required($required) @if ($type === 'date') min="{{ now()->toDateString() }}" @endif
                        @error($name) aria-invalid="true" aria-describedby="e-{{ $name }}" @enderror>
                    @error($name) <p class="error" id="e-{{ $name }}">{{ $message }}</p> @enderror
                </div>
            @endforeach

            <div class="sm:col-span-2">
                <label class="field-label" for="c-message">Message</label>
                <textarea class="field" id="c-message" name="message" rows="5" required
                    @error('message') aria-invalid="true" aria-describedby="e-message" @enderror>{{ old('message', $property ? 'I would like to know more about '.$property->title.' ('.$property->reference.').' : '') }}</textarea>
                @error('message') <p class="error" id="e-message">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="btn btn-red w-full sm:w-auto">Send message</button>
            </div>
        </form>
    @endif
</div>
