@props(['property', 'delay' => 0])
@php [$photo, $second] = [$property->images->get(0), $property->images->get(1)]; @endphp
<article class="card group relative overflow-hidden rounded-3xl bg-white ring-1 ring-line">
    <div class="card-photo relative">
        <div data-cut style="--d: {{ $delay }}s" class="relative aspect-3/2 overflow-hidden bg-ice">
            @if ($photo)
                <img src="{{ $photo->url }}" alt="{{ $photo->alt }}" width="1500" height="1000" loading="lazy" @style(['object-position: '.$property->cover_position => $property->cover_position]) class="size-full object-cover">
            @endif
            @if ($second)
                <img src="{{ $second->url }}" alt="" width="1500" height="1000" loading="lazy" class="photo-second absolute inset-0 size-full object-cover opacity-0">
            @endif
        </div>
        <span class="absolute top-3 left-3 flex gap-1.5 text-sm font-bold"><span @class(['rounded-full px-3 py-1', 'bg-black text-white' => $property->sold_on, 'bg-white' => ! $property->sold_on])>{{ $property->status_label }}</span>@if ($property->is_new)<span class="rounded-full bg-red px-3 py-1 text-white">New</span>@endif</span>
        @if ($property->images->count() > 1)
            <span class="text-sm font-medium text-white" style="position: absolute; right: .75rem; bottom: .75rem; padding: .2rem .7rem; border-radius: 99px; background: rgb(0 0 0 / .72)">{{ $property->images->count() }} photos</span>
        @endif
        @if ($property->is_sample)
            <span class="absolute top-3 right-3 rounded-full bg-black/75 px-3 py-1 text-sm font-medium text-white">Sample listing</span>
        @endif
    </div>
    <div class="card-body p-5 sm:p-6">
        <p class="text-2xl font-extrabold tracking-tight text-red tabular-nums">{{ $property->formatted_price }}</p>
        <h3 class="mt-1 text-lg leading-snug font-bold">
            <a href="{{ route('properties.show', $property) }}" class="group-hover:underline after:absolute after:inset-0">{{ $property->title }}</a>
        </h3>
        <p class="text-slate">{{ $property->kind }} in {{ $property->city }}</p>
        <p class="card-text mt-3 max-w-prose">{{ Str::limit($property->description, 170) }}</p>
        <ul class="mt-4 flex flex-wrap gap-2 text-[0.95rem] font-medium">
            @foreach ($property->facts as $fact)
                <li class="rounded-full bg-ice px-3 py-1">{{ $fact }}</li>
            @endforeach
        </ul>
    </div>
</article>
