<?php

namespace App\Http\Controllers;

use App\Enums\BedStatus;
use App\Http\Requests\StoreTransferRequest;
use App\Http\Requests\AcceptTransferRequest;
use App\Models\Patient;
use App\Models\Ward;
use App\Models\WardTransfer;
use App\Services\TransferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransferController extends Controller
{
    public function __construct(protected TransferService $transfers) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', WardTransfer::class);

        return view('transfers.index', [
            'transfers' => $this->scoped($request)->latest()->paginate(20)->withQueryString(),
            'title' => 'Transfer History',
        ]);
    }

    public function incoming(Request $request): View
    {
        $this->authorize('viewAny', WardTransfer::class);

        $query = $this->scoped($request, 'incoming')
            ->whereNotIn('status', ['completed', 'declined', 'cancelled']);

        return view('transfers.incoming', [
            'transfers' => $query->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function outgoing(Request $request): View
    {
        $this->authorize('viewAny', WardTransfer::class);

        return view('transfers.index', [
            'transfers' => $this->scoped($request, 'outgoing')->latest()->paginate(20)->withQueryString(),
            'title' => 'Outgoing Transfers',
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', WardTransfer::class);

        $user = $request->user();

        return view('transfers.create', [
            'patients' => Patient::query()
                ->with(['currentWard', 'currentBed'])
                ->where('status', 'admitted')
                ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('current_facility_id', $user->facility_id))
                ->when($request->patient_id, fn ($q) => $q->where('id', $request->patient_id))
                ->orderBy('surname')
                ->get(),
            'wards' => Ward::query()
                ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('facility_id', $user->facility_id))
                ->orderBy('name')
                ->get(),
            'selectedPatient' => $request->patient_id ? Patient::query()->with(['currentWard', 'currentBed'])->find($request->patient_id) : null,
        ]);
    }

    public function store(StoreTransferRequest $request): RedirectResponse
    {
        $transfer = $this->transfers->create($request->validated(), $request->user());

        return redirect()
            ->route('transfers.show', $transfer)
            ->with('success', 'Transfer '.$transfer->transfer_number.' submitted.');
    }

    public function show(WardTransfer $transfer): View
    {
        $this->authorize('view', $transfer);

        $transfer->load([
            'patient.currentWard',
            'fromWard',
            'fromBed',
            'toWard.beds',
            'toBed',
            'requestedBy',
            'acceptedBy',
            'handover',
            'statusHistories.changedBy',
        ]);

        $availableBeds = $transfer->toWard->beds->where('status', BedStatus::Available);

        return view('transfers.show', compact('transfer', 'availableBeds'));
    }

    public function history(WardTransfer $transfer): View
    {
        $this->authorize('view', $transfer);

        $transfer->load(['statusHistories.changedBy', 'patient']);

        return view('transfers.history', compact('transfer'));
    }

    public function accept(AcceptTransferRequest $request, WardTransfer $transfer): RedirectResponse
    {
        $this->transfers->accept($transfer, $request->user(), $request->integer('bed_id') ?: null);

        return back()->with('success', 'Transfer accepted.');
    }

    public function decline(Request $request, WardTransfer $transfer): RedirectResponse
    {
        $this->authorize('decline', $transfer);
        $request->validate(['decline_reason' => ['required', 'string']]);
        $this->transfers->decline($transfer, $request->user(), $request->decline_reason);

        return back()->with('success', 'Transfer declined.');
    }

    public function requestInfo(Request $request, WardTransfer $transfer): RedirectResponse
    {
        $this->authorize('accept', $transfer);
        $request->validate(['info_request' => ['required', 'string']]);
        $this->transfers->requestInfo($transfer, $request->user(), $request->info_request);

        return back()->with('success', 'Information requested.');
    }

    public function ready(WardTransfer $transfer): RedirectResponse
    {
        $this->authorize('complete', $transfer);
        $this->transfers->markReady($transfer, request()->user());

        return back()->with('success', 'Transfer marked ready.');
    }

    public function transit(WardTransfer $transfer): RedirectResponse
    {
        $this->authorize('complete', $transfer);
        $this->transfers->markInTransit($transfer, request()->user());

        return back()->with('success', 'Patient is in transit.');
    }

    public function complete(WardTransfer $transfer): RedirectResponse
    {
        $this->authorize('complete', $transfer);
        $this->transfers->complete($transfer, request()->user());

        return back()->with('success', 'Transfer completed. Patient location updated.');
    }

    protected function scoped(Request $request, ?string $direction = null)
    {
        $user = $request->user();

        return WardTransfer::query()
            ->with(['patient', 'fromWard', 'toWard'])
            ->when(! $user->isSuperAdmin(), function ($query) use ($user, $direction) {
                if ($direction === 'incoming') {
                    $query->whereHas('toWard', fn ($q) => $q->where('facility_id', $user->facility_id));
                    if ($user->ward_id) {
                        $query->where('to_ward_id', $user->ward_id);
                    }
                } elseif ($direction === 'outgoing') {
                    $query->where('from_facility_id', $user->facility_id);
                } else {
                    $query->where(function ($inner) use ($user) {
                        $inner->where('from_facility_id', $user->facility_id)
                            ->orWhereHas('toWard', fn ($q) => $q->where('facility_id', $user->facility_id));
                    });
                }
            });
    }
}
