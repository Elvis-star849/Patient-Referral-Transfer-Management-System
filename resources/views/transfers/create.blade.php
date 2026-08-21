@extends('layouts.app')

@section('title', 'New Transfer')
@section('heading', 'New Patient Transfer')

@section('content')
<form method="POST" action="{{ route('transfers.store') }}" class="mx-auto max-w-3xl space-y-6 rounded-xl border border-line bg-white p-6 shadow-sm" x-data="{ patientId: '{{ old('patient_id', $selectedPatient?->id) }}' }">
    @csrf
    <div>
        <label class="mb-1 block text-sm">Patient</label>
        <select name="patient_id" required x-model="patientId" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            <option value="">Select admitted patient</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}">{{ $patient->fullName() }} — {{ $patient->patient_number }}</option>
            @endforeach
        </select>
    </div>

    @foreach ($patients as $patient)
        <div x-show="patientId == '{{ $patient->id }}'" class="rounded-lg bg-surface p-4 text-sm">
            <div class="text-muted">Current Location</div>
            <div class="font-medium">{{ $patient->currentWard?->name }} / Bed {{ $patient->currentBed?->code }}</div>
        </div>
    @endforeach

    <div>
        <label class="mb-1 block text-sm">Transfer To</label>
        <select name="to_ward_id" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            @foreach ($wards as $ward)
                <option value="{{ $ward->id }}">{{ $ward->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm">Reason</label>
        <textarea name="reason" required rows="3" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
    </div>
    <div>
        <div class="mb-2 text-sm">Priority</div>
        <div class="flex flex-wrap gap-4 text-sm">
            @foreach (\App\Enums\Priority::cases() as $priority)
                <label class="flex items-center gap-2">
                    <input type="radio" name="priority" value="{{ $priority->value }}" @checked($priority === \App\Enums\Priority::Routine)>
                    {{ $priority->label() }}
                </label>
            @endforeach
        </div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label class="mb-1 block text-sm">Current Condition</label>
            <textarea name="current_condition" rows="2" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="mb-1 block text-sm">Important Observations</label>
            <textarea name="important_observations" rows="2" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="mb-1 block text-sm">Medication / Interventions</label>
            <textarea name="medication_interventions" rows="2" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="mb-1 block text-sm">Special Requirements</label>
            <textarea name="special_requirements" rows="2" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="mb-1 block text-sm">Risks</label>
            <textarea name="risks" rows="2" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
        </div>
        <div class="sm:col-span-2">
            <label class="mb-1 block text-sm">Receiving Instructions</label>
            <textarea name="receiving_instructions" rows="2" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
        </div>
    </div>
    <div class="text-sm text-muted">Requested by {{ auth()->user()->displayName() }}</div>
    <div class="flex justify-end gap-2">
        <a href="{{ route('transfers.index') }}" class="rounded-lg border border-line px-4 py-2 text-sm">Cancel</a>
        <button class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Submit Transfer</button>
    </div>
</form>
@endsection
