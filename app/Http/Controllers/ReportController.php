<?php

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Enums\BedStatus;
use App\Models\Admission;
use App\Models\Patient;
use App\Models\Referral;
use App\Models\Ward;
use App\Models\WardTransfer;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        abort_unless(request()->user()->can(Permissions::REPORTS_VIEW), 403);

        return view('reports.index');
    }

    public function referrals(Request $request): View|StreamedResponse
    {
        abort_unless(request()->user()->can(Permissions::REPORTS_VIEW), 403);

        $query = $this->referralQuery($request);

        if ($request->export) {
            return $this->csv('referrals.csv', $query->get(), [
                'Number', 'Patient', 'From', 'To', 'Service', 'Priority', 'Status', 'Created',
            ], function (Referral $referral) {
                return [
                    $referral->referral_number,
                    $referral->patient?->fullName(),
                    $referral->referringFacility?->name,
                    $referral->receivingFacility?->name,
                    $referral->requested_service,
                    $referral->priority->label(),
                    $referral->status->label(),
                    $referral->created_at?->format('Y-m-d H:i'),
                ];
            });
        }

        return view('reports.referrals', [
            'referrals' => $query->paginate(25)->withQueryString(),
        ]);
    }

    public function transfers(Request $request): View|StreamedResponse
    {
        abort_unless(request()->user()->can(Permissions::REPORTS_VIEW), 403);

        $query = $this->transferQuery($request);

        if ($request->export) {
            return $this->csv('transfers.csv', $query->get(), [
                'Number', 'Patient', 'From', 'To', 'Priority', 'Status', 'Requested',
            ], function (WardTransfer $transfer) {
                return [
                    $transfer->transfer_number,
                    $transfer->patient?->fullName(),
                    $transfer->fromWard?->name,
                    $transfer->toWard?->name,
                    $transfer->priority->label(),
                    $transfer->status->label(),
                    $transfer->requested_at?->format('Y-m-d H:i'),
                ];
            });
        }

        return view('reports.transfers', [
            'transfers' => $query->paginate(25)->withQueryString(),
        ]);
    }

    public function beds(Request $request): View
    {
        abort_unless(request()->user()->can(Permissions::REPORTS_VIEW), 403);

        $user = $request->user();

        $wards = Ward::query()
            ->with('beds')
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('facility_id', $user->facility_id))
            ->orderBy('name')
            ->get();

        return view('reports.beds', compact('wards'));
    }

    public function patients(Request $request): View
    {
        abort_unless(request()->user()->can(Permissions::REPORTS_VIEW), 403);

        $user = $request->user();

        $patients = Patient::query()
            ->with(['currentWard', 'currentFacility'])
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('current_facility_id', $user->facility_id))
            ->latest()
            ->paginate(25);

        return view('reports.patients', compact('patients'));
    }

    public function facilities(Request $request): View
    {
        abort_unless(request()->user()->can(Permissions::REPORTS_VIEW), 403);

        $user = $request->user();

        $admitted = Admission::query()
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('facility_id', $user->facility_id))
            ->where('status', AdmissionStatus::Active)
            ->count();

        return view('reports.facilities', [
            'admitted' => $admitted,
            'availableBeds' => \App\Models\Bed::query()
                ->where('status', BedStatus::Available)
                ->when(! $user->isSuperAdmin(), fn ($q) => $q->whereHas('ward', fn ($w) => $w->where('facility_id', $user->facility_id)))
                ->count(),
        ]);
    }

    protected function referralQuery(Request $request)
    {
        $user = $request->user();

        return Referral::query()
            ->with(['patient', 'referringFacility', 'receivingFacility'])
            ->when(! $user->isSuperAdmin(), function ($q) use ($user) {
                $q->where(function ($inner) use ($user) {
                    $inner->where('referring_facility_id', $user->facility_id)
                        ->orWhere('receiving_facility_id', $user->facility_id);
                });
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->priority, fn ($q, $priority) => $q->where('priority', $priority))
            ->when($request->date_from, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($request->date_to, fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
            ->latest();
    }

    protected function transferQuery(Request $request)
    {
        $user = $request->user();

        return WardTransfer::query()
            ->with(['patient', 'fromWard', 'toWard'])
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('from_facility_id', $user->facility_id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->date_from, fn ($q, $date) => $q->whereDate('requested_at', '>=', $date))
            ->when($request->date_to, fn ($q, $date) => $q->whereDate('requested_at', '<=', $date))
            ->latest();
    }

    /**
     * @param  iterable<mixed>  $rows
     * @param  list<string>  $headers
     */
    protected function csv(string $filename, iterable $rows, array $headers, callable $map): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows, $headers, $map) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $map($row));
            }
            fclose($handle);
        }, $filename);
    }
}
