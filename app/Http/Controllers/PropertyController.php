<?php

namespace App\Http\Controllers;

use App\Enums\ListingStatus;
use App\Enums\PropertyType;
use App\Models\Feature;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('properties.index', [
            'properties' => Property::published()->with('images')->filter($filters)->paginate(8)->withQueryString(),
            'filters' => $filters,
            'features' => Feature::whereHas('properties', fn ($q) => $q->published())->orderBy('name')->get(),
            'businessTypes' => Property::businessTypes(),
            'heading' => $this->heading($filters),
        ]);
    }

    public function show(Property $property): View
    {
        abort_unless($property->published_at?->isPast(), 404);

        return view('properties.show', [
            'property' => $property->load('images', 'features'),
            'similar' => Property::published()->with('images')->whereKeyNot($property->id)
                ->whereIn('type', PropertyType::inGroup($property->type->group()))
                ->orderByRaw('type = ? desc', [$property->type->value])
                ->newest()->take(3)->get(),
        ]);
    }

    /**
     * Read the filters from the URL. A bad value is dropped rather than shown as
     * an error, so an old or hand-edited link still opens the page.
     *
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        $text = fn (string $key) => is_string($v = $request->query($key)) ? mb_substr(trim($v), 0, 80) : '';
        $number = fn (string $key, int $max) => ctype_digit($v = str_replace([',', '$', ' '], '', $text($key)))
            ? min((int) $v, $max) : null;

        return array_filter([
            'status' => ListingStatus::tryFrom($text('status'))?->value,
            'type' => PropertyType::labelFor($text('type')) ? $text('type') : null,
            'use' => $text('use'),
            'city' => $text('city'),
            'q' => $text('q'),
            'min_price' => $number('min_price', 999_999_999),
            'max_price' => $number('max_price', 999_999_999),
            'beds' => $number('beds', 10),
            'baths' => $number('baths', 10),
            'garages' => $number('garages', 10),
            'features' => array_slice(array_filter((array) $request->query('features', []), 'is_string'), 0, 10),
            'sort' => isset(Property::SORTS[$text('sort')]) ? $text('sort') : null,
        ]);
    }

    /** @param array<string, mixed> $f */
    private function heading(array $f): string
    {
        $type = isset($f['use']) ? $f['use'].' businesses' : (isset($f['type']) ? PropertyType::labelFor($f['type']).' properties' : 'Properties');
        $status = isset($f['status']) ? ' '.strtolower(ListingStatus::from($f['status'])->label()) : '';
        $city = isset($f['city']) ? ' in '.$f['city'] : '';

        return ucfirst(strtolower($type)).$status.$city;
    }
}
