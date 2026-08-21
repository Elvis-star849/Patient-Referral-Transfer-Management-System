@extends('layouts.app')

@section('title', $patient->patient_number)
@section('heading', 'Patient Profile')

@section('content')
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <div class="text-sm text-muted">Patient Number: <span class="font-medium text-ink">{{ $patient->patient_number }}</span></div>
        <h2 class="mt-1 text-[28px] font-semibold">{{ $patient->fullName() }}</h2>
        <div class="mt-2 space-y-1 text-sm text-muted">
            <div>DOB: {{ $patient->date_of_birth->format('d/m/Y') }} · {{ $patient->age() }} years</div>
            <div>Sex: {{ $patient->sex->label() }}</div>
            <div>Phone: {{ $patient->phone ?: '—' }}</div>
            <div>National ID: {{ $patient->national_id ?: '—' }}</div>
        </div>
    </div>
    <div class="flex flex-wrap gap-2">
        @can('create', App\Models\Referral::class)
            <a href="{{ route('referrals.create', ['patient_id' => $patient->id]) }}" class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">New Referral</a>
        @endcan
        @can('update', $patient)
            <a href="{{ route('patients.edit', $patient) }}" class="rounded-lg border border-line bg-white px-4 py-2 text-sm">Edit</a>
        @endcan
    </div>
</div>

<div class="mb-6 rounded-xl border border-line bg-white p-5 shadow-sm">
    <h3 class="text-sm font-semibold uppercase tracking-wide text-muted">Current Status</h3>
    <div class="mt-3 grid gap-3 sm:grid-cols-4">
        <div><div class="text-xs text-muted">Status</div><div class="mt-1"><x-status-badge :status="$patient->status" /></div></div>
        <div><div class="text-xs text-muted">Hospital</div><div class="font-medium">{{ $patient->currentFacility?->name ?? '—' }}</div></div>
        <div><div class="text-xs text-muted">Ward</div><div class="font-medium">{{ $patient->currentWard?->name ?? '—' }}</div></div>
        <div><div class="text-xs text-muted">Bed</div><div class="font-medium">{{ $patient->currentBed?->code ?? '—' }}</div></div>
    </div>
</div>

<div x-data="{ tab: '{{ request('tab', 'overview') }}' }">
    <div class="mb-4 flex gap-1 overflow-x-auto border-b border-line">
        @foreach (['overview' => 'Overview', 'admissions' => 'Admissions', 'referrals' => 'Referrals'] as $key => $label)
            <button type="button" @click="tab = '{{ $key }}'" class="whitespace-nowrap px-4 py-2 text-sm" :class="tab === '{{ $key }}' ? 'border-b-2 border-medical-900 font-semibold text-medical-900' : 'text-muted'">{{ $label }}</button>
        @endforeach
    </div>

    <div x-show="tab === 'overview'" class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <h3 class="font-semibold">Contact & emergency</h3>
        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-muted">Address</dt><dd>{{ $patient->address ?: '—' }}</dd></div>
            <div><dt class="text-muted">Province / District</dt><dd>{{ $patient->province }} {{ $patient->district }}</dd></div>
            <div><dt class="text-muted">Emergency contact</dt><dd>{{ $patient->emergency_contact_name ?: '—' }} ({{ $patient->emergency_contact_relationship }}) {{ $patient->emergency_contact_phone }}</dd></div>
        </dl>
        <div class="mt-6">
            <a href="{{ route('patients.history', $patient) }}" class="text-sm font-medium text-medical-800">View patient movement timeline →</a>
        </div>
    </div>

    <div x-show="tab === 'admissions'" x-cloak class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Number</th><th class="px-4 py-3">Ward / Bed</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Status</th></tr></thead>
            <tbody>
                @foreach ($patient->admissions as $admission)
                    <tr class="border-t border-line">
                        <td class="px-4 py-3"><a class="text-medical-800" href="{{ route('admissions.show', $admission) }}">{{ $admission->admission_number }}</a></td>
                        <td class="px-4 py-3">{{ $admission->ward?->name }} / {{ $admission->bed?->code }}</td>
                        <td class="px-4 py-3">{{ $admission->type->label() }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$admission->status" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div x-show="tab === 'referrals'" x-cloak class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Number</th><th class="px-4 py-3">Route</th><th class="px-4 py-3">Status</th></tr></thead>
            <tbody>
                @foreach ($patient->referrals as $referral)
                    <tr class="border-t border-line">
                        <td class="px-4 py-3"><a class="text-medical-800" href="{{ route('referrals.show', $referral) }}">{{ $referral->referral_number }}</a></td>
                        <td class="px-4 py-3">{{ $referral->referringFacility?->name }} → {{ $referral->receivingFacility?->name }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$referral->status" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
