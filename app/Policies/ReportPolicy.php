<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Permissions;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permissions::REPORTS_VIEW);
    }
}
