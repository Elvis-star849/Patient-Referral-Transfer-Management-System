<?php

namespace App\Services;

use App\Enums\Priority;
use App\Enums\ReferralStatus;
use App\Models\Referral;
use App\Models\ReferralDocument;
use App\Models\ReferralStatusHistory;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ReferralService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected NotificationService $notifications,
        protected AuditService $audit,
    ) {}

    public function create(array $data, User $user, bool $submit = false): Referral
    {
        return DB::transaction(function () use ($data, $user, $submit) {
            $status = $submit ? ReferralStatus::Submitted : ReferralStatus::Draft;

            $referral = Referral::query()->create([
                'referral_number' => $this->numbers->referralNumber(),
                'patient_id' => $data['patient_id'],
                'referring_facility_id' => $data['referring_facility_id'] ?? $user->facility_id,
                'receiving_facility_id' => $data['receiving_facility_id'],
                'requested_service' => $data['requested_service'],
                'department_id' => $data['department_id'] ?? null,
                'priority' => $data['priority'],
                'status' => $status,
                'reason' => $data['reason'],
                'clinical_summary' => $data['clinical_summary'] ?? null,
                'provisional_diagnosis' => $data['provisional_diagnosis'] ?? null,
                'created_by' => $user->id,
                'submitted_at' => $submit ? now() : null,
            ]);

            $this->recordHistory($referral, null, ReferralStatus::Draft, $user, 'Referral created');

            if ($submit) {
                $this->recordHistory($referral, ReferralStatus::Draft, ReferralStatus::Submitted, $user, 'Referral submitted');
                $this->notifyReceivingFacility($referral);
            }

            $this->storeDocuments($referral, $data['documents'] ?? [], $user);

            $this->audit->log(
                $submit ? 'referral.submitted' : 'referral.created',
                sprintf('%s %s referral %s', $user->displayName(), $submit ? 'submitted' : 'drafted', $referral->referral_number),
                $referral,
                [],
                $user,
            );

            return $referral->fresh(['patient', 'referringFacility', 'receivingFacility', 'documents']);
        });
    }

    public function update(Referral $referral, array $data, User $user): Referral
    {
        if (! in_array($referral->status, [ReferralStatus::Draft, ReferralStatus::MoreInformationRequired], true)) {
            throw ValidationException::withMessages([
                'referral' => 'Only draft referrals can be edited.',
            ]);
        }

        $referral->update($data);
        $this->storeDocuments($referral, $data['documents'] ?? [], $user);

        return $referral->fresh();
    }

    public function submit(Referral $referral, User $user): Referral
    {
        if (! in_array($referral->status, [ReferralStatus::Draft, ReferralStatus::MoreInformationRequired], true)) {
            throw ValidationException::withMessages([
                'referral' => 'This referral cannot be submitted.',
            ]);
        }

        $from = $referral->status;
        $referral->update([
            'status' => ReferralStatus::Submitted,
            'submitted_at' => now(),
        ]);

        $this->recordHistory($referral, $from, ReferralStatus::Submitted, $user, 'Referral submitted');
        $this->notifyReceivingFacility($referral);

        $this->audit->log(
            'referral.submitted',
            sprintf('%s submitted referral %s', $user->displayName(), $referral->referral_number),
            $referral,
            [],
            $user,
        );

        return $referral->fresh();
    }

    public function accept(Referral $referral, User $user): Referral
    {
        $this->assertOpen($referral);

        $from = $referral->status;
        $referral->update([
            'status' => ReferralStatus::Accepted,
            'reviewed_at' => $referral->reviewed_at ?? now(),
            'accepted_at' => now(),
            'assigned_to' => $user->id,
        ]);

        $this->recordHistory($referral, $from, ReferralStatus::Accepted, $user, 'Referral accepted');
        $this->notifyCreator($referral, 'green', 'Referral accepted', $referral->receivingFacility->name.' accepted '.$referral->referral_number);

        $this->audit->log(
            'referral.accepted',
            sprintf('%s accepted referral %s', $user->displayName(), $referral->referral_number),
            $referral,
            [],
            $user,
        );

        return $referral->fresh();
    }

    public function reject(Referral $referral, User $user, string $reason): Referral
    {
        $this->assertOpen($referral);

        $from = $referral->status;
        $referral->update([
            'status' => ReferralStatus::Rejected,
            'rejection_reason' => $reason,
            'reviewed_at' => now(),
        ]);

        $this->recordHistory($referral, $from, ReferralStatus::Rejected, $user, $reason);
        $this->notifyCreator($referral, 'info', 'Referral rejected', $referral->referral_number.' was rejected');

        $this->audit->log(
            'referral.rejected',
            sprintf('%s rejected referral %s', $user->displayName(), $referral->referral_number),
            $referral,
            [],
            $user,
        );

        return $referral->fresh();
    }

    public function requestMoreInfo(Referral $referral, User $user, string $message): Referral
    {
        $this->assertOpen($referral);

        $from = $referral->status;
        $referral->update([
            'status' => ReferralStatus::MoreInformationRequired,
            'more_info_request' => $message,
            'reviewed_at' => now(),
        ]);

        $this->recordHistory($referral, $from, ReferralStatus::MoreInformationRequired, $user, $message);
        $this->notifyCreator($referral, 'amber', 'More information required', $referral->referral_number.': '.$message);

        return $referral->fresh();
    }

    public function advance(Referral $referral, ReferralStatus $to, User $user, array $extra = []): Referral
    {
        $this->assertOpen($referral);

        $from = $referral->status;
        $timestamps = match ($to) {
            ReferralStatus::UnderReview => ['reviewed_at' => now()],
            ReferralStatus::Scheduled => ['scheduled_at' => $extra['scheduled_at'] ?? now()],
            ReferralStatus::Arrived => ['arrived_at' => now()],
            ReferralStatus::Completed => ['completed_at' => now()],
            ReferralStatus::Closed => ['closed_at' => now()],
            default => [],
        };

        $referral->update([
            'status' => $to,
            ...$timestamps,
        ]);

        $this->recordHistory($referral, $from, $to, $user);

        return $referral->fresh();
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    protected function storeDocuments(Referral $referral, array $files, User $user): void
    {
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store('referrals/'.$referral->id, 'local');

            ReferralDocument::query()->create([
                'referral_id' => $referral->id,
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $user->id,
            ]);
        }
    }

    protected function recordHistory(Referral $referral, ?ReferralStatus $from, ReferralStatus $to, User $user, ?string $notes = null): void
    {
        ReferralStatusHistory::query()->create([
            'referral_id' => $referral->id,
            'from_status' => $from?->value,
            'to_status' => $to->value,
            'notes' => $notes,
            'changed_by' => $user->id,
            'changed_at' => now(),
        ]);
    }

    protected function notifyReceivingFacility(Referral $referral): void
    {
        $recipients = User::query()
            ->permission(Permissions::REFERRAL_ACCEPT)
            ->where('facility_id', $referral->receiving_facility_id)
            ->get();

        $severity = match ($referral->priority) {
            Priority::Emergency => 'emergency',
            Priority::Urgent => 'urgent',
            Priority::Routine => 'info',
        };

        $this->notifications->send(
            $recipients,
            $referral->priority === Priority::Emergency ? 'Emergency referral received' : 'New referral received',
            $referral->referral_number,
            $severity,
            route('referrals.show', $referral),
        );
    }

    protected function notifyCreator(Referral $referral, string $severity, string $title, string $body): void
    {
        if ($referral->createdBy) {
            $this->notifications->send($referral->createdBy, $title, $body, $severity, route('referrals.show', $referral));
        }
    }

    protected function assertOpen(Referral $referral): void
    {
        if ($referral->status->isTerminal()) {
            throw ValidationException::withMessages([
                'referral' => 'This referral is already closed.',
            ]);
        }
    }
}
