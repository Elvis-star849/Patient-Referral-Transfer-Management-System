@extends('layouts.app')

@section('title', $bed->code)
@section('heading', $bed->code)

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <div class="rounded-xl border border-line bg-white p-6 shadow-sm lg:col-span-2">
        <div class="text-sm text-muted">{{ $bed->ward?->name }} · {{ $bed->ward?->department?->name }}</div>
        <div class="mt-2"><x-status-badge :status="$bed->status" /></div>
        <p class="mt-4 text-sm">Current patient: {{ $bed->currentPatient?->fullName() ?? 'None' }}</p>
        <p class="mt-2 text-sm text-muted">{{ $bed->notes }}</p>
    </div>
    @can('manage', $bed)
        <form method="POST" action="{{ route('beds.status.update', $bed) }}" class="rounded-xl border border-line bg-white p-6 shadow-sm">
            @csrf
            <h3 class="font-semibold">Change status</h3>
            <p class="mt-1 text-xs text-muted">Beds are never deleted when temporarily unusable — change status instead.</p>
            <select name="status" class="mt-4 w-full rounded-lg border border-line px-3 py-2 text-sm">
                @foreach (\App\Enums\BedStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected($bed->status === $status)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <textarea name="notes" rows="3" class="mt-3 w-full rounded-lg border border-line px-3 py-2 text-sm" placeholder="Notes">{{ $bed->notes }}</textarea>
            <button class="mt-4 w-full rounded-lg bg-medical-900 py-2 text-sm font-semibold text-white">Update status</button>
        </form>
    @endcan
</div>
@endsection
