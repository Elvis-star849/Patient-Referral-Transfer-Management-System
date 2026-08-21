<?php

namespace App\Enums;

enum ReferralStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Accepted = 'accepted';
    case Scheduled = 'scheduled';
    case Arrived = 'arrived';
    case InTreatment = 'in_treatment';
    case Completed = 'completed';
    case Closed = 'closed';
    case MoreInformationRequired = 'more_information_required';
    case Redirected = 'redirected';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::UnderReview => 'Under Review',
            self::Accepted => 'Accepted',
            self::Scheduled => 'Scheduled',
            self::Arrived => 'Patient Arrived',
            self::InTreatment => 'In Treatment',
            self::Completed => 'Completed',
            self::Closed => 'Closed',
            self::MoreInformationRequired => 'More Information Required',
            self::Redirected => 'Redirected',
            self::Rejected => 'Rejected',
            self::Cancelled => 'Cancelled',
            self::NoShow => 'No Show',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'slate',
            self::Submitted, self::UnderReview, self::MoreInformationRequired => 'amber',
            self::Accepted, self::Scheduled => 'blue',
            self::Arrived, self::InTreatment => 'teal',
            self::Completed, self::Closed => 'green',
            self::Rejected, self::Cancelled, self::NoShow => 'slate',
            self::Redirected => 'orange',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [
            self::Closed,
            self::Rejected,
            self::Cancelled,
            self::NoShow,
        ], true);
    }

    /**
     * @return list<self>
     */
    public static function workflow(): array
    {
        return [
            self::Draft,
            self::Submitted,
            self::UnderReview,
            self::Accepted,
            self::Scheduled,
            self::Arrived,
            self::InTreatment,
            self::Completed,
            self::Closed,
        ];
    }
}
