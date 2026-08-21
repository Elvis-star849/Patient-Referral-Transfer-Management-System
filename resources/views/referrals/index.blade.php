@extends('layouts.app')

@section('title', 'Referrals')
@section('heading', 'Referrals')

@section('content')
@php
    $tabs = [
        'all' => 'All',
        'incoming' => 'Incoming',
        'outgoing' => 'Outgoing',
    ];
@endphp

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex gap-1 rounded-lg border border-line bg-white p-1">
        @foreach ($tabs as $key => $label)
            <a
                href="{{ route('referrals.index', ['scope' => $key]) }}"
                class="rounded-md px-3 py-1.5 text-sm {{ ($scope ?? 'all') === $key ? 'bg-medical-900 text-white' : 'text-muted hover:text-ink' }}"
            >{{ $label }}</a>
        @endforeach
    </div>
    @can('create', App\Models\Referral::class)
        <a href="{{ route('referrals.create') }}" class="inline-flex items-center rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">+ New Referral</a>
    @endcan
</div>
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted">
            <tr>
                <th class="px-4 py-3">Number</th>
                <th class="px-4 py-3">Patient</th>
                <th class="px-4 py-3">Route</th>
                <th class="px-4 py-3">Service</th>
                <th class="px-4 py-3">Priority</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($referrals as $referral)
                <tr class="border-t border-line">
                    <td class="px-4 py-3"><a class="font-medium text-medical-800" href="{{ route('referrals.show', $referral) }}">{{ $referral->referral_number }}</a></td>
                    <td class="px-4 py-3">{{ $referral->patient?->fullName() }}</td>
                    <td class="px-4 py-3">{{ $referral->referringFacility?->name }} → {{ $referral->receivingFacility?->name }}</td>
                    <td class="px-4 py-3">{{ $referral->requested_service }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$referral->priority" /></td>
                    <td class="px-4 py-3"><x-status-badge :status="$referral->status" /></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-muted">No referrals.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $referrals->links() }}</div>
@endsection
