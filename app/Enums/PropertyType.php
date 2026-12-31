<?php

namespace App\Enums;

enum PropertyType: string
{
    case Office = 'office';
    case Shop = 'shop';
    case Apartment = 'apartment';
    case ApartmentBuilding = 'apartment-building';
    case Condominium = 'condominium';
    case SingleFamily = 'single-family';
    case Villa = 'villa';

    public const GROUPS = ['residential' => 'Residential', 'commercial' => 'Commercial'];

    public function label(): string
    {
        return match ($this) {
            self::ApartmentBuilding => 'Apartment Building',
            self::SingleFamily => 'Single Family',
            default => $this->name,
        };
    }

    public function group(): string
    {
        return in_array($this, [self::Office, self::Shop], true) ? 'commercial' : 'residential';
    }

    /** @return list<self> */
    public static function inGroup(string $group): array
    {
        return array_values(array_filter(self::cases(), fn (self $type) => $type->group() === $group));
    }

    /**
     * Turn a filter value ("residential", "villa"…) into the types it covers.
     *
     * @return list<self>
     */
    public static function matching(string $value): array
    {
        if (isset(self::GROUPS[$value])) {
            return self::inGroup($value);
        }

        $type = self::tryFrom($value);

        return $type ? [$type] : [];
    }

    public static function labelFor(string $value): ?string
    {
        return self::GROUPS[$value] ?? self::tryFrom($value)?->label();
    }
}
