@extends('layouts.app')

@section('title', 'Incoming Transfers')
@section('heading', 'Incoming Transfers')

@section('content')
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted">
            <tr>
                <th class="px-4 py-3">Patient</th>
                <th class="px-4 py-3">From</th>
                <th class="px-4 py-3">Priority</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transfers as $transfer)
                <tr class="border-t border-line">
                    <td class="px-4 py-3">
                        <a class="font-medium text-medical-800" href="{{ route('transfers.show', $transfer) }}">{{ $transfer->patient?->fullName() }}</a>
                        <div class="text-xs text-muted">{{ $transfer->transfer_number }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $transfer->fromWard?->name }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$transfer->priority" /></td>
                    <td class="px-4 py-3"><x-status-badge :status="$transfer->status" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-muted">No incoming transfers.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $transfers->links() }}</div>
@endsection
