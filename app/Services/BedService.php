<?php

namespace App\Services;

use App\Enums\BedStatus;
use App\Models\Bed;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class BedService
{
    public function __construct(protected AuditService $audit) {}

    public function changeStatus(Bed $bed, BedStatus $status, User $user, ?string $notes = null): Bed
    {
        $from = $bed->status;
        $bed->update([
            'status' => $status,
            'notes' => $notes ?? $bed->notes,
        ]);

        $this->audit->log(
            'bed.status_changed',
            sprintf('%s changed bed %s from %s → %s', $user->displayName(), $bed->code, $from->label(), $status->label()),
            $bed,
            ['from' => $from->value, 'to' => $status->value],
            $user,
        );

        return $bed->fresh();
    }

    public function occupy(Bed $bed): Bed
    {
        if (! in_array($bed->status, [BedStatus::Available, BedStatus::Reserved], true)) {
            throw ValidationException::withMessages([
                'bed_id' => 'Bed '.$bed->code.' is not available.',
            ]);
        }

        $bed->update(['status' => BedStatus::Occupied]);

        return $bed;
    }

    public function reserve(Bed $bed): Bed
    {
        if ($bed->status !== BedStatus::Available) {
            throw ValidationException::withMessages([
                'bed_id' => 'Bed '.$bed->code.' cannot be reserved.',
            ]);
        }

        $bed->update(['status' => BedStatus::Reserved]);

        return $bed;
    }

    public function release(Bed $bed, BedStatus $to = BedStatus::Cleaning): Bed
    {
        $bed->update(['status' => $to]);

        return $bed;
    }
}
