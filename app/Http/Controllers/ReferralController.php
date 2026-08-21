<?php

namespace App\Http\Controllers;

use App\Enums\ReferralStatus;
use App\Http\Requests\AcceptReferralRequest;
use App\Http\Requests\RejectReferralRequest;
use App\Http\Requests\StoreReferralRequest;
use App\Models\Facility;
use App\Models\Patient;
use App\Models\Referral;
use App\Services\ReferralService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReferralController extends Controller
{
    public function __construct(protected ReferralService $referrals) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Referral::class);

        $user = $request->user();
        $scope = $request->string('scope')->toString() ?: 'all';

        $query = Referral::query()
            ->with(['patient', 'referringFacility', 'receivingFacility'])
            ->when($scope === 'incoming', function ($q) use ($user) {
                $q->when(! $user->isSuperAdmin(), fn ($inner) => $inner->where('receiving_facility_id', $user->facility_id))
                    ->whereNotIn('status', ['draft']);
            })
            ->when($scope === 'outgoing', function ($q) use ($user) {
                $q->when(! $user->isSuperAdmin(), fn ($inner) => $inner->where('referring_facility_id', $user->facility_id));
            })
            ->when($scope === 'all', function ($q) use ($user) {
                $q->when(! $user->isSuperAdmin(), function ($inner) use ($user) {
                    $inner->where(function ($facility) use ($user) {
                        $facility->where('referring_facility_id', $user->facility_id)
                            ->orWhere('receiving_facility_id', $user->facility_id);
                    });
                });
            });

        return view('referrals.index', [
            'referrals' => $query->latest()->paginate(20)->withQueryString(),
            'scope' => $scope,
        ]);
    }

    public function incoming(): RedirectResponse
    {
        return redirect()->route('referrals.index', ['scope' => 'incoming']);
    }

    public function outgoing(): RedirectResponse
    {
        return redirect()->route('referrals.index', ['scope' => 'outgoing']);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Referral::class);

        $user = $request->user();

        return view('referrals.create', [
            'patients' => Patient::query()
                ->when(! $user->isSuperAdmin(), fn ($q) => $q->where(function ($inner) use ($user) {
                    $inner->where('current_facility_id', $user->facility_id)
                        ->orWhere('registered_facility_id', $user->facility_id);
                }))
                ->orderBy('surname')
                ->get(),
            'facilities' => Facility::query()->where('is_active', true)->where('id', '!=', $user->facility_id)->orderBy('name')->get(),
            'selectedPatient' => $request->patient_id ? Patient::query()->find($request->patient_id) : null,
        ]);
    }

    public function store(StoreReferralRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $submit = $request->boolean('submit');
        $referral = $this->referrals->create($data, $request->user(), $submit);

        return redirect()
            ->route('referrals.show', $referral)
            ->with('success', $submit ? 'Referral submitted.' : 'Draft saved.');
    }

    public function show(Referral $referral): View
    {
        $this->authorize('view', $referral);

        $referral->load([
            'patient',
            'referringFacility',
            'receivingFacility',
            'department',
            'createdBy',
            'documents',
            'statusHistories.changedBy',
            'notes.user',
            'outcome',
        ]);

        return view('referrals.show', compact('referral'));
    }

    public function edit(Referral $referral): View
    {
        $this->authorize('update', $referral);

        return view('referrals.edit', [
            'referral' => $referral->load('patient'),
            'facilities' => Facility::query()->where('is_active', true)->where('id', '!=', $referral->referring_facility_id)->orderBy('name')->get(),
        ]);
    }

    public function update(StoreReferralRequest $request, Referral $referral): RedirectResponse
    {
        $this->authorize('update', $referral);
        $this->referrals->update($referral, $request->validated(), $request->user());

        return redirect()->route('referrals.show', $referral)->with('success', 'Referral updated.');
    }

    public function history(Referral $referral): View
    {
        $this->authorize('view', $referral);

        $referral->load(['statusHistories.changedBy', 'patient']);

        return view('referrals.history', compact('referral'));
    }

    public function submit(Referral $referral): RedirectResponse
    {
        $this->authorize('submit', $referral);
        $this->referrals->submit($referral, request()->user());

        return back()->with('success', 'Referral submitted.');
    }

    public function accept(AcceptReferralRequest $request, Referral $referral): RedirectResponse
    {
        $this->referrals->accept($referral, $request->user());

        return back()->with('success', 'Referral accepted.');
    }

    public function reject(RejectReferralRequest $request, Referral $referral): RedirectResponse
    {
        $this->referrals->reject($referral, $request->user(), $request->rejection_reason);

        return back()->with('success', 'Referral rejected.');
    }

    public function requestInfo(Request $request, Referral $referral): RedirectResponse
    {
        $this->authorize('accept', $referral);
        $request->validate(['more_info_request' => ['required', 'string']]);
        $this->referrals->requestMoreInfo($referral, $request->user(), $request->more_info_request);

        return back()->with('success', 'More information requested.');
    }

    public function advance(Request $request, Referral $referral): RedirectResponse
    {
        $this->authorize('accept', $referral);
        $request->validate(['status' => ['required', 'string']]);
        $this->referrals->advance($referral, ReferralStatus::from($request->status), $request->user());

        return back()->with('success', 'Referral status updated.');
    }
}
