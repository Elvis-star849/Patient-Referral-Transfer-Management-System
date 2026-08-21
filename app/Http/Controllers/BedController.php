<?php

namespace App\Http\Controllers;

use App\Enums\BedStatus;
use App\Models\Bed;
use App\Models\Ward;
use App\Services\BedService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BedController extends Controller
{
    public function __construct(protected BedService $beds) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Bed::class);

        $user = $request->user();

        $beds = Bed::query()
            ->with(['ward.department', 'currentPatient'])
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->whereHas('ward', fn ($w) => $w->where('facility_id', $user->facility_id)))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->ward_id, fn ($q, $id) => $q->where('ward_id', $id))
            ->orderBy('code')
            ->paginate(40)
            ->withQueryString();

        $wards = Ward::query()
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('facility_id', $user->facility_id))
            ->orderBy('name')
            ->get();

        return view('beds.index', compact('beds', 'wards'));
    }

    public function show(Bed $bed): View
    {
        $this->authorize('view', $bed);

        $bed->load(['ward.department', 'currentPatient']);

        return view('beds.show', compact('bed'));
    }

    public function updateStatus(Request $request, Bed $bed): RedirectResponse
    {
        $this->authorize('manage', $bed);

        $data = $request->validate([
            'status' => ['required', Rule::enum(BedStatus::class)],
            'notes' => ['nullable', 'string'],
        ]);

        $this->beds->changeStatus($bed, BedStatus::from($data['status']), $request->user(), $data['notes'] ?? null);

        return back()->with('success', 'Bed status updated.');
    }
}
