<?php

namespace App\Http\Requests;

use App\Enums\AdmissionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Admission::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'ward_id' => ['required', 'exists:wards,id'],
            'bed_id' => ['required', 'exists:beds,id'],
            'type' => ['required', Rule::enum(AdmissionType::class)],
            'admitted_at' => ['required', 'date'],
            'admitting_doctor_id' => ['nullable', 'exists:users,id'],
            'reason' => ['required', 'string', 'max:500'],
            'initial_notes' => ['nullable', 'string'],
        ];
    }
}
