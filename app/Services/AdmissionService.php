<?php

namespace App\Services;

use App\Enums\AdmissionStatus;
use App\Enums\BedStatus;
use App\Enums\PatientStatus;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdmissionService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected BedService $beds,
        protected AuditService $audit,
    ) {}

    public function admit(array $data, User $user): Admission
    {
        return DB::transaction(function () use ($data, $user) {
            $patient = Patient::query()->findOrFail($data['patient_id']);
            $bed = Bed::query()->with('ward')->findOrFail($data['bed_id']);

            if ($patient->status === PatientStatus::Admitted) {
                throw ValidationException::withMessages([
                    'patient_id' => 'This patient is already admitted.',
                ]);
            }

            $this->beds->occupy($bed);

            $admission = Admission::query()->create([
                'admission_number' => $this->numbers->admissionNumber(),
                'patient_id' => $patient->id,
                'facility_id' => $bed->ward->facility_id,
                'department_id' => $data['department_id'],
                'ward_id' => $bed->ward_id,
                'bed_id' => $bed->id,
                'type' => $data['type'],
                'status' => AdmissionStatus::Active,
                'admitted_at' => $data['admitted_at'] ?? now(),
                'admitting_doctor_id' => $data['admitting_doctor_id'] ?? null,
                'reason' => $data['reason'] ?? null,
                'initial_notes' => $data['initial_notes'] ?? null,
                'created_by' => $user->id,
            ]);

            $patient->update([
                'status' => PatientStatus::Admitted,
                'current_facility_id' => $bed->ward->facility_id,
                'current_department_id' => $data['department_id'],
                'current_ward_id' => $bed->ward_id,
                'current_bed_id' => $bed->id,
                'current_admission_id' => $admission->id,
            ]);

            $this->audit->log(
                'admission.created',
                sprintf('%s admitted %s to %s / %s', $user->displayName(), $patient->patient_number, $bed->ward->name, $bed->code),
                $admission,
                [],
                $user,
            );

            return $admission;
        });
    }

    public function discharge(Admission $admission, User $user, ?string $notes = null): Admission
    {
        return DB::transaction(function () use ($admission, $user, $notes) {
            if ($admission->status !== AdmissionStatus::Active) {
                throw ValidationException::withMessages([
                    'admission' => 'Only active admissions can be discharged.',
                ]);
            }

            $admission->update([
                'status' => AdmissionStatus::Discharged,
                'discharged_at' => now(),
                'discharged_by' => $user->id,
                'discharge_notes' => $notes,
            ]);

            if ($admission->bed) {
                $this->beds->release($admission->bed, BedStatus::Cleaning);
            }

            $admission->patient->update([
                'status' => PatientStatus::Discharged,
                'current_ward_id' => null,
                'current_bed_id' => null,
                'current_admission_id' => null,
            ]);

            $this->audit->log(
                'admission.discharged',
                sprintf('%s discharged %s', $user->displayName(), $admission->patient->patient_number),
                $admission,
                [],
                $user,
            );

            return $admission->fresh();
        });
    }
}
