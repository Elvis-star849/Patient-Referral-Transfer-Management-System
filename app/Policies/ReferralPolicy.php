<?php

namespace App\Policies;

use App\Models\Referral;
use App\Models\User;
use App\Support\Permissions;

class ReferralPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permissions::REFERRAL_VIEW);
    }

    public function view(User $user, Referral $referral): bool
    {
        if (! $user->can(Permissions::REFERRAL_VIEW)) {
            return false;
        }

        return $user->belongsToFacility($referral->referring_facility_id)
            || $user->belongsToFacility($referral->receiving_facility_id);
    }

    public function create(User $user): bool
    {
        return $user->can(Permissions::REFERRAL_CREATE);
    }

    public function update(User $user, Referral $referral): bool
    {
        return $this->create($user)
            && $user->belongsToFacility($referral->referring_facility_id);
    }

    public function submit(User $user, Referral $referral): bool
    {
        return $user->can(Permissions::REFERRAL_SUBMIT)
            && $user->belongsToFacility($referral->referring_facility_id);
    }

    public function accept(User $user, Referral $referral): bool
    {
        return $user->can(Permissions::REFERRAL_ACCEPT)
            && $user->belongsToFacility($referral->receiving_facility_id);
    }

    public function reject(User $user, Referral $referral): bool
    {
        return $this->accept($user, $referral);
    }
}
