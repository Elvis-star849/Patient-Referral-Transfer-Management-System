<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalHandover extends Model
{
    protected $fillable = [
        'ward_transfer_id',
        'current_condition',
        'reason_for_transfer',
        'important_observations',
        'medication_interventions',
        'special_requirements',
        'risks',
        'receiving_instructions',
        'situation',
        'background',
        'assessment',
        'recommendation',
    ];

    public function transfer(): BelongsTo
    {
        return $this->belongsTo(WardTransfer::class, 'ward_transfer_id');
    }
}
