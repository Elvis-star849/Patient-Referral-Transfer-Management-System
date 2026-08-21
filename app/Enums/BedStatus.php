<?php

namespace App\Enums;

enum BedStatus: string
{
    case Available = 'available';
    case Occupied = 'occupied';
    case Reserved = 'reserved';
    case Cleaning = 'cleaning';
    case Maintenance = 'maintenance';
    case Unavailable = 'unavailable';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Occupied => 'Occupied',
            self::Reserved => 'Reserved',
            self::Cleaning => 'Cleaning',
            self::Maintenance => 'Maintenance',
            self::Unavailable => 'Unavailable',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Available => 'green',
            self::Occupied => 'blue',
            self::Reserved => 'amber',
            self::Cleaning => 'orange',
            self::Maintenance, self::Unavailable => 'slate',
        };
    }

    public function isAssignable(): bool
    {
        return $this === self::Available;
    }
}
