<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AcceptTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('accept', $this->route('transfer')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'bed_id' => ['nullable', 'exists:beds,id'],
        ];
    }
}
