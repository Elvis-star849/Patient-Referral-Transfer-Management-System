<?php

namespace App\Enums;

enum TransferStatus: string
{
    case Requested = 'requested';
    case UnderReview = 'under_review';
    case WaitingForBed = 'waiting_for_bed';
    case Accepted = 'accepted';
    case ReadyForTransfer = 'ready_for_transfer';
    case InTransit = 'in_transit';
    case Arrived = 'arrived';
    case Completed = 'completed';
    case Declined = 'declined';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Requested',
            self::UnderReview => 'Under Review',
            self::WaitingForBed => 'Waiting for Bed',
            self::Accepted => 'Accepted',
            self::ReadyForTransfer => 'Ready for Transfer',
            self::InTransit => 'In Transit',
            self::Arrived => 'Arrived',
            self::Completed => 'Completed',
            self::Declined => 'Declined',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Requested, self::UnderReview, self::WaitingForBed => 'amber',
            self::Accepted, self::ReadyForTransfer => 'blue',
            self::InTransit => 'orange',
            self::Arrived, self::Completed => 'green',
            self::Declined, self::Cancelled => 'slate',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Completed, self::Declined, self::Cancelled], true);
    }

    /**
     * @return list<self>
     */
    public static function workflow(): array
    {
        return [
            self::Requested,
            self::UnderReview,
            self::WaitingForBed,
            self::Accepted,
            self::ReadyForTransfer,
            self::InTransit,
            self::Arrived,
            self::Completed,
        ];
    }
}
