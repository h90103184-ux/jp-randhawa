<?php

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\PropertyType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    public const SORTS = [
        'newest' => 'Newest first',
        'price-low' => 'Price, low to high',
        'price-high' => 'Price, high to low',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => PropertyType::class,
            'status' => ListingStatus::class,
            'price' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'bathrooms' => 'float',
            'details' => 'array',
            'is_featured' => 'boolean',
            'is_sample' => 'boolean',
            'published_at' => 'datetime',
            'sold_on' => 'date',
            'list_price' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class)->orderBy('name');
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn () => $this->price === 0 ? 'Contact for price' : '$'.number_format($this->price).($this->status === ListingStatus::Rent ? '/month' : ''));
    }

    /** "$489K" or "$2.9M", for the map label. */
    protected function shortPrice(): Attribute
    {
        return Attribute::get(fn () => $this->price >= 1_000_000 ? '$'.round($this->price / 1_000_000, 1).'M'
            : ($this->price >= 10_000 ? '$'.round($this->price / 1000).'K' : $this->formatted_price));
    }

    protected function location(): Attribute
    {
        return Attribute::get(fn () => $this->location_line ?: implode(', ', array_filter([$this->address, $this->city, trim($this->province.' '.$this->postal_code)])));
    }

    /** "For sale", "For rent" or "Sold". */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => $this->sold_on ? 'Sold' : $this->status->label());
    }

    protected function kind(): Attribute
    {
        return Attribute::get(fn () => $this->category ?: $this->type->label());
    }

    /** Short facts for cards and the detail page; empty ones are left out. */
    protected function facts(): Attribute
    {
        return Attribute::get(fn () => array_filter([
            'bed' => $this->bedrooms ? ($this->details['Property Information']['Bedrooms'] ?? $this->bedrooms).' '.str('bed')->plural($this->bedrooms) : null,
            'bath' => $this->bathrooms ? (float) $this->bathrooms.' '.($this->bathrooms == 1 ? 'bath' : 'baths') : null,
            'garage' => $this->garages ? $this->garages.' '.str('garage')->plural($this->garages) : null,
            'seats' => ! empty($this->details['Property Information']['Seats']) ? $this->details['Property Information']['Seats'].' seats' : null,
            'area' => $this->area_sqft ? number_format($this->area_sqft).' sq ft'
                : (! empty($this->details['Property Information']['Square Feet']) ? $this->details['Property Information']['Square Feet'].' sq ft' : null),
        ]));
    }

    /** Kinds of business on the site, such as Pizzeria, for the search filter. @return list<string> */
    public static function businessTypes(): array
    {
        return self::published()->where('category', 'Sale Of Business')->get(['id', 'details'])
            ->map(fn (self $p) => $p->details['Overview']['Use'] ?? null)->filter()->unique()->sort()->values()->all();
    }

    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** Whole days since the listing was published, or until it sold. */
    protected function daysOnMarket(): Attribute
    {
        return Attribute::get(fn () => (int) $this->published_at->copy()->startOfDay()->diffInDays(($this->sold_on ?? now())->copy()->startOfDay()));
    }

    protected function isNew(): Attribute
    {
        return Attribute::get(fn () => ! $this->is_sample && ! $this->sold_on && $this->days_on_market <= 30);
    }

    /** Newest first: available listings, then sold ones, then the samples. */
    public function scopeNewest(Builder $query): void
    {
        $query->orderBy('is_sample')->orderByRaw('sold_on is not null')->latest('published_at')->latest('id');
    }

    /** @param array<string, mixed> $f validated filters from PropertyController::filters() */
    public function scopeFilter(Builder $query, array $f): void
    {
        $query
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->whereIn('type', PropertyType::matching($v)))
            ->when($f['use'] ?? null, fn ($q, $v) => $q->where('details->Overview->Use', $v))
            ->when($f['city'] ?? null, fn ($q, $v) => $q->where('city', $v))
            ->when($f['min_price'] ?? null, fn ($q, $v) => $q->where('price', '>=', $v))
            ->when($f['max_price'] ?? null, fn ($q, $v) => $q->whereBetween('price', [1, $v]))
            ->when($f['beds'] ?? null, fn ($q, $v) => $q->where('bedrooms', '>=', $v))
            ->when($f['baths'] ?? null, fn ($q, $v) => $q->where('bathrooms', '>=', $v))
            ->when($f['garages'] ?? null, fn ($q, $v) => $q->where('garages', '>=', $v))
            ->when($f['q'] ?? null, function ($q, $v) {
                $like = '%'.addcslashes($v, '%_\\').'%';
                $q->where(fn ($w) => $w->whereLike('title', $like)->orWhereLike('address', $like)
                    ->orWhereLike('city', $like)->orWhereLike('reference', $like)->orWhereLike('category', $like));
            });

        // A home must have every ticked feature, not just one of them.
        foreach ($f['features'] ?? [] as $slug) {
            $query->whereHas('features', fn ($q) => $q->where('slug', $slug));
        }

        match ($f['sort'] ?? 'newest') {
            'price-low' => $query->orderByRaw('price = 0')->orderBy('price'),
            'price-high' => $query->orderByDesc('price'),
            default => $query->newest(),
        };
        $query->orderByDesc('id');
    }
}
