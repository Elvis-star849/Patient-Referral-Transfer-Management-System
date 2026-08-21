@extends('layouts.app')

@section('title', 'Reports')
@section('heading', 'Reports')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ([
        ['Referral Reports', 'reports.referrals'],
        ['Transfer Reports', 'reports.transfers'],
        ['Bed Occupancy', 'reports.beds'],
        ['Patient Movement', 'reports.patients'],
        ['Hospital Performance', 'reports.facilities'],
        ['Referral Response Times', 'reports.referrals'],
        ['Referral Outcomes', 'reports.referrals'],
    ] as [$label, $route])
        <a href="{{ route($route) }}" class="rounded-xl border border-line bg-white p-5 shadow-sm hover:border-medical-700">
            <div class="font-semibold">{{ $label }}</div>
            <div class="mt-1 text-sm text-muted">Open report</div>
        </a>
    @endforeach
</div>
@endsection
