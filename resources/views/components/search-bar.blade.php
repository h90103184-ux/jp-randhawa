{{-- Short search in the hero. The full set of filters is on the properties page. --}}
<form action="{{ route('properties.index') }}" data-search role="search" aria-label="Find a property"
    class="grid grid-cols-2 gap-x-3 gap-y-4 py-6 sm:gap-4 lg:grid-cols-[1fr_1.3fr_1.3fr_1fr_1.1fr_auto] lg:items-end">
    <div>
        <label class="field-label" for="s-status">Buy or rent</label>
        <select class="field" id="s-status" name="status">
            <option value="">Either</option>
            <option value="sale">Buy</option>
            <option value="rent">Rent</option>
        </select>
    </div>
    <div>
        <label class="field-label" for="s-type">Property type</label>
        <select class="field" id="s-type" name="type"><x-type-options /></select>
    </div>
    <div>
        <label class="field-label" for="s-city">City</label>
        <select class="field" id="s-city" name="city">
            <option value="">Any city</option>
            @foreach ($cities as $city)
                <option>{{ $city }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="field-label" for="s-beds">Bedrooms</label>
        <select class="field" id="s-beds" name="beds">
            <option value="">Any</option>
            @foreach (range(1, 5) as $n)
                <option value="{{ $n }}">{{ $n }} or more</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="field-label" for="s-max">Highest price</label>
        <input class="field" id="s-max" name="max_price" inputmode="numeric" placeholder="No limit" autocomplete="off">
    </div>
    <button class="btn btn-red self-end">Search</button>
</form>
