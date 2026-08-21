@extends('layouts.app')

@section('title', 'Patients')
@section('heading', 'Patients')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <form method="get" class="flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search" class="w-64 rounded-lg border border-line px-3 py-2 text-sm">
        <button class="rounded-lg border border-line bg-white px-3 py-2 text-sm">Search</button>
    </form>
    @can('create', App\Models\Patient::class)
        <a href="{{ route('patients.create') }}" class="inline-flex items-center rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">+ Register Patient</a>
    @endcan
</div>

<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted">
            <tr>
                <th class="px-4 py-3 font-medium">Patient No</th>
                <th class="px-4 py-3 font-medium">Name</th>
                <th class="px-4 py-3 font-medium">Sex</th>
                <th class="px-4 py-3 font-medium">Age</th>
                <th class="px-4 py-3 font-medium">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($patients as $patient)
                <tr class="border-t border-line hover:bg-surface/80">
                    <td class="px-4 py-3 font-medium text-medical-800">
                        <a href="{{ route('patients.show', $patient) }}">{{ $patient->patient_number }}</a>
                    </td>
                    <td class="px-4 py-3">{{ $patient->fullName() }}</td>
                    <td class="px-4 py-3">{{ $patient->sex->label() }}</td>
                    <td class="px-4 py-3">{{ $patient->age() }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$patient->status" /></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-muted">No patients found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $patients->links() }}</div>
@endsection
