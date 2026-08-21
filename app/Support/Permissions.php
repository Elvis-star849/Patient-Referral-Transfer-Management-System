<?php

namespace App\Support;

class Permissions
{
    public const DASHBOARD_VIEW = 'dashboard.view';

    public const PATIENT_VIEW = 'patient.view';
    public const PATIENT_CREATE = 'patient.create';
    public const PATIENT_UPDATE = 'patient.update';

    public const ADMISSION_VIEW = 'admission.view';
    public const ADMISSION_CREATE = 'admission.create';
    public const ADMISSION_DISCHARGE = 'admission.discharge';

    public const REFERRAL_VIEW = 'referral.view';
    public const REFERRAL_CREATE = 'referral.create';
    public const REFERRAL_SUBMIT = 'referral.submit';
    public const REFERRAL_ACCEPT = 'referral.accept';
    public const REFERRAL_REJECT = 'referral.reject';

    public const TRANSFER_VIEW = 'transfer.view';
    public const TRANSFER_CREATE = 'transfer.create';
    public const TRANSFER_ACCEPT = 'transfer.accept';
    public const TRANSFER_DECLINE = 'transfer.decline';
    public const TRANSFER_COMPLETE = 'transfer.complete';

    public const FACILITY_VIEW = 'facility.view';
    public const FACILITY_MANAGE = 'facility.manage';

    public const DEPARTMENT_VIEW = 'department.view';
    public const DEPARTMENT_MANAGE = 'department.manage';

    public const WARD_VIEW = 'ward.view';
    public const WARD_MANAGE = 'ward.manage';

    public const BED_VIEW = 'bed.view';
    public const BED_MANAGE = 'bed.manage';

    public const REPORTS_VIEW = 'reports.view';
    public const USERS_MANAGE = 'users.manage';
    public const ROLES_MANAGE = 'roles.manage';
    public const AUDIT_VIEW = 'audit.view';
    public const SETTINGS_MANAGE = 'settings.manage';

    /**
     * @return array<string, list<string>>
     */
    public static function grouped(): array
    {
        return [
            'Dashboard' => [self::DASHBOARD_VIEW],
            'Patients' => [self::PATIENT_VIEW, self::PATIENT_CREATE, self::PATIENT_UPDATE],
            'Admissions' => [self::ADMISSION_VIEW, self::ADMISSION_CREATE, self::ADMISSION_DISCHARGE],
            'Referrals' => [
                self::REFERRAL_VIEW,
                self::REFERRAL_CREATE,
                self::REFERRAL_SUBMIT,
                self::REFERRAL_ACCEPT,
                self::REFERRAL_REJECT,
            ],
            'Transfers' => [
                self::TRANSFER_VIEW,
                self::TRANSFER_CREATE,
                self::TRANSFER_ACCEPT,
                self::TRANSFER_DECLINE,
                self::TRANSFER_COMPLETE,
            ],
            'Facility' => [
                self::FACILITY_VIEW,
                self::FACILITY_MANAGE,
                self::DEPARTMENT_VIEW,
                self::DEPARTMENT_MANAGE,
                self::WARD_VIEW,
                self::WARD_MANAGE,
                self::BED_VIEW,
                self::BED_MANAGE,
            ],
            'Administration' => [
                self::REPORTS_VIEW,
                self::USERS_MANAGE,
                self::ROLES_MANAGE,
                self::AUDIT_VIEW,
                self::SETTINGS_MANAGE,
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return collect(self::grouped())->flatten()->values()->all();
    }
}
