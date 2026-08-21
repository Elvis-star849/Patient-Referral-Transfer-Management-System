<?php

namespace App\Models;

use App\Enums\BedStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Bed extends Model
{
    protected $fillable = [
        'ward_id',
        'code',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => BedStatus::class,
        ];
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function currentPatient(): HasOne
    {
        return $this->hasOne(Patient::class, 'current_bed_id');
    }
}
