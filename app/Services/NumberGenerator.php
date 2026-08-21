<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Patient;
use App\Models\Referral;
use App\Models\Setting;
use App\Models\WardTransfer;
use Illuminate\Support\Facades\DB;

class NumberGenerator
{
    public function patientNumber(): string
    {
        $next = $this->nextSequence('patient_sequence');

        return sprintf('P%06d', $next);
    }

    public function admissionNumber(): string
    {
        $prefix = Setting::getValue('admission_number_format', 'ADM-'.now()->year.'-');
        $next = $this->nextSequence('admission_sequence');

        return $prefix.sprintf('%06d', $next);
    }

    public function referralNumber(): string
    {
        $prefix = Setting::getValue('referral_number_format', 'REF-'.now()->year.'-');
        $next = $this->nextSequence('referral_sequence');

        return $prefix.sprintf('%06d', $next);
    }

    public function transferNumber(): string
    {
        $prefix = Setting::getValue('transfer_number_format', 'TR-');
        $next = $this->nextSequence('transfer_sequence');

        return $prefix.sprintf('%06d', $next);
    }

    public function seedFromExisting(): void
    {
        $this->setIfHigher('patient_sequence', (int) Patient::query()->max(DB::raw("CAST(REPLACE(patient_number, 'P', '') AS INTEGER)")));
        $this->setIfHigher('admission_sequence', Admission::query()->count());
        $this->setIfHigher('referral_sequence', Referral::query()->count());
        $this->setIfHigher('transfer_sequence', WardTransfer::query()->count());
    }

    protected function nextSequence(string $key): int
    {
        $current = (int) Setting::getValue($key, 0);
        $next = $current + 1;
        Setting::setValue('sequences', $key, (string) $next);

        return $next;
    }

    protected function setIfHigher(string $key, int $value): void
    {
        $current = (int) Setting::getValue($key, 0);

        if ($value > $current) {
            Setting::setValue('sequences', $key, (string) $value);
        }
    }
}
