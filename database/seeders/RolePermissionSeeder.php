<?php

namespace Database\Seeders;

use App\Support\Permissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (Permissions::all() as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'Admin' => Permissions::all(),
            'Doctor' => [
                Permissions::DASHBOARD_VIEW,
                Permissions::PATIENT_VIEW,
                Permissions::PATIENT_CREATE,
                Permissions::PATIENT_UPDATE,
                Permissions::ADMISSION_VIEW,
                Permissions::ADMISSION_CREATE,
                Permissions::REFERRAL_VIEW,
                Permissions::REFERRAL_CREATE,
                Permissions::REFERRAL_SUBMIT,
            ],
            'Referral Officer' => [
                Permissions::DASHBOARD_VIEW,
                Permissions::PATIENT_VIEW,
                Permissions::REFERRAL_VIEW,
                Permissions::REFERRAL_CREATE,
                Permissions::REFERRAL_SUBMIT,
                Permissions::REFERRAL_ACCEPT,
                Permissions::REFERRAL_REJECT,
            ],
        ];

        foreach ($roles as $name => $permissions) {
            $role = Role::findOrCreate($name, 'web');
            $role->syncPermissions($permissions);
        }
    }
}
