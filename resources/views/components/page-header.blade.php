@props(['title'])
<div class="on-dark grad-red text-white">
    <div class="wrap py-12 lg:py-16">
        <h1 class="rise h-page max-w-[24ch]">{{ $title }}</h1>
        {{ $slot }}
    </div>
</div>
