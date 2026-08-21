<?php

namespace App\Enums;

enum PatientStatus: string
{
    case Registered = 'registered';
    case Admitted = 'admitted';
    case Discharged = 'discharged';
    case ReferredOut = 'referred_out';
    case Deceased = 'deceased';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Registered',
            self::Admitted => 'Admitted',
            self::Discharged => 'Discharged',
            self::ReferredOut => 'Referred Out',
            self::Deceased => 'Deceased',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Registered => 'blue',
            self::Admitted => 'green',
            self::Discharged => 'slate',
            self::ReferredOut => 'amber',
            self::Deceased => 'slate',
        };
    }
}
