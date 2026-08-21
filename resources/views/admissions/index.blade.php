@extends('layouts.app')

@section('title', 'Admissions')
@section('heading', 'Admissions')

@section('content')
<div class="mb-6 flex justify-end">
    @can('create', App\Models\Admission::class)
        <a href="{{ route('admissions.create') }}" class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">+ New Admission</a>
    @endcan
</div>
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted">
            <tr>
                <th class="px-4 py-3">Number</th>
                <th class="px-4 py-3">Patient</th>
                <th class="px-4 py-3">Ward / Bed</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Admitted</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($admissions as $admission)
                <tr class="border-t border-line">
                    <td class="px-4 py-3"><a class="font-medium text-medical-800" href="{{ route('admissions.show', $admission) }}">{{ $admission->admission_number }}</a></td>
                    <td class="px-4 py-3">{{ $admission->patient?->fullName() }}</td>
                    <td class="px-4 py-3">{{ $admission->ward?->name }} / {{ $admission->bed?->code }}</td>
                    <td class="px-4 py-3">{{ $admission->type->label() }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$admission->status" /></td>
                    <td class="px-4 py-3">{{ $admission->admitted_at?->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-muted">No admissions.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $admissions->links() }}</div>
@endsection
