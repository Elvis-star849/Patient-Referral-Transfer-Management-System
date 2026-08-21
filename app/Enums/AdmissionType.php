<?php

namespace App\Enums;

enum AdmissionType: string
{
    case Emergency = 'emergency';
    case Scheduled = 'scheduled';
    case Referral = 'referral';
    case Transfer = 'transfer';

    public function label(): string
    {
        return match ($this) {
            self::Emergency => 'Emergency',
            self::Scheduled => 'Scheduled',
            self::Referral => 'Referral',
            self::Transfer => 'Transfer',
        };
    }
}
