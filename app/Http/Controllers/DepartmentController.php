<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can(\App\Support\Permissions::DEPARTMENT_VIEW), 403);

        $user = $request->user();

        $departments = Department::query()
            ->with(['facility', 'wards.beds'])
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('facility_id', $user->facility_id))
            ->orderBy('name')
            ->get();

        return view('departments.index', compact('departments'));
    }

    public function show(Department $department): View
    {
        abort_unless(request()->user()->can(\App\Support\Permissions::DEPARTMENT_VIEW), 403);

        $department->load(['facility', 'wards.beds']);

        return view('departments.show', compact('department'));
    }
}
