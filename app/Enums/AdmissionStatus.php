<?php

namespace App\Enums;

enum AdmissionStatus: string
{
    case Active = 'active';
    case Discharged = 'discharged';
    case TransferredOut = 'transferred_out';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Discharged => 'Discharged',
            self::TransferredOut => 'Transferred Out',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'green',
            self::Discharged => 'slate',
            self::TransferredOut => 'blue',
            self::Cancelled => 'slate',
        };
    }
}
