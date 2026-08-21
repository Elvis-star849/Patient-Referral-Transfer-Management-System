<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AcceptReferralRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('accept', $this->route('referral')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'notes' => ['nullable', 'string'],
        ];
    }
}
