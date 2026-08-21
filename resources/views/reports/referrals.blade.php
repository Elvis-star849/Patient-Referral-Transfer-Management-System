@extends('layouts.app')

@section('title', 'Referral reports')
@section('heading', 'Referral Reports')

@section('content')
<form method="get" class="mb-4 flex flex-wrap gap-2">
    <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-lg border border-line px-3 py-2 text-sm">
    <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-lg border border-line px-3 py-2 text-sm">
    <select name="status" class="rounded-lg border border-line px-3 py-2 text-sm">
        <option value="">All statuses</option>
        @foreach (\App\Enums\ReferralStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
        @endforeach
    </select>
    <select name="priority" class="rounded-lg border border-line px-3 py-2 text-sm">
        <option value="">All priorities</option>
        @foreach (\App\Enums\Priority::cases() as $priority)
            <option value="{{ $priority->value }}" @selected(request('priority') === $priority->value)>{{ $priority->label() }}</option>
        @endforeach
    </select>
    <button class="rounded-lg border border-line bg-white px-3 py-2 text-sm">Filter</button>
    <a href="{{ route('reports.referrals', array_merge(request()->query(), ['export' => 'csv'])) }}" class="rounded-lg bg-medical-900 px-3 py-2 text-sm text-white">Export CSV</a>
</form>
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Number</th><th class="px-4 py-3">Patient</th><th class="px-4 py-3">From</th><th class="px-4 py-3">To</th><th class="px-4 py-3">Status</th></tr></thead>
        <tbody>
            @foreach ($referrals as $referral)
                <tr class="border-t border-line">
                    <td class="px-4 py-3">{{ $referral->referral_number }}</td>
                    <td class="px-4 py-3">{{ $referral->patient?->fullName() }}</td>
                    <td class="px-4 py-3">{{ $referral->referringFacility?->name }}</td>
                    <td class="px-4 py-3">{{ $referral->receivingFacility?->name }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$referral->status" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $referrals->links() }}</div>
@endsection
