<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Services\PatientService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function __construct(protected PatientService $patients) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Patient::class);

        $user = $request->user();

        $patients = Patient::query()
            ->with(['currentWard', 'currentBed', 'currentFacility'])
            ->when(! $user->isSuperAdmin(), function ($query) use ($user) {
                $query->where(function ($inner) use ($user) {
                    $inner->where('current_facility_id', $user->facility_id)
                        ->orWhere('registered_facility_id', $user->facility_id);
                });
            })
            ->when($request->filter === 'admitted', fn ($q) => $q->where('status', 'admitted'))
            ->search($request->q)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function create(): View
    {
        $this->authorize('create', Patient::class);

        return view('patients.create');
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        $patient = $this->patients->create($request->validated(), $request->user());

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient '.$patient->patient_number.' registered.');
    }

    public function show(Patient $patient): View
    {
        $this->authorize('view', $patient);

        $patient->load([
            'currentFacility',
            'currentWard',
            'currentBed',
            'currentAdmission.admittingDoctor',
            'admissions.ward',
            'admissions.bed',
            'transfers.fromWard',
            'transfers.toWard',
            'referrals.referringFacility',
            'referrals.receivingFacility',
        ]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient): View
    {
        $this->authorize('update', $patient);

        return view('patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {
        $this->patients->update($patient, $request->validated(), $request->user());

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient record updated.');
    }

    public function history(Patient $patient): View
    {
        $this->authorize('view', $patient);

        $patient->load([
            'admissions.ward',
            'admissions.bed',
            'transfers.fromWard',
            'transfers.toWard',
            'transfers.fromBed',
            'transfers.toBed',
        ]);

        return view('patients.history', compact('patient'));
    }
}
