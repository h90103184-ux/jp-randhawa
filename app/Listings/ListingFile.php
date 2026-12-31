<?php

namespace App\Listings;

use App\Enums\ListingStatus;
use App\Enums\PropertyType;
use DateTimeImmutable;

/** Reads one listings/<folder>/listing.txt and turns it into database values. */
class ListingFile
{
    private const FIELDS = [
        'title', 'listing number', 'type', 'label', 'for', 'price', 'address', 'city', 'postal code', 'location line',
        'bedrooms', 'bathrooms', 'garages', 'area', 'year built', 'listed on', 'show on site', 'featured',
        'map', 'small print', 'cover photo position', 'sold on', 'list price', 'notice',
    ];

    /** @var list<string> */
    public array $errors = [];

    /** @var array<string, mixed> */
    public array $values = [];

    /** @var list<string> */
    public array $features = [];

    /** @var array<string, string> */
    private array $fields = [];

    public function __construct(string $text)
    {
        // Notepad may add a hidden mark at the start, or save in the older Windows encoding.
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        if (! mb_check_encoding($text, 'UTF-8')) {
            $text = mb_convert_encoding($text, 'UTF-8', 'Windows-1252');
        }

        $this->build($this->read($text));
    }

    /** @return array<string, list<string>|array<string, string>> the [Sections] below the fields */
    private function read(string $text): array
    {
        $sections = [];
        $section = null;

        foreach (preg_split('/\R/', $text) as $i => $line) {
            $line = trim($line);
            $isRemarks = $section !== null && strcasecmp($section, 'Client Remarks') === 0;

            if (preg_match('/^\[(.+)\]$/', $line, $m)) {
                $section = trim($m[1]);
                $sections[$section] ??= [];
            } elseif ($isRemarks) {
                if (! preg_match('/^#(\s|$)/', $line)) {
                    $sections[$section][] = $line;
                }
            } elseif ($line === '' || str_starts_with($line, '#')) {
                continue;
            } elseif ($section !== null && preg_match('/^[-*]\s*(.+)$/', $line, $m)) {
                $sections[$section][] = $m[1];
            } elseif (! preg_match('/^([^:]+):\s*(.*)$/u', $line, $m)) {
                $this->errors[] = 'Line '.($i + 1).' should look like "Name: value". It says: '.mb_substr($line, 0, 60);
            } elseif ($section !== null) {
                if ($m[2] !== '') { // Blank rows are left off the page.
                    $sections[$section][trim($m[1])] = $m[2];
                }
            } elseif (! in_array($key = strtolower(trim($m[1])), self::FIELDS, true)) {
                $this->errors[] = 'Line '.($i + 1).': "'.trim($m[1]).'" is not a field I know. Check the spelling against listings/_template/listing.txt.';
            } else {
                $this->fields[$key] = $m[2];
            }
        }

        return $sections;
    }

    /** @param array<string, list<string>|array<string, string>> $sections */
    private function build(array $sections): void
    {
        $remarks = '';
        $details = [];
        foreach ($sections as $name => $rows) {
            if (strcasecmp($name, 'Client Remarks') === 0) {
                $remarks = trim(implode("\n", $rows));
            } elseif (strcasecmp($name, 'Features') === 0) {
                $this->features = array_values($rows);
            } elseif ($rows !== []) {
                $details[$name] = $rows;
            }
        }
        if ($remarks === '') {
            $this->errors[] = 'Write the description under [Client Remarks].';
        }

        $type = $this->choice('type', PropertyType::class);
        $status = $this->choice('for', ListingStatus::class);
        [$latitude, $longitude] = $this->map();

        $this->values = [
            'reference' => $this->required('listing number'),
            'title' => $this->required('title'),
            'type' => $type,
            'category' => $this->text('label'),
            'status' => $status,
            'price' => strtolower($this->text('price') ?? '') === 'contact' ? 0 : $this->number('price', required: true),
            'description' => $remarks,
            'details' => $details ?: null,
            'address' => $this->text('address'),
            'city' => $this->required('city'),
            'province' => 'ON',
            'postal_code' => $this->text('postal code'),
            'location_line' => $this->text('location line'),
            'latitude' => $latitude,
            'longitude' => $longitude,
            'bedrooms' => $this->number('bedrooms'),
            'bathrooms' => $this->number('bathrooms', decimals: true),
            'garages' => $this->number('garages'),
            'area_sqft' => $this->number('area'),
            'year_built' => $this->number('year built'),
            'cover_position' => $this->text('cover photo position'),
            'source_note' => $this->text('small print'),
            'is_featured' => $this->yes('featured', default: false),
            'is_sample' => false,
            'notice' => $this->text('notice'),
            'published_at' => $this->listedOn(),
            'sold_on' => $this->date('sold on'),
            'list_price' => $this->number('list price'),
        ];
    }

    private function text(string $field): ?string
    {
        $value = $this->fields[$field] ?? '';

        return $value === '' ? null : $value;
    }

    private function required(string $field): ?string
    {
        return $this->text($field) ?? $this->fail('"'.ucfirst($field).'" is empty.');
    }

    private function number(string $field, bool $required = false, bool $decimals = false): int|float|null
    {
        $value = $required ? $this->required($field) : $this->text($field);
        if ($value === null) {
            return null;
        }
        $digits = preg_replace('/[$,\s]|sq\.?\s*ft\.?/i', '', $value);
        if (! preg_match($decimals ? '/^\d{1,9}(\.\d)?$/' : '/^\d{1,12}$/', $digits)) {
            return $this->fail('"'.ucfirst($field).'" should be a number, for example 289000. It says: '.$value);
        }

        return $decimals ? (float) $digits : (int) $digits;
    }

    /** @param class-string<\BackedEnum> $enum */
    private function choice(string $field, string $enum): ?string
    {
        $value = $this->required($field);
        if ($value === null) {
            return null;
        }

        return $enum::tryFrom(str_replace(' ', '-', strtolower($value)))?->value
            ?? $this->fail('"'.ucfirst($field).'" must be one of: '.implode(', ', array_column($enum::cases(), 'value')).'. It says: '.$value);
    }

    private function yes(string $field, bool $default): bool
    {
        $value = strtolower($this->text($field) ?? '');
        if (! in_array($value, ['', 'yes', 'no'], true)) {
            $this->fail('"'.ucfirst($field).'" must be yes or no.');
        }

        return $value === '' ? $default : $value === 'yes';
    }

    /** @return array{?float, ?float} */
    private function map(): array
    {
        $value = $this->text('map');
        if ($value === null || strtolower($value) === 'no') {
            return [null, null];
        }
        if (! preg_match('/^(-?\d{1,2}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)$/', $value, $m)) {
            $this->fail('"Map" must be no, or two numbers copied from Google Maps such as 43.6544, -79.3807.');

            return [null, null];
        }

        return [(float) $m[1], (float) $m[2]];
    }

    private function listedOn(): ?string
    {
        if (! $this->yes('show on site', default: true)) {
            return null; // Unpublished: saved, but hidden from visitors.
        }
        $this->required('listed on');
        $date = $this->date('listed on');

        return $date ? $date.' 00:00:00' : null;
    }

    private function date(string $field): ?string
    {
        $value = $this->text($field);
        if ($value === null) {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value
            ? $value
            : $this->fail('"'.ucfirst($field).'" must be year-month-day, for example 2026-12-03. It says: '.$value);
    }

    private function fail(string $message): null
    {
        $this->errors[] = $message;

        return null;
    }
}
