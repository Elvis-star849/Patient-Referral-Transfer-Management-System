<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WardTransfer;
use App\Support\Permissions;

class TransferPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permissions::TRANSFER_VIEW);
    }

    public function view(User $user, WardTransfer $transfer): bool
    {
        if (! $user->can(Permissions::TRANSFER_VIEW)) {
            return false;
        }

        return $user->belongsToFacility($transfer->from_facility_id)
            || $user->belongsToFacility($transfer->toWard?->facility_id);
    }

    public function create(User $user): bool
    {
        return $user->can(Permissions::TRANSFER_CREATE);
    }

    public function accept(User $user, WardTransfer $transfer): bool
    {
        if (! $user->can(Permissions::TRANSFER_ACCEPT)) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->ward_id && $user->ward_id === $transfer->to_ward_id) {
            return true;
        }

        return $user->belongsToFacility($transfer->toWard?->facility_id);
    }

    public function decline(User $user, WardTransfer $transfer): bool
    {
        return $this->accept($user, $transfer);
    }

    public function complete(User $user, WardTransfer $transfer): bool
    {
        return $user->can(Permissions::TRANSFER_COMPLETE)
            && $this->view($user, $transfer);
    }
}
