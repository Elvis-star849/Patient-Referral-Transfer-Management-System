<?php

namespace App\Http\Controllers;

use App\Enums\AdmissionStatus;
use App\Enums\ReferralStatus;
use App\Models\Admission;
use App\Models\Referral;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(auth()->user()->can(\App\Support\Permissions::DASHBOARD_VIEW), 403);

        $user = auth()->user();
        $facilityId = $user->isSuperAdmin() ? null : $user->facility_id;

        $admitted = Admission::query()
            ->when($facilityId, fn ($q) => $q->where('facility_id', $facilityId))
            ->where('status', AdmissionStatus::Active)
            ->count();

        $referralsToday = Referral::query()
            ->when($facilityId, fn ($q) => $q->where(function ($inner) use ($facilityId) {
                $inner->where('referring_facility_id', $facilityId)
                    ->orWhere('receiving_facility_id', $facilityId);
            }))
            ->whereDate('created_at', today())
            ->count();

        $pendingReferrals = Referral::query()
            ->when($facilityId, fn ($q) => $q->where('receiving_facility_id', $facilityId))
            ->whereIn('status', [ReferralStatus::Submitted, ReferralStatus::UnderReview])
            ->count();

        $recentReferrals = Referral::query()
            ->with(['patient', 'referringFacility', 'receivingFacility'])
            ->when($facilityId, fn ($q) => $q->where(function ($inner) use ($facilityId) {
                $inner->where('referring_facility_id', $facilityId)
                    ->orWhere('receiving_facility_id', $facilityId);
            }))
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'admitted',
            'referralsToday',
            'pendingReferrals',
            'recentReferrals',
        ));
    }
}
