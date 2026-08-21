@extends('layouts.app')

@section('title', 'Patient movement')
@section('heading', 'Patient Movement')
@section('subheading', $patient->fullName().' · '.$patient->patient_number)

@section('content')
<div class="mx-auto max-w-2xl rounded-xl border border-line bg-white p-6 shadow-sm">
    @php
        $events = collect();
        foreach ($patient->admissions as $admission) {
            $events->push([
                'at' => $admission->admitted_at,
                'title' => $admission->ward?->name ?? 'Admission',
                'detail' => ($admission->bed?->code ? 'Bed '.$admission->bed->code : '').' · '.$admission->type->label(),
            ]);
        }
        foreach ($patient->transfers->where('status', \App\Enums\TransferStatus::Completed) as $transfer) {
            $events->push([
                'at' => $transfer->completed_at ?? $transfer->arrived_at,
                'title' => $transfer->toWard?->name,
                'detail' => $transfer->toBed?->code ? 'Bed '.$transfer->toBed->code : $transfer->transfer_number,
            ]);
        }
        $events = $events->sortBy('at');
    @endphp

    <ol class="relative border-l border-line pl-6">
        @forelse ($events as $event)
            <li class="mb-8 last:mb-0">
                <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full bg-medical-900"></div>
                <div class="text-xs text-muted">{{ optional($event['at'])->format('d M Y') }}</div>
                <div class="mt-1 font-semibold">{{ $event['title'] }}</div>
                <div class="text-sm text-muted">{{ $event['detail'] }}</div>
            </li>
        @empty
            <li class="text-sm text-muted">No movement history yet.</li>
        @endforelse
    </ol>
</div>
@endsection
