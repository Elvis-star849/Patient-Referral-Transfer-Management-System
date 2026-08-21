@extends('layouts.app')

@section('title', 'Admit patient')
@section('heading', 'New Admission')

@section('content')
<form method="POST" action="{{ route('admissions.store') }}" class="mx-auto max-w-3xl space-y-6 rounded-xl border border-line bg-white p-6 shadow-sm" x-data="{ wardId: '{{ old('ward_id') }}' }">
    @csrf
    <div>
        <label class="mb-1 block text-sm">Patient</label>
        <select name="patient_id" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            <option value="">Select patient</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" @selected(old('patient_id', $selectedPatient?->id) == $patient->id)>{{ $patient->fullName() }} — {{ $patient->patient_number }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm">Department</label>
            <select name="department_id" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm">Ward</label>
            <select name="ward_id" required x-model="wardId" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                <option value="">Select ward</option>
                @foreach ($wards as $ward)
                    <option value="{{ $ward->id }}">{{ $ward->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm">Bed</label>
            <select name="bed_id" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                @foreach ($wards as $ward)
                    @foreach ($ward->beds as $bed)
                        <option value="{{ $bed->id }}" x-show="wardId == '{{ $ward->id }}'">{{ $bed->code }}</option>
                    @endforeach
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm">Admission Type</label>
            <select name="type" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                @foreach (\App\Enums\AdmissionType::cases() as $type)
                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm">Admission Date</label>
            <input type="datetime-local" name="admitted_at" value="{{ old('admitted_at', now()->format('Y-m-d\TH:i')) }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm">Admitting Doctor</label>
            <select name="admitting_doctor_id" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                <option value="">Select</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}">{{ $doctor->displayName() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm">Reason for Admission</label>
        <input name="reason" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm">Initial Notes</label>
        <textarea name="initial_notes" rows="4" class="w-full rounded-lg border border-line px-3 py-2 text-sm"></textarea>
    </div>
    <div class="flex justify-end">
        <button class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Admit patient</button>
    </div>
</form>
@endsection
