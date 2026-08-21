@extends('layouts.app')

@section('title', 'New Referral')
@section('heading', 'New External Referral')

@section('content')
<form method="POST" action="{{ route('referrals.store') }}" enctype="multipart/form-data" class="mx-auto max-w-3xl space-y-5 rounded-xl border border-line bg-white p-6 shadow-sm">
    @csrf
    <div>
        <label class="mb-1 block text-sm">Patient</label>
        <select name="patient_id" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            <option value="">Search patient</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" @selected(old('patient_id', $selectedPatient?->id) == $patient->id)>{{ $patient->fullName() }} — {{ $patient->patient_number }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm">Referring Facility</label>
            <input value="{{ auth()->user()->facility?->name }}" disabled class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm">Receiving Facility</label>
            <select name="receiving_facility_id" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                <option value="">Select hospital</option>
                @foreach ($facilities as $facility)
                    <option value="{{ $facility->id }}">{{ $facility->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm">Required Service</label>
        <input name="requested_service" required class="w-full rounded-lg border border-line px-3 py-2 text-sm" placeholder="Cardiology">
    </div>
    <div>
        <div class="mb-2 text-sm">Priority</div>
        <div class="flex gap-4 text-sm">
            @foreach (\App\Enums\Priority::cases() as $priority)
                <label class="flex items-center gap-2"><input type="radio" name="priority" value="{{ $priority->value }}" @checked($priority === \App\Enums\Priority::Routine)> {{ $priority->label() }}</label>
            @endforeach
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm">Reason For Referral</label>
        <textarea name="reason" required rows="3" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm">Clinical Summary</label>
        <textarea name="clinical_summary" rows="4" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm">Provisional Diagnosis</label>
        <input name="provisional_diagnosis" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm">Documents</label>
        <input type="file" name="documents[]" multiple class="w-full text-sm">
    </div>
    <div class="flex justify-end gap-2">
        <button name="submit" value="0" class="rounded-lg border border-line bg-white px-4 py-2 text-sm">Save Draft</button>
        <button name="submit" value="1" class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Submit Referral</button>
    </div>
</form>
@endsection
