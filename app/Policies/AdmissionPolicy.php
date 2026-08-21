<?php

namespace App\Policies;

use App\Models\Admission;
use App\Models\User;
use App\Support\Permissions;

class AdmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permissions::ADMISSION_VIEW);
    }

    public function view(User $user, Admission $admission): bool
    {
        return $user->can(Permissions::ADMISSION_VIEW)
            && $user->belongsToFacility($admission->facility_id);
    }

    public function create(User $user): bool
    {
        return $user->can(Permissions::ADMISSION_CREATE);
    }

    public function discharge(User $user, Admission $admission): bool
    {
        return $user->can(Permissions::ADMISSION_DISCHARGE)
            && $user->belongsToFacility($admission->facility_id);
    }
}
