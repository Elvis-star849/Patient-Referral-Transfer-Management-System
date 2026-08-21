<?php

namespace App\Models;

use App\Enums\BedStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ward extends Model
{
    protected $fillable = [
        'facility_id',
        'department_id',
        'manager_id',
        'name',
        'code',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }

    public function totalBeds(): int
    {
        return $this->beds()->count();
    }

    public function occupiedBeds(): int
    {
        return $this->beds()->where('status', BedStatus::Occupied->value)->count();
    }

    public function availableBeds(): int
    {
        return $this->beds()->where('status', BedStatus::Available->value)->count();
    }

    public function occupancyPercent(): float
    {
        $total = $this->totalBeds();

        if ($total === 0) {
            return 0;
        }

        return round(($this->occupiedBeds() / $total) * 100, 1);
    }
}
