<?php

namespace Database\Seeders;

use App\Enums\AdmissionStatus;
use App\Enums\AdmissionType;
use App\Enums\BedStatus;
use App\Enums\PatientStatus;
use App\Enums\Priority;
use App\Enums\ReferralStatus;
use App\Enums\Sex;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Department;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\Referral;
use App\Models\ReferralStatusHistory;
use App\Models\Setting;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $hospitalA = Facility::query()->create([
            'name' => 'Hospital A',
            'code' => 'HOSP-A',
            'type' => 'hospital',
            'phone' => '+263 242 000 001',
            'email' => 'info@hospital-a.test',
            'address' => '1 Health Avenue',
            'province' => 'Harare',
            'district' => 'Harare',
        ]);

        $hospitalB = Facility::query()->create([
            'name' => 'Hospital B',
            'code' => 'HOSP-B',
            'type' => 'hospital',
            'phone' => '+263 292 000 002',
            'email' => 'info@hospital-b.test',
            'address' => '22 Care Road',
            'province' => 'Bulawayo',
            'district' => 'Bulawayo',
        ]);

        $departmentsA = $this->departmentsFor($hospitalA, [
            ['Internal Medicine', 'MED'],
            ['Surgery', 'SUR'],
            ['Intensive Care', 'ICU'],
            ['Maternity', 'MAT'],
            ['Cardiology', 'CAR'],
            ['Orthopaedics', 'ORT'],
            ['Oncology', 'ONC'],
            ['Emergency', 'EMR'],
        ]);

        $departmentsB = $this->departmentsFor($hospitalB, [
            ['Cardiology', 'CAR'],
            ['Oncology', 'ONC'],
            ['Emergency', 'EMR'],
        ]);

        $medical = $this->wardWithBeds($hospitalA, $departmentsA['Internal Medicine'], 'Medical Ward', 'MED', 40, 'M');
        $surgical = $this->wardWithBeds($hospitalA, $departmentsA['Surgery'], 'Surgical Ward', 'SUR', 35, 'S');
        $icu = $this->wardWithBeds($hospitalA, $departmentsA['Intensive Care'], 'ICU', 'ICU', 10, 'ICU');
        $maternity = $this->wardWithBeds($hospitalA, $departmentsA['Maternity'], 'Maternity Ward', 'MAT', 45, 'MAT');

        $password = Hash::make('password');

        $tashinga = User::query()->create([
            'facility_id' => $hospitalA->id,
            'name' => 'Tashinga Chindeka',
            'title' => 'Mr',
            'email' => 'tashinga@prtms.test',
            'password' => $password,
            'is_active' => true,
        ]);
        $tashinga->assignRole('Admin');

        $doctor = User::query()->create([
            'facility_id' => $hospitalA->id,
            'department_id' => $departmentsA['Internal Medicine']->id,
            'name' => 'Tendai Chirwa',
            'title' => 'Dr',
            'email' => 'doctor@hospital-a.test',
            'password' => $password,
            'is_active' => true,
        ]);
        $doctor->assignRole('Doctor');

        User::query()->create([
            'facility_id' => $hospitalA->id,
            'name' => 'Rudo Moyo',
            'title' => 'Ms',
            'email' => 'referral@hospital-a.test',
            'password' => $password,
            'is_active' => true,
        ])->assignRole('Referral Officer');

        User::query()->create([
            'facility_id' => $hospitalB->id,
            'name' => 'Lindiwe Ndlovu',
            'title' => 'Ms',
            'email' => 'referral@hospital-b.test',
            'password' => $password,
            'is_active' => true,
        ])->assignRole('Referral Officer');

        $this->occupyBeds($medical, 37);
        $this->occupyBeds($surgical, 29);
        $this->occupyBeds($icu, 9);
        $this->occupyBeds($maternity, 38);

        $tendai = $this->patient([
            'patient_number' => 'P000012',
            'first_name' => 'Tendai',
            'surname' => 'Moyo',
            'date_of_birth' => '1981-05-20',
            'sex' => Sex::Male,
            'phone' => '+263 77 100 0012',
            'national_id' => '08-123456-A-12',
            'facility' => $hospitalA,
            'created_by' => $tashinga,
        ]);

        $jane = $this->patient([
            'patient_number' => 'P000013',
            'first_name' => 'Jane',
            'surname' => 'Dube',
            'date_of_birth' => '1995-03-14',
            'sex' => Sex::Female,
            'phone' => '+263 77 100 0013',
            'status' => PatientStatus::Discharged,
            'facility' => $hospitalA,
            'created_by' => $tashinga,
        ]);

        $tapiwa = $this->patient([
            'patient_number' => 'P000014',
            'first_name' => 'Tapiwa',
            'surname' => 'Ncube',
            'date_of_birth' => '1964-11-02',
            'sex' => Sex::Male,
            'phone' => '+263 77 100 0014',
            'facility' => $hospitalA,
            'created_by' => $tashinga,
        ]);

        $medicalBed = $medical->beds()->where('status', BedStatus::Occupied)->orderBy('code')->first();
        $icuBed = $icu->beds()->where('status', BedStatus::Occupied)->orderBy('code')->first();

        $admission = Admission::query()->create([
            'admission_number' => 'ADM-2026-000001',
            'patient_id' => $tendai->id,
            'facility_id' => $hospitalA->id,
            'department_id' => $departmentsA['Internal Medicine']->id,
            'ward_id' => $medical->id,
            'bed_id' => $medicalBed->id,
            'type' => AdmissionType::Emergency,
            'status' => AdmissionStatus::Active,
            'admitted_at' => now()->subDays(3),
            'admitting_doctor_id' => $doctor->id,
            'reason' => 'Respiratory deterioration',
            'created_by' => $doctor->id,
        ]);

        $tendai->update([
            'status' => PatientStatus::Admitted,
            'current_facility_id' => $hospitalA->id,
            'current_department_id' => $departmentsA['Internal Medicine']->id,
            'current_ward_id' => $medical->id,
            'current_bed_id' => $medicalBed->id,
            'current_admission_id' => $admission->id,
        ]);

        $tapiwaAdmission = Admission::query()->create([
            'admission_number' => 'ADM-2026-000002',
            'patient_id' => $tapiwa->id,
            'facility_id' => $hospitalA->id,
            'department_id' => $departmentsA['Intensive Care']->id,
            'ward_id' => $icu->id,
            'bed_id' => $icuBed->id,
            'type' => AdmissionType::Emergency,
            'status' => AdmissionStatus::Active,
            'admitted_at' => now()->subDay(),
            'admitting_doctor_id' => $doctor->id,
            'reason' => 'Post-operative monitoring',
            'created_by' => $doctor->id,
        ]);

        $tapiwa->update([
            'status' => PatientStatus::Admitted,
            'current_facility_id' => $hospitalA->id,
            'current_department_id' => $departmentsA['Intensive Care']->id,
            'current_ward_id' => $icu->id,
            'current_bed_id' => $icuBed->id,
            'current_admission_id' => $tapiwaAdmission->id,
        ]);

        $this->referral($tendai, $hospitalA, $hospitalB, $doctor, [
            'number' => 'REF-2026-000261',
            'service' => 'Cardiology',
            'priority' => Priority::Urgent,
            'status' => ReferralStatus::Accepted,
            'reason' => 'Suspected acute coronary syndrome',
        ]);

        $this->referral($jane, $hospitalA, $hospitalB, $doctor, [
            'number' => 'REF-2026-000262',
            'service' => 'Orthopaedics',
            'priority' => Priority::Routine,
            'status' => ReferralStatus::UnderReview,
            'reason' => 'Complex fracture follow-up',
        ]);

        $this->referral($tapiwa, $hospitalA, $hospitalB, $doctor, [
            'number' => 'REF-2026-000263',
            'service' => 'Oncology',
            'priority' => Priority::Emergency,
            'status' => ReferralStatus::Submitted,
            'reason' => 'Urgent oncology assessment',
        ]);

        Setting::setValue('general', 'hospital_name', 'Hospital A');
        Setting::setValue('general', 'referral_number_format', 'REF-2026-');
        Setting::setValue('sequences', 'patient_sequence', '14');
        Setting::setValue('sequences', 'admission_sequence', '2');
        Setting::setValue('sequences', 'referral_sequence', '263');
    }

    /**
     * @param  list<array{0: string, 1: string}>  $items
     * @return array<string, Department>
     */
    protected function departmentsFor(Facility $facility, array $items): array
    {
        $departments = [];

        foreach ($items as [$name, $code]) {
            $departments[$name] = Department::query()->create([
                'facility_id' => $facility->id,
                'name' => $name,
                'code' => $code,
            ]);
        }

        return $departments;
    }

    protected function wardWithBeds(Facility $facility, Department $department, string $name, string $code, int $count, string $prefix): Ward
    {
        $ward = Ward::query()->create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'name' => $name,
            'code' => $code,
        ]);

        for ($i = 1; $i <= $count; $i++) {
            Bed::query()->create([
                'ward_id' => $ward->id,
                'code' => $prefix.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'status' => BedStatus::Available,
            ]);
        }

        return $ward;
    }

    protected function occupyBeds(Ward $ward, int $count): void
    {
        $ward->beds()->orderBy('id')->limit($count)->update(['status' => BedStatus::Occupied]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function patient(array $data): Patient
    {
        $facility = $data['facility'];

        return Patient::query()->create([
            'patient_number' => $data['patient_number'],
            'first_name' => $data['first_name'],
            'surname' => $data['surname'],
            'date_of_birth' => $data['date_of_birth'],
            'sex' => $data['sex'],
            'phone' => $data['phone'] ?? null,
            'national_id' => $data['national_id'] ?? null,
            'status' => $data['status'] ?? PatientStatus::Registered,
            'registered_facility_id' => $facility->id,
            'current_facility_id' => $facility->id,
            'created_by' => $data['created_by']->id,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function referral(Patient $patient, Facility $from, Facility $to, User $user, array $data): Referral
    {
        $referral = Referral::query()->create([
            'referral_number' => $data['number'],
            'patient_id' => $patient->id,
            'referring_facility_id' => $from->id,
            'receiving_facility_id' => $to->id,
            'requested_service' => $data['service'],
            'priority' => $data['priority'],
            'status' => $data['status'],
            'reason' => $data['reason'],
            'clinical_summary' => $data['reason'],
            'created_by' => $user->id,
            'submitted_at' => now()->subHours(3),
            'reviewed_at' => $data['status'] === ReferralStatus::UnderReview || $data['status'] === ReferralStatus::Accepted ? now()->subHours(2) : null,
            'accepted_at' => $data['status'] === ReferralStatus::Accepted ? now()->subHour() : null,
        ]);

        ReferralStatusHistory::query()->create([
            'referral_id' => $referral->id,
            'to_status' => ReferralStatus::Draft,
            'changed_by' => $user->id,
            'changed_at' => now()->subHours(4),
        ]);
        ReferralStatusHistory::query()->create([
            'referral_id' => $referral->id,
            'from_status' => ReferralStatus::Draft,
            'to_status' => ReferralStatus::Submitted,
            'changed_by' => $user->id,
            'changed_at' => now()->subHours(3),
        ]);

        if (in_array($data['status'], [ReferralStatus::UnderReview, ReferralStatus::Accepted], true)) {
            ReferralStatusHistory::query()->create([
                'referral_id' => $referral->id,
                'from_status' => ReferralStatus::Submitted,
                'to_status' => ReferralStatus::UnderReview,
                'changed_by' => $user->id,
                'changed_at' => now()->subHours(2),
            ]);
        }

        if ($data['status'] === ReferralStatus::Accepted) {
            ReferralStatusHistory::query()->create([
                'referral_id' => $referral->id,
                'from_status' => ReferralStatus::UnderReview,
                'to_status' => ReferralStatus::Accepted,
                'changed_by' => $user->id,
                'changed_at' => now()->subHour(),
            ]);
        }

        return $referral;
    }
}
