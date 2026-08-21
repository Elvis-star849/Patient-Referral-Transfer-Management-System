<?php

namespace App\Models;

use App\Enums\Priority;
use App\Enums\TransferStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WardTransfer extends Model
{
    protected $fillable = [
        'transfer_number',
        'patient_id',
        'admission_id',
        'from_facility_id',
        'from_ward_id',
        'from_bed_id',
        'to_ward_id',
        'to_bed_id',
        'priority',
        'status',
        'reason',
        'decline_reason',
        'info_request',
        'requested_by',
        'accepted_by',
        'declined_by',
        'requested_at',
        'reviewed_at',
        'accepted_at',
        'declined_at',
        'departed_at',
        'arrived_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'priority' => Priority::class,
            'status' => TransferStatus::class,
            'requested_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'accepted_at' => 'datetime',
            'declined_at' => 'datetime',
            'departed_at' => 'datetime',
            'arrived_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function fromFacility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'from_facility_id');
    }

    public function fromWard(): BelongsTo
    {
        return $this->belongsTo(Ward::class, 'from_ward_id');
    }

    public function fromBed(): BelongsTo
    {
        return $this->belongsTo(Bed::class, 'from_bed_id');
    }

    public function toWard(): BelongsTo
    {
        return $this->belongsTo(Ward::class, 'to_ward_id');
    }

    public function toBed(): BelongsTo
    {
        return $this->belongsTo(Bed::class, 'to_bed_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function acceptedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by');
    }

    public function handover(): HasOne
    {
        return $this->hasOne(ClinicalHandover::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(TransferStatusHistory::class)->latest('changed_at');
    }
}
