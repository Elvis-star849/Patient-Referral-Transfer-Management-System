<?php

namespace App\Services;

use App\Enums\BedStatus;
use App\Enums\Priority;
use App\Enums\TransferStatus;
use App\Models\Bed;
use App\Models\ClinicalHandover;
use App\Models\Patient;
use App\Models\TransferStatusHistory;
use App\Models\User;
use App\Models\Ward;
use App\Models\WardTransfer;
use App\Support\Permissions;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected BedService $beds,
        protected NotificationService $notifications,
        protected AuditService $audit,
    ) {}

    public function create(array $data, User $user): WardTransfer
    {
        return DB::transaction(function () use ($data, $user) {
            $patient = Patient::query()->with(['currentWard', 'currentBed'])->findOrFail($data['patient_id']);

            if (! $patient->current_ward_id || ! $patient->current_admission_id) {
                throw ValidationException::withMessages([
                    'patient_id' => 'Only admitted patients can be transferred between wards.',
                ]);
            }

            if ((int) $data['to_ward_id'] === (int) $patient->current_ward_id) {
                throw ValidationException::withMessages([
                    'to_ward_id' => 'The destination ward must be different from the current ward.',
                ]);
            }

            $toWard = Ward::query()->findOrFail($data['to_ward_id']);

            $transfer = WardTransfer::query()->create([
                'transfer_number' => $this->numbers->transferNumber(),
                'patient_id' => $patient->id,
                'admission_id' => $patient->current_admission_id,
                'from_facility_id' => $patient->current_facility_id,
                'from_ward_id' => $patient->current_ward_id,
                'from_bed_id' => $patient->current_bed_id,
                'to_ward_id' => $toWard->id,
                'priority' => $data['priority'],
                'status' => TransferStatus::Requested,
                'reason' => $data['reason'],
                'requested_by' => $user->id,
                'requested_at' => now(),
            ]);

            ClinicalHandover::query()->create([
                'ward_transfer_id' => $transfer->id,
                'current_condition' => $data['current_condition'] ?? null,
                'reason_for_transfer' => $data['reason'],
                'important_observations' => $data['important_observations'] ?? null,
                'medication_interventions' => $data['medication_interventions'] ?? null,
                'special_requirements' => $data['special_requirements'] ?? null,
                'risks' => $data['risks'] ?? null,
                'receiving_instructions' => $data['receiving_instructions'] ?? null,
            ]);

            $this->recordHistory($transfer, null, TransferStatus::Requested, $user, 'Transfer requested');

            $this->notifyWardStaff(
                $toWard,
                $transfer,
                $this->severity($transfer->priority),
                'Incoming ward transfer',
                sprintf('%s transfer %s awaiting review', $transfer->priority->label(), $transfer->transfer_number),
            );

            $this->audit->log(
                'transfer.created',
                sprintf('%s requested transfer %s for %s', $user->displayName(), $transfer->transfer_number, $patient->patient_number),
                $transfer,
                [],
                $user,
            );

            return $transfer->fresh(['patient', 'fromWard', 'toWard', 'handover']);
        });
    }

    public function accept(WardTransfer $transfer, User $user, ?int $bedId = null): WardTransfer
    {
        return DB::transaction(function () use ($transfer, $user, $bedId) {
            $this->assertOpen($transfer);

            $bed = $this->resolveDestinationBed($transfer, $bedId);

            if (! $bed) {
                $this->transition($transfer, TransferStatus::WaitingForBed, $user, 'Accepted pending bed availability');
                $transfer->update([
                    'reviewed_at' => now(),
                    'accepted_by' => $user->id,
                ]);

                return $transfer->fresh();
            }

            $this->beds->reserve($bed);

            $from = $transfer->status;
            $transfer->update([
                'to_bed_id' => $bed->id,
                'accepted_by' => $user->id,
                'reviewed_at' => now(),
                'accepted_at' => now(),
                'status' => TransferStatus::Accepted,
            ]);

            $this->recordHistory($transfer, $from, TransferStatus::Accepted, $user, 'Transfer accepted, bed '.$bed->code.' reserved');

            $this->notifyRequester($transfer, 'green', 'Transfer accepted', $transfer->transfer_number.' was accepted');

            $this->audit->log(
                'transfer.accepted',
                sprintf('%s accepted transfer %s', $user->displayName(), $transfer->transfer_number),
                $transfer,
                [],
                $user,
            );

            return $transfer->fresh();
        });
    }

    public function decline(WardTransfer $transfer, User $user, string $reason): WardTransfer
    {
        $this->assertOpen($transfer);

        $from = $transfer->status;
        $transfer->update([
            'status' => TransferStatus::Declined,
            'decline_reason' => $reason,
            'declined_by' => $user->id,
            'declined_at' => now(),
            'reviewed_at' => now(),
        ]);

        $this->recordHistory($transfer, $from, TransferStatus::Declined, $user, $reason);
        $this->notifyRequester($transfer, 'info', 'Transfer declined', $transfer->transfer_number.' was declined');

        $this->audit->log(
            'transfer.declined',
            sprintf('%s declined transfer %s', $user->displayName(), $transfer->transfer_number),
            $transfer,
            [],
            $user,
        );

        return $transfer->fresh();
    }

    public function requestInfo(WardTransfer $transfer, User $user, string $message): WardTransfer
    {
        $this->assertOpen($transfer);

        $from = $transfer->status;
        $transfer->update([
            'status' => TransferStatus::UnderReview,
            'info_request' => $message,
            'reviewed_at' => now(),
        ]);

        $this->recordHistory($transfer, $from, TransferStatus::UnderReview, $user, $message);
        $this->notifyRequester($transfer, 'amber', 'More information requested', $transfer->transfer_number.': '.$message);

        return $transfer->fresh();
    }

    public function markReady(WardTransfer $transfer, User $user): WardTransfer
    {
        $this->assertStatus($transfer, [TransferStatus::Accepted]);

        $this->transition($transfer, TransferStatus::ReadyForTransfer, $user, 'Ready for transfer');

        return $transfer->fresh();
    }

    public function markInTransit(WardTransfer $transfer, User $user): WardTransfer
    {
        $this->assertStatus($transfer, [TransferStatus::Accepted, TransferStatus::ReadyForTransfer]);

        $transfer->update(['departed_at' => now()]);
        $this->transition($transfer, TransferStatus::InTransit, $user, 'Patient left origin ward');

        return $transfer->fresh();
    }

    public function complete(WardTransfer $transfer, User $user): WardTransfer
    {
        return DB::transaction(function () use ($transfer, $user) {
            $this->assertStatus($transfer, [
                TransferStatus::Accepted,
                TransferStatus::ReadyForTransfer,
                TransferStatus::InTransit,
                TransferStatus::Arrived,
            ]);

            $patient = $transfer->patient;
            $toWard = $transfer->toWard;
            $toBed = $transfer->toBed;

            if (! $toBed) {
                throw ValidationException::withMessages([
                    'bed_id' => 'A destination bed must be assigned before completing the transfer.',
                ]);
            }

            if ($transfer->fromBed) {
                $this->beds->release($transfer->fromBed, BedStatus::Cleaning);
            }

            $this->beds->occupy($toBed->fresh());

            $patient->update([
                'current_ward_id' => $toWard->id,
                'current_department_id' => $toWard->department_id,
                'current_bed_id' => $toBed->id,
            ]);

            $patient->currentAdmission?->update([
                'ward_id' => $toWard->id,
                'department_id' => $toWard->department_id,
                'bed_id' => $toBed->id,
            ]);

            $from = $transfer->status;
            $transfer->update([
                'arrived_at' => $transfer->arrived_at ?? now(),
                'completed_at' => now(),
                'status' => TransferStatus::Completed,
            ]);

            $this->recordHistory($transfer, $from, TransferStatus::Completed, $user, 'Patient arrived in '.$toWard->name);

            $this->audit->log(
                'transfer.completed',
                sprintf('%s completed transfer %s', $user->displayName(), $transfer->transfer_number),
                $transfer,
                [],
                $user,
            );

            return $transfer->fresh();
        });
    }

    public function cancel(WardTransfer $transfer, User $user, ?string $reason = null): WardTransfer
    {
        $this->assertOpen($transfer);

        if ($transfer->toBed && $transfer->toBed->status === BedStatus::Reserved) {
            $this->beds->release($transfer->toBed, BedStatus::Available);
        }

        $from = $transfer->status;
        $transfer->update(['status' => TransferStatus::Cancelled]);
        $this->recordHistory($transfer, $from, TransferStatus::Cancelled, $user, $reason);

        return $transfer->fresh();
    }

    protected function transition(WardTransfer $transfer, TransferStatus $to, User $user, ?string $notes = null): void
    {
        $from = $transfer->status;
        $transfer->update(['status' => $to]);
        $this->recordHistory($transfer, $from, $to, $user, $notes);
    }

    protected function recordHistory(WardTransfer $transfer, ?TransferStatus $from, TransferStatus $to, User $user, ?string $notes = null): void
    {
        TransferStatusHistory::query()->create([
            'ward_transfer_id' => $transfer->id,
            'from_status' => $from?->value,
            'to_status' => $to->value,
            'notes' => $notes,
            'changed_by' => $user->id,
            'changed_at' => now(),
        ]);
    }

    protected function resolveDestinationBed(WardTransfer $transfer, ?int $bedId): ?Bed
    {
        if ($bedId) {
            $bed = Bed::query()->where('ward_id', $transfer->to_ward_id)->findOrFail($bedId);

            if (! $bed->status->isAssignable()) {
                throw ValidationException::withMessages([
                    'bed_id' => 'Selected bed is not available.',
                ]);
            }

            return $bed;
        }

        return Bed::query()
            ->where('ward_id', $transfer->to_ward_id)
            ->where('status', BedStatus::Available)
            ->orderBy('code')
            ->first();
    }

    protected function assertOpen(WardTransfer $transfer): void
    {
        if ($transfer->status->isTerminal()) {
            throw ValidationException::withMessages([
                'transfer' => 'This transfer is already closed.',
            ]);
        }
    }

    /**
     * @param  list<TransferStatus>  $allowed
     */
    protected function assertStatus(WardTransfer $transfer, array $allowed): void
    {
        if (! in_array($transfer->status, $allowed, true)) {
            throw ValidationException::withMessages([
                'transfer' => 'This transfer cannot move to the next step from '.$transfer->status->label().'.',
            ]);
        }
    }

    protected function notifyWardStaff(Ward $ward, WardTransfer $transfer, string $severity, string $title, string $body): void
    {
        $recipients = User::query()
            ->permission(Permissions::TRANSFER_ACCEPT)
            ->where(function ($query) use ($ward) {
                $query->where('ward_id', $ward->id)
                    ->orWhere('facility_id', $ward->facility_id);
            })
            ->get();

        if ($ward->manager) {
            $recipients->push($ward->manager);
        }

        $this->notifications->send(
            $recipients,
            $title,
            $body,
            $severity,
            route('transfers.show', $transfer),
        );
    }

    protected function notifyRequester(WardTransfer $transfer, string $severity, string $title, string $body): void
    {
        if ($transfer->requestedBy) {
            $this->notifications->send(
                $transfer->requestedBy,
                $title,
                $body,
                $severity,
                route('transfers.show', $transfer),
            );
        }
    }

    protected function severity(Priority $priority): string
    {
        return match ($priority) {
            Priority::Emergency => 'emergency',
            Priority::Urgent => 'urgent',
            Priority::Routine => 'info',
        };
    }
}
