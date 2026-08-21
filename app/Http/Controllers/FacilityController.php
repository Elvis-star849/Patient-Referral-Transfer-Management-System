<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        abort_unless(request()->user()->can(\App\Support\Permissions::FACILITY_VIEW), 403);

        $facilities = Facility::query()->withCount(['departments', 'wards', 'users'])->orderBy('name')->get();

        return view('facilities.index', compact('facilities'));
    }
}
