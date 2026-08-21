@extends('layouts.app')

@section('title', $ward->name)
@section('heading', $ward->name)

@section('content')
<div class="mb-6 text-sm text-muted">
    Ward Manager: {{ $ward->manager?->displayName() ?? '—' }} · Department: {{ $ward->department?->name }}
</div>
<h3 class="mb-4 text-xl font-semibold">Bed Status</h3>
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Bed</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Patient</th></tr></thead>
        <tbody>
            @foreach ($ward->beds as $bed)
                <tr class="border-t border-line">
                    <td class="px-4 py-3 font-medium"><a href="{{ route('beds.show', $bed) }}" class="text-medical-800">{{ $bed->code }}</a></td>
                    <td class="px-4 py-3"><x-status-badge :status="$bed->status" /></td>
                    <td class="px-4 py-3">
                        @if ($bed->currentPatient)
                            <a href="{{ route('patients.show', $bed->currentPatient) }}">{{ $bed->currentPatient->fullName() }}</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
