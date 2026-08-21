<?php

namespace App\Policies;

use App\Models\Bed;
use App\Models\User;
use App\Support\Permissions;

class BedPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permissions::BED_VIEW);
    }

    public function view(User $user, Bed $bed): bool
    {
        return $user->can(Permissions::BED_VIEW)
            && $user->belongsToFacility($bed->ward?->facility_id);
    }

    public function manage(User $user, ?Bed $bed = null): bool
    {
        if (! $user->can(Permissions::BED_MANAGE)) {
            return false;
        }

        if (! $bed) {
            return true;
        }

        return $user->belongsToFacility($bed->ward?->facility_id);
    }
}
