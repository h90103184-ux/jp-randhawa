@props(['label' => 'slide'])
<div class="flex items-center gap-2">
    <button type="button" data-prev class="grid size-12 place-items-center rounded-full border transition-colors border-current hover:bg-red hover:text-white" aria-label="Previous {{ $label }}"><svg width="18" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 1 1 8l7 7M1 8h17"/></svg></button>
    <button type="button" data-next class="grid size-12 place-items-center rounded-full border transition-colors border-current hover:bg-red hover:text-white" aria-label="Next {{ $label }}"><svg width="18" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m10 1 7 7-7 7M17 8H0"/></svg></button>
    <span data-count class="ml-3 font-semibold tabular-nums"></span>
</div>
