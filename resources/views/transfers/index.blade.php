@extends('layouts.app')

@section('title', $title ?? 'Transfers')
@section('heading', $title ?? 'Transfers')

@section('content')
<div class="mb-6 flex justify-end">
    @can('create', App\Models\WardTransfer::class)
        <a href="{{ route('transfers.create') }}" class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">+ New Transfer</a>
    @endcan
</div>
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted">
            <tr>
                <th class="px-4 py-3">Number</th>
                <th class="px-4 py-3">Patient</th>
                <th class="px-4 py-3">From</th>
                <th class="px-4 py-3">To</th>
                <th class="px-4 py-3">Priority</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transfers as $transfer)
                <tr class="border-t border-line">
                    <td class="px-4 py-3"><a class="font-medium text-medical-800" href="{{ route('transfers.show', $transfer) }}">{{ $transfer->transfer_number }}</a></td>
                    <td class="px-4 py-3">{{ $transfer->patient?->fullName() }}</td>
                    <td class="px-4 py-3">{{ $transfer->fromWard?->name }}</td>
                    <td class="px-4 py-3">{{ $transfer->toWard?->name }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$transfer->priority" /></td>
                    <td class="px-4 py-3"><x-status-badge :status="$transfer->status" /></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-muted">No transfers.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $transfers->links() }}</div>
@endsection
