@extends('layouts.app')

@section('title', 'Discharge')
@section('heading', 'Discharge Patient')

@section('content')
<form method="POST" action="{{ route('admissions.discharge.store', $admission) }}" class="mx-auto max-w-xl rounded-xl border border-line bg-white p-6 shadow-sm">
    @csrf
    <p class="text-sm text-muted">Discharging {{ $admission->patient->fullName() }} from {{ $admission->ward->name }}.</p>
    <textarea name="discharge_notes" rows="5" class="mt-4 w-full rounded-lg border border-line px-3 py-2 text-sm" placeholder="Discharge notes"></textarea>
    <div class="mt-4 flex justify-end gap-2">
        <a href="{{ route('admissions.show', $admission) }}" class="rounded-lg border border-line px-4 py-2 text-sm">Cancel</a>
        <button class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Confirm discharge</button>
    </div>
</form>
@endsection
