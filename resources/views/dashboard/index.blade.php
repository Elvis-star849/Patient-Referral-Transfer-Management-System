@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
        $first = explode(' ', auth()->user()->name)[0];
    @endphp

    <div class="mb-8">
        <h2 class="text-[28px] font-semibold text-ink">{{ $greeting }}, {{ $first }}</h2>
        <p class="mt-1 text-sm text-muted">{{ now()->format('l, j F Y') }}</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Patients" hint="Admitted" :value="$admitted" />
        <x-stat-card label="Referrals" hint="Today" :value="$referralsToday" />
        <x-stat-card label="Pending" hint="Referrals" :value="$pendingReferrals" />
    </div>

    <div class="mt-8 rounded-xl border border-line bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <h3 class="text-xl font-semibold">Recent referrals</h3>
            <a href="{{ route('referrals.index') }}" class="text-sm font-medium text-medical-800">View all</a>
        </div>
        <div class="mt-4 space-y-3">
            @forelse ($recentReferrals as $referral)
                <a href="{{ route('referrals.show', $referral) }}" class="flex items-center justify-between rounded-lg px-2 py-2 hover:bg-surface">
                    <div>
                        <div class="font-medium text-medical-800">{{ $referral->referral_number }} · {{ $referral->patient?->fullName() }}</div>
                        <div class="text-xs text-muted">{{ $referral->referringFacility?->name }} → {{ $referral->receivingFacility?->name }} · {{ $referral->requested_service }}</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-status-badge :status="$referral->priority" />
                        <x-status-badge :status="$referral->status" />
                    </div>
                </a>
            @empty
                <p class="text-sm text-muted">No referrals yet.</p>
            @endforelse
        </div>
    </div>
@endsection
