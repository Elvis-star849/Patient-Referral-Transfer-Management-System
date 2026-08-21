<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdmissionRequest;
use App\Models\Admission;
use App\Models\Department;
use App\Models\Patient;
use App\Models\User;
use App\Models\Ward;
use App\Services\AdmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function __construct(protected AdmissionService $admissions) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Admission::class);

        $user = $request->user();

        $admissions = Admission::query()
            ->with(['patient', 'ward', 'bed', 'admittingDoctor'])
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('facility_id', $user->facility_id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest('admitted_at')
            ->paginate(20)
            ->withQueryString();

        return view('admissions.index', compact('admissions'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Admission::class);

        $user = $request->user();
        $facilityId = $user->facility_id;

        return view('admissions.create', [
            'patients' => Patient::query()
                ->when($facilityId && ! $user->isSuperAdmin(), fn ($q) => $q->where('registered_facility_id', $facilityId))
                ->where('status', '!=', 'admitted')
                ->orderBy('surname')
                ->get(),
            'departments' => Department::query()->when($facilityId, fn ($q) => $q->where('facility_id', $facilityId))->orderBy('name')->get(),
            'wards' => Ward::query()->with(['beds' => fn ($q) => $q->where('status', 'available')])->when($facilityId, fn ($q) => $q->where('facility_id', $facilityId))->orderBy('name')->get(),
            'doctors' => User::query()->role('Doctor')->when($facilityId, fn ($q) => $q->where('facility_id', $facilityId))->orderBy('name')->get(),
            'selectedPatient' => $request->patient_id ? Patient::query()->find($request->patient_id) : null,
        ]);
    }

    public function store(StoreAdmissionRequest $request): RedirectResponse
    {
        $admission = $this->admissions->admit($request->validated(), $request->user());

        return redirect()
            ->route('admissions.show', $admission)
            ->with('success', 'Patient admitted as '.$admission->admission_number.'.');
    }

    public function show(Admission $admission): View
    {
        $this->authorize('view', $admission);

        $admission->load(['patient', 'facility', 'department', 'ward', 'bed', 'admittingDoctor']);

        return view('admissions.show', compact('admission'));
    }

    public function dischargeForm(Admission $admission): View
    {
        $this->authorize('discharge', $admission);

        return view('admissions.discharge', compact('admission'));
    }

    public function discharge(Request $request, Admission $admission): RedirectResponse
    {
        $this->authorize('discharge', $admission);

        $request->validate(['discharge_notes' => ['nullable', 'string']]);
        $this->admissions->discharge($admission, $request->user(), $request->discharge_notes);

        return redirect()
            ->route('admissions.show', $admission)
            ->with('success', 'Patient discharged.');
    }
}
