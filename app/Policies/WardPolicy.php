<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Ward;
use App\Support\Permissions;

class WardPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permissions::WARD_VIEW);
    }

    public function view(User $user, Ward $ward): bool
    {
        return $user->can(Permissions::WARD_VIEW)
            && $user->belongsToFacility($ward->facility_id);
    }

    public function create(User $user): bool
    {
        return $user->can(Permissions::WARD_MANAGE);
    }

    public function update(User $user, Ward $ward): bool
    {
        return $user->can(Permissions::WARD_MANAGE)
            && $user->belongsToFacility($ward->facility_id);
    }
}
