<?php

namespace App\Models;

use App\Enums\AdmissionStatus;
use App\Enums\AdmissionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Admission extends Model
{
    protected $fillable = [
        'admission_number',
        'patient_id',
        'facility_id',
        'department_id',
        'ward_id',
        'bed_id',
        'type',
        'status',
        'admitted_at',
        'discharged_at',
        'admitting_doctor_id',
        'discharged_by',
        'reason',
        'initial_notes',
        'discharge_notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => AdmissionType::class,
            'status' => AdmissionStatus::class,
            'admitted_at' => 'datetime',
            'discharged_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    public function admittingDoctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admitting_doctor_id');
    }
}
