<?php

namespace App\Http\Requests;

use App\Enums\Priority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\WardTransfer::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'to_ward_id' => ['required', 'exists:wards,id'],
            'priority' => ['required', Rule::enum(Priority::class)],
            'reason' => ['required', 'string'],
            'current_condition' => ['nullable', 'string'],
            'important_observations' => ['nullable', 'string'],
            'medication_interventions' => ['nullable', 'string'],
            'special_requirements' => ['nullable', 'string'],
            'risks' => ['nullable', 'string'],
            'receiving_instructions' => ['nullable', 'string'],
        ];
    }
}
