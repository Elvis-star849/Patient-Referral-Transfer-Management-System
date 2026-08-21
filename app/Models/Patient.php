<?php

namespace App\Models;

use App\Enums\PatientStatus;
use App\Enums\Sex;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_number',
        'first_name',
        'middle_name',
        'surname',
        'date_of_birth',
        'sex',
        'national_id',
        'marital_status',
        'phone',
        'alternative_phone',
        'email',
        'address',
        'province',
        'district',
        'emergency_contact_name',
        'emergency_contact_relationship',
        'emergency_contact_phone',
        'status',
        'registered_facility_id',
        'current_facility_id',
        'current_department_id',
        'current_ward_id',
        'current_bed_id',
        'current_admission_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'sex' => Sex::class,
            'status' => PatientStatus::class,
        ];
    }

    public function registeredFacility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'registered_facility_id');
    }

    public function currentFacility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'current_facility_id');
    }

    public function currentDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'current_department_id');
    }

    public function currentWard(): BelongsTo
    {
        return $this->belongsTo(Ward::class, 'current_ward_id');
    }

    public function currentBed(): BelongsTo
    {
        return $this->belongsTo(Bed::class, 'current_bed_id');
    }

    public function currentAdmission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'current_admission_id');
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class);
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(WardTransfer::class);
    }

    public function fullName(): string
    {
        return trim(collect([$this->first_name, $this->middle_name, $this->surname])->filter()->implode(' '));
    }

    public function age(): int
    {
        return $this->date_of_birth->age;
    }

    public function currentLocation(): string
    {
        if ($this->status !== PatientStatus::Admitted) {
            return $this->status->label();
        }

        $parts = array_filter([
            $this->currentFacility?->name,
            $this->currentWard?->name,
            $this->currentBed?->code,
        ]);

        return $parts ? implode(' / ', $parts) : 'Location unknown';
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $like = '%'.$term.'%';

        return $query->where(function (Builder $builder) use ($like) {
            $builder->where('patient_number', 'like', $like)
                ->orWhere('first_name', 'like', $like)
                ->orWhere('surname', 'like', $like)
                ->orWhere('national_id', 'like', $like)
                ->orWhere('phone', 'like', $like);
        });
    }
}
