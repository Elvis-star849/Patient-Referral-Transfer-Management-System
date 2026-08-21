@extends('layouts.app')

@section('title', 'Incoming Referrals')
@section('heading', 'Incoming Referrals')

@section('content')
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted">
            <tr>
                <th class="px-4 py-3">Number</th>
                <th class="px-4 py-3">Patient</th>
                <th class="px-4 py-3">From</th>
                <th class="px-4 py-3">Priority</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($referrals as $referral)
                <tr class="border-t border-line">
                    <td class="px-4 py-3"><a class="font-medium text-medical-800" href="{{ route('referrals.show', $referral) }}">{{ $referral->referral_number }}</a></td>
                    <td class="px-4 py-3">{{ $referral->patient?->fullName() }}</td>
                    <td class="px-4 py-3">{{ $referral->referringFacility?->name }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$referral->priority" /></td>
                    <td class="px-4 py-3"><x-status-badge :status="$referral->status" /></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-muted">No incoming referrals.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $referrals->links() }}</div>
@endsection
