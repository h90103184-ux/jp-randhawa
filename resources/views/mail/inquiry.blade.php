{{-- Plain-text email, so values are printed as typed. --}}
Name: {!! $inquiry->name !!}
Email: {!! $inquiry->email !!}
Phone: {!! $inquiry->phone ?: 'Not given' !!}
Preferred date: {!! $inquiry->preferred_date?->format('l, F j, Y') ?? 'Not given' !!}
@if ($inquiry->property)
Property: {!! $inquiry->property->title !!} ({!! $inquiry->property->reference !!})
{!! route('properties.show', $inquiry->property) !!}
@endif

{!! $inquiry->message !!}

Reply to this email to answer {!! $inquiry->name !!} directly.
