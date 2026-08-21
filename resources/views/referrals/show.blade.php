@extends('layouts.app')

@section('title', $referral->referral_number)

@section('content')
<div class="mb-6 flex flex-wrap items-start justify-between gap-3">
    <div>
        <div class="flex items-center gap-3">
            <h2 class="text-[28px] font-semibold tracking-tight">{{ $referral->referral_number }}</h2>
            <x-status-badge :status="$referral->priority" />
        </div>
        <a href="{{ route('patients.show', $referral->patient) }}" class="mt-2 block text-lg font-medium">{{ $referral->patient->fullName() }}</a>
        <div class="text-sm text-muted">Patient #{{ $referral->patient->patient_number }}</div>
    </div>
    <x-status-badge :status="$referral->status" />
</div>

<div class="mb-8 flex items-center gap-6 text-sm">
    <div class="font-semibold">{{ $referral->referringFacility->name }}</div>
    <div class="flex flex-col items-center text-muted">
        <span>↓</span>
    </div>
    <div class="font-semibold">{{ $referral->receivingFacility->name }}</div>
</div>

<div class="mb-8 rounded-xl border border-line bg-white p-5 shadow-sm">
    <div class="text-xs uppercase tracking-wide text-muted">Requested Service</div>
    <div class="mt-1 text-xl font-semibold">{{ $referral->requested_service }}</div>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="rounded-xl border border-line bg-white p-6 shadow-sm lg:col-span-2">
        <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-muted">Referral Progress</h3>
        <ol class="mt-6 space-y-5">
            @foreach (\App\Enums\ReferralStatus::workflow() as $step)
                @php
                    $history = $referral->statusHistories->firstWhere('to_status', $step);
                    $currentIndex = array_search($referral->status, \App\Enums\ReferralStatus::workflow(), true);
                    $stepIndex = array_search($step, \App\Enums\ReferralStatus::workflow(), true);
                    $complete = $currentIndex !== false && $stepIndex !== false && $currentIndex >= $stepIndex;
                    $stamp = $referral->timestampFor($step) ?? $history?->changed_at;
                @endphp
                <li class="flex gap-4">
                    <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs {{ $complete ? 'bg-clinical text-white' : 'bg-slate-100 text-muted' }}">
                        {{ $complete ? '✓' : '○' }}
                    </div>
                    <div>
                        <div class="font-medium {{ $complete ? 'text-ink' : 'text-muted' }}">{{ $step->label() }}</div>
                        @if ($stamp)
                            <div class="text-xs text-muted">{{ $stamp->format('d M H:i') }}</div>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>

        @if ($referral->clinical_summary || $referral->reason)
            <div class="mt-8 border-t border-line pt-5 text-sm">
                <h4 class="font-semibold">Clinical details</h4>
                <p class="mt-2"><span class="text-muted">Reason:</span> {{ $referral->reason }}</p>
                @if ($referral->clinical_summary)<p class="mt-2"><span class="text-muted">Summary:</span> {{ $referral->clinical_summary }}</p>@endif
                @if ($referral->provisional_diagnosis)<p class="mt-2"><span class="text-muted">Provisional diagnosis:</span> {{ $referral->provisional_diagnosis }}</p>@endif
            </div>
        @endif
    </div>

    <div class="space-y-4">
        <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
            <h3 class="font-semibold">Referral Information</h3>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Priority</dt><dd>{{ $referral->priority->label() }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Doctor</dt><dd>{{ $referral->createdBy?->displayName() }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Department</dt><dd>{{ $referral->requested_service }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Created</dt><dd>{{ $referral->created_at?->format('d M Y') }}</dd></div>
            </dl>
        </div>

        <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
            <h3 class="font-semibold">Documents</h3>
            <ul class="mt-3 space-y-2 text-sm">
                @forelse ($referral->documents as $document)
                    <li><a class="text-medical-800 hover:underline" href="{{ route('referral-documents.show', $document) }}">{{ $document->original_name }}</a></li>
                @empty
                    <li class="text-muted">No documents uploaded.</li>
                @endforelse
            </ul>
        </div>

        @can('submit', $referral)
            @if (in_array($referral->status, [\App\Enums\ReferralStatus::Draft, \App\Enums\ReferralStatus::MoreInformationRequired], true))
                <form method="POST" action="{{ route('referrals.submit', $referral) }}">@csrf<button class="w-full rounded-lg bg-medical-900 py-2 text-sm font-semibold text-white">Submit Referral</button></form>
                <a href="{{ route('referrals.edit', $referral) }}" class="block rounded-lg border border-line bg-white py-2 text-center text-sm">Edit</a>
            @endif
        @endcan

        @can('accept', $referral)
            @if (in_array($referral->status, [\App\Enums\ReferralStatus::Submitted, \App\Enums\ReferralStatus::UnderReview], true))
                <form method="POST" action="{{ route('referrals.accept', $referral) }}">@csrf<button class="w-full rounded-lg bg-success py-2 text-sm font-semibold text-white">Accept Referral</button></form>
                <form method="POST" action="{{ route('referrals.request-info', $referral) }}" class="rounded-xl border border-line bg-white p-4">
                    @csrf
                    <textarea name="more_info_request" required rows="3" class="w-full rounded-lg border border-line px-3 py-2 text-sm" placeholder="What information is needed?"></textarea>
                    <button class="mt-2 w-full rounded-lg border border-line py-2 text-sm">Request more information</button>
                </form>
                <form method="POST" action="{{ route('referrals.reject', $referral) }}" class="rounded-xl border border-line bg-white p-4">
                    @csrf
                    <textarea name="rejection_reason" required rows="3" class="w-full rounded-lg border border-line px-3 py-2 text-sm" placeholder="Rejection reason"></textarea>
                    <button class="mt-2 w-full rounded-lg bg-danger py-2 text-sm font-semibold text-white">Reject Referral</button>
                </form>
            @endif
            @if ($referral->status === \App\Enums\ReferralStatus::Accepted)
                <form method="POST" action="{{ route('referrals.advance', $referral) }}">@csrf<input type="hidden" name="status" value="scheduled"><button class="w-full rounded-lg bg-info py-2 text-sm font-semibold text-white">Mark scheduled</button></form>
            @endif
            @if ($referral->status === \App\Enums\ReferralStatus::Scheduled)
                <form method="POST" action="{{ route('referrals.advance', $referral) }}">@csrf<input type="hidden" name="status" value="arrived"><button class="w-full rounded-lg bg-clinical py-2 text-sm font-semibold text-white">Patient arrived</button></form>
            @endif
            @if ($referral->status === \App\Enums\ReferralStatus::Arrived)
                <form method="POST" action="{{ route('referrals.advance', $referral) }}">@csrf<input type="hidden" name="status" value="in_treatment"><button class="w-full rounded-lg bg-clinical py-2 text-sm font-semibold text-white">Start treatment</button></form>
            @endif
            @if ($referral->status === \App\Enums\ReferralStatus::InTreatment)
                <form method="POST" action="{{ route('referrals.advance', $referral) }}">@csrf<input type="hidden" name="status" value="completed"><button class="w-full rounded-lg bg-success py-2 text-sm font-semibold text-white">Complete</button></form>
            @endif
        @endcan
    </div>
</div>
@endsection
