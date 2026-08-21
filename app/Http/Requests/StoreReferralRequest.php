<?php

namespace App\Http\Requests;

use App\Enums\Priority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReferralRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Referral::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'receiving_facility_id' => ['required', 'exists:facilities,id'],
            'referring_facility_id' => ['nullable', 'exists:facilities,id'],
            'requested_service' => ['required', 'string', 'max:150'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'priority' => ['required', Rule::enum(Priority::class)],
            'reason' => ['required', 'string'],
            'clinical_summary' => ['nullable', 'string'],
            'provisional_diagnosis' => ['nullable', 'string', 'max:255'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
            'submit' => ['nullable', 'boolean'],
        ];
    }
}
