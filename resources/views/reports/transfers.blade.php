@extends('layouts.app')

@section('title', 'Transfer reports')
@section('heading', 'Transfer Reports')

@section('content')
<form method="get" class="mb-4 flex flex-wrap gap-2">
    <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-lg border border-line px-3 py-2 text-sm">
    <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-lg border border-line px-3 py-2 text-sm">
    <button class="rounded-lg border border-line bg-white px-3 py-2 text-sm">Filter</button>
    <a href="{{ route('reports.transfers', array_merge(request()->query(), ['export' => 'csv'])) }}" class="rounded-lg bg-medical-900 px-3 py-2 text-sm text-white">Export CSV</a>
</form>
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Number</th><th class="px-4 py-3">Patient</th><th class="px-4 py-3">From</th><th class="px-4 py-3">To</th><th class="px-4 py-3">Status</th></tr></thead>
        <tbody>
            @foreach ($transfers as $transfer)
                <tr class="border-t border-line">
                    <td class="px-4 py-3">{{ $transfer->transfer_number }}</td>
                    <td class="px-4 py-3">{{ $transfer->patient?->fullName() }}</td>
                    <td class="px-4 py-3">{{ $transfer->fromWard?->name }}</td>
                    <td class="px-4 py-3">{{ $transfer->toWard?->name }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$transfer->status" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $transfers->links() }}</div>
@endsection
