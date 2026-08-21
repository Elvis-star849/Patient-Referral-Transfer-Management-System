<?php

namespace App\Support;

use App\Models\User;

class Navigation
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function for(?User $user): array
    {
        if (! $user) {
            return [];
        }

        $items = [
            [
                'label' => 'Dashboard',
                'route' => 'dashboard',
                'icon' => 'dashboard',
                'permission' => Permissions::DASHBOARD_VIEW,
            ],
            [
                'label' => 'Patients',
                'route' => 'patients.index',
                'active' => 'patients.*',
                'icon' => 'patients',
                'permission' => Permissions::PATIENT_VIEW,
            ],
            [
                'label' => 'Admissions',
                'route' => 'admissions.index',
                'active' => 'admissions.*',
                'icon' => 'admissions',
                'permission' => Permissions::ADMISSION_VIEW,
            ],
            [
                'label' => 'Referrals',
                'route' => 'referrals.index',
                'active' => 'referrals.*',
                'icon' => 'outgoing',
                'permission' => Permissions::REFERRAL_VIEW,
            ],
            [
                'label' => 'Users',
                'route' => 'admin.users.index',
                'active' => 'admin.users.*',
                'icon' => 'users',
                'permission' => Permissions::USERS_MANAGE,
            ],
        ];

        return self::filter($items, $user);
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    protected static function filter(array $items, User $user): array
    {
        return array_values(array_filter($items, function (array $item) use ($user) {
            return ! isset($item['permission']) || $user->can($item['permission']);
        }));
    }
}
