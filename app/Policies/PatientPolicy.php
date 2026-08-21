<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;
use App\Support\Permissions;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permissions::PATIENT_VIEW);
    }

    public function view(User $user, Patient $patient): bool
    {
        if (! $user->can(Permissions::PATIENT_VIEW)) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->facility_id
            && (
                $patient->current_facility_id === $user->facility_id
                || $patient->registered_facility_id === $user->facility_id
                || $patient->referrals()->where(function ($query) use ($user) {
                    $query->where('referring_facility_id', $user->facility_id)
                        ->orWhere('receiving_facility_id', $user->facility_id);
                })->exists()
            );
    }

    public function create(User $user): bool
    {
        return $user->can(Permissions::PATIENT_CREATE);
    }

    public function update(User $user, Patient $patient): bool
    {
        return $user->can(Permissions::PATIENT_UPDATE) && $this->view($user, $patient);
    }
}
