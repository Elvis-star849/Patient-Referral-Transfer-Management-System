@extends('layouts.app')

@section('title', $admission->admission_number)
@section('heading', $admission->admission_number)

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <div class="rounded-xl border border-line bg-white p-6 shadow-sm lg:col-span-2">
        <h3 class="text-xl font-semibold">{{ $admission->patient->fullName() }}</h3>
        <p class="text-sm text-muted">{{ $admission->patient->patient_number }}</p>
        <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-muted">Hospital</dt><dd>{{ $admission->facility->name }}</dd></div>
            <div><dt class="text-muted">Department</dt><dd>{{ $admission->department->name }}</dd></div>
            <div><dt class="text-muted">Ward / Bed</dt><dd>{{ $admission->ward->name }} / {{ $admission->bed?->code }}</dd></div>
            <div><dt class="text-muted">Type</dt><dd>{{ $admission->type->label() }}</dd></div>
            <div><dt class="text-muted">Status</dt><dd><x-status-badge :status="$admission->status" /></dd></div>
            <div><dt class="text-muted">Admitting doctor</dt><dd>{{ $admission->admittingDoctor?->displayName() ?? '—' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-muted">Reason</dt><dd>{{ $admission->reason }}</dd></div>
        </dl>
    </div>
    <div class="space-y-3">
        @can('discharge', $admission)
            @if ($admission->status === \App\Enums\AdmissionStatus::Active)
                <a href="{{ route('admissions.discharge', $admission) }}" class="block rounded-lg bg-medical-900 px-4 py-2 text-center text-sm font-semibold text-white">Discharge</a>
            @endif
        @endcan
        <a href="{{ route('patients.show', $admission->patient) }}" class="block rounded-lg border border-line bg-white px-4 py-2 text-center text-sm">Patient profile</a>
    </div>
</div>
@endsection
