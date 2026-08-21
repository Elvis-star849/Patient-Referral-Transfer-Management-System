@extends('layouts.app')

@section('title', 'Beds')
@section('heading', 'Beds')

@section('content')
<form method="get" class="mb-4 flex flex-wrap gap-2">
    <select name="ward_id" class="rounded-lg border border-line px-3 py-2 text-sm">
        <option value="">All wards</option>
        @foreach ($wards as $ward)
            <option value="{{ $ward->id }}" @selected(request('ward_id') == $ward->id)>{{ $ward->name }}</option>
        @endforeach
    </select>
    <select name="status" class="rounded-lg border border-line px-3 py-2 text-sm">
        <option value="">All statuses</option>
        @foreach (\App\Enums\BedStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
        @endforeach
    </select>
    <button class="rounded-lg border border-line bg-white px-3 py-2 text-sm">Filter</button>
</form>
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Bed</th><th class="px-4 py-3">Ward</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Patient</th></tr></thead>
        <tbody>
            @foreach ($beds as $bed)
                <tr class="border-t border-line">
                    <td class="px-4 py-3"><a class="font-medium text-medical-800" href="{{ route('beds.show', $bed) }}">{{ $bed->code }}</a></td>
                    <td class="px-4 py-3">{{ $bed->ward?->name }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$bed->status" /></td>
                    <td class="px-4 py-3">{{ $bed->currentPatient?->fullName() ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $beds->links() }}</div>
@endsection
