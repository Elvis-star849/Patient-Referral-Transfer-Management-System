<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WardController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Ward::class);

        $user = $request->user();

        $wards = Ward::query()
            ->with(['department', 'manager', 'beds.currentPatient'])
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('facility_id', $user->facility_id))
            ->orderBy('name')
            ->get();

        return view('wards.index', compact('wards'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Ward::class);

        return view('wards.create', [
            'departments' => Department::query()
                ->when(! $request->user()->isSuperAdmin(), fn ($q) => $q->where('facility_id', $request->user()->facility_id))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Ward::class);

        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:20'],
        ]);

        $department = Department::query()->findOrFail($data['department_id']);

        $ward = Ward::query()->create([
            ...$data,
            'facility_id' => $department->facility_id,
        ]);

        return redirect()->route('wards.show', $ward)->with('success', 'Ward created.');
    }

    public function show(Ward $ward): View
    {
        $this->authorize('view', $ward);

        $ward->load(['department', 'manager', 'beds.currentPatient']);

        return view('wards.show', compact('ward'));
    }

    public function edit(Ward $ward): View
    {
        $this->authorize('update', $ward);

        return view('wards.edit', [
            'ward' => $ward,
            'departments' => Department::query()->where('facility_id', $ward->facility_id)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Ward $ward): RedirectResponse
    {
        $this->authorize('update', $ward);

        $ward->update($request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:20'],
        ]));

        return redirect()->route('wards.show', $ward)->with('success', 'Ward updated.');
    }
}
