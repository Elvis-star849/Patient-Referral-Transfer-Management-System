@extends('layouts.app')

@section('title', 'Search')
@section('heading', 'Search')

@section('content')
<form method="get" class="mb-6">
    <input name="q" value="{{ $term }}" placeholder="Patient name, number, REF, TR, national ID, phone" class="w-full max-w-xl rounded-lg border border-line px-3 py-2 text-sm">
</form>
<div class="grid gap-6 lg:grid-cols-3">
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <h3 class="font-semibold">Patients</h3>
        @foreach ($patients as $patient)
            <a href="{{ route('patients.show', $patient) }}" class="mt-3 block text-sm">{{ $patient->patient_number }} · {{ $patient->fullName() }}</a>
        @endforeach
    </div>
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <h3 class="font-semibold">Referrals</h3>
        @foreach ($referrals as $referral)
            <a href="{{ route('referrals.show', $referral) }}" class="mt-3 block text-sm">{{ $referral->referral_number }} · {{ $referral->patient?->fullName() }}</a>
        @endforeach
    </div>
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <h3 class="font-semibold">Transfers</h3>
        @foreach ($transfers as $transfer)
            <a href="{{ route('transfers.show', $transfer) }}" class="mt-3 block text-sm">{{ $transfer->transfer_number }} · {{ $transfer->patient?->fullName() }}</a>
        @endforeach
    </div>
</div>
@endsection
