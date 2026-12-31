@props(['selected' => null])
<option value="">Any type</option>
@foreach (App\Enums\PropertyType::GROUPS as $group => $label)
    <optgroup label="{{ $label }}">
        <option value="{{ $group }}" @selected($selected === $group)>All {{ strtolower($label) }}</option>
        @foreach (App\Enums\PropertyType::inGroup($group) as $type)
            <option value="{{ $type->value }}" @selected($selected === $type->value)>{{ $type->label() }}</option>
        @endforeach
    </optgroup>
@endforeach
