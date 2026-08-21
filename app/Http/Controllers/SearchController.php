<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Referral;
use App\Models\WardTransfer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $term = trim((string) $request->q);
        $user = $request->user();

        $patients = collect();
        $referrals = collect();
        $transfers = collect();

        if ($term !== '') {
            $patients = Patient::query()
                ->search($term)
                ->when(! $user->isSuperAdmin(), fn ($q) => $q->where(function ($inner) use ($user) {
                    $inner->where('current_facility_id', $user->facility_id)
                        ->orWhere('registered_facility_id', $user->facility_id);
                }))
                ->limit(8)
                ->get();

            $referrals = Referral::query()
                ->with(['patient', 'referringFacility', 'receivingFacility'])
                ->where('referral_number', 'like', "%{$term}%")
                ->when(! $user->isSuperAdmin(), function ($q) use ($user) {
                    $q->where(function ($inner) use ($user) {
                        $inner->where('referring_facility_id', $user->facility_id)
                            ->orWhere('receiving_facility_id', $user->facility_id);
                    });
                })
                ->limit(8)
                ->get();

            $transfers = WardTransfer::query()
                ->with(['patient', 'fromWard', 'toWard'])
                ->where('transfer_number', 'like', "%{$term}%")
                ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('from_facility_id', $user->facility_id))
                ->limit(8)
                ->get();
        }

        return view('search.index', compact('term', 'patients', 'referrals', 'transfers'));
    }
}
