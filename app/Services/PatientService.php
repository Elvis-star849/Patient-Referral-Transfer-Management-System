<?php

namespace App\Services;

use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\User;

class PatientService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected AuditService $audit,
    ) {}

    public function create(array $data, User $user): Patient
    {
        $patient = Patient::query()->create([
            ...$data,
            'patient_number' => $this->numbers->patientNumber(),
            'status' => PatientStatus::Registered,
            'registered_facility_id' => $user->facility_id,
            'current_facility_id' => $user->facility_id,
            'created_by' => $user->id,
        ]);

        $this->audit->log(
            'patient.created',
            sprintf('%s registered patient %s', $user->displayName(), $patient->patient_number),
            $patient,
            [],
            $user,
        );

        return $patient;
    }

    public function update(Patient $patient, array $data, User $user): Patient
    {
        $patient->update($data);

        $this->audit->log(
            'patient.updated',
            sprintf('%s updated patient %s', $user->displayName(), $patient->patient_number),
            $patient,
            [],
            $user,
        );

        return $patient->fresh();
    }
}
