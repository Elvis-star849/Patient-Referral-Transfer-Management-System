<?php

namespace App\Models;

use App\Enums\Priority;
use App\Enums\ReferralStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Referral extends Model
{
    protected $fillable = [
        'referral_number',
        'patient_id',
        'referring_facility_id',
        'receiving_facility_id',
        'requested_service',
        'department_id',
        'priority',
        'status',
        'reason',
        'clinical_summary',
        'provisional_diagnosis',
        'rejection_reason',
        'more_info_request',
        'created_by',
        'assigned_to',
        'submitted_at',
        'reviewed_at',
        'accepted_at',
        'scheduled_at',
        'arrived_at',
        'completed_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'priority' => Priority::class,
            'status' => ReferralStatus::class,
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'accepted_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'arrived_at' => 'datetime',
            'completed_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function referringFacility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'referring_facility_id');
    }

    public function receivingFacility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'receiving_facility_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReferralStatusHistory::class)->orderBy('changed_at');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ReferralDocument::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ReferralNote::class)->latest();
    }

    public function outcome(): HasOne
    {
        return $this->hasOne(ReferralOutcome::class);
    }

    public function timestampFor(ReferralStatus $status): ?\Illuminate\Support\Carbon
    {
        return match ($status) {
            ReferralStatus::Draft => $this->created_at,
            ReferralStatus::Submitted => $this->submitted_at,
            ReferralStatus::UnderReview => $this->reviewed_at,
            ReferralStatus::Accepted => $this->accepted_at,
            ReferralStatus::Scheduled => $this->scheduled_at,
            ReferralStatus::Arrived => $this->arrived_at,
            ReferralStatus::Completed => $this->completed_at,
            ReferralStatus::Closed => $this->closed_at,
            default => $this->statusHistories->firstWhere('to_status', $status)?->changed_at,
        };
    }
}
