@extends('layouts.app')

@section('title', 'Patient reports')
@section('heading', 'Patient Movement')

@section('content')
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Patient</th><th class="px-4 py-3">Location</th><th class="px-4 py-3">Status</th></tr></thead>
        <tbody>
            @foreach ($patients as $patient)
                <tr class="border-t border-line">
                    <td class="px-4 py-3">{{ $patient->patient_number }} · {{ $patient->fullName() }}</td>
                    <td class="px-4 py-3">{{ $patient->currentLocation() }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$patient->status" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $patients->links() }}</div>
@endsection
