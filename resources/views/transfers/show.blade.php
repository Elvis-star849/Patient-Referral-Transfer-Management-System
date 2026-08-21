@extends('layouts.app')

@section('title', $transfer->transfer_number)
@section('heading', 'TRANSFER '.$transfer->transfer_number)

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-xl border border-line bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="text-sm text-muted">Patient</div>
                    <a href="{{ route('patients.show', $transfer->patient) }}" class="text-xl font-semibold">{{ $transfer->patient->fullName() }}</a>
                </div>
                <x-status-badge :status="$transfer->priority" />
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-lg bg-surface p-4">
                    <div class="text-xs uppercase tracking-wide text-muted">From</div>
                    <div class="mt-1 font-semibold">{{ $transfer->fromWard->name }}</div>
                    <div class="text-sm text-muted">Bed {{ $transfer->fromBed?->code }}</div>
                </div>
                <div class="rounded-lg bg-surface p-4">
                    <div class="text-xs uppercase tracking-wide text-muted">To</div>
                    <div class="mt-1 font-semibold">{{ $transfer->toWard->name }}</div>
                    <div class="text-sm text-muted">{{ $transfer->toBed?->code ? 'Bed '.$transfer->toBed->code : 'Bed not assigned' }}</div>
                </div>
            </div>
            <div class="mt-4 text-sm"><span class="text-muted">Reason:</span> {{ $transfer->reason }}</div>
            @if ($transfer->handover)
                <div class="mt-6 border-t border-line pt-4">
                    <h3 class="font-semibold">Clinical Handover</h3>
                    <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                        @foreach ([
                            'Current condition' => $transfer->handover->current_condition,
                            'Observations' => $transfer->handover->important_observations,
                            'Medication / interventions' => $transfer->handover->medication_interventions,
                            'Special requirements' => $transfer->handover->special_requirements,
                            'Risks' => $transfer->handover->risks,
                            'Receiving instructions' => $transfer->handover->receiving_instructions,
                        ] as $label => $value)
                            <div>
                                <dt class="text-muted">{{ $label }}</dt>
                                <dd>{{ $value ?: '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endif
            <p class="mt-4 text-sm text-clinical">Available {{ $transfer->toWard->name }} beds: {{ $availableBeds->count() }}</p>
        </div>

        <div class="rounded-xl border border-line bg-white p-6 shadow-sm">
            <h3 class="font-semibold">Progress</h3>
            <ol class="mt-4 space-y-3">
                @foreach (\App\Enums\TransferStatus::workflow() as $step)
                    @php $done = array_search($transfer->status, \App\Enums\TransferStatus::workflow(), true) >= array_search($step, \App\Enums\TransferStatus::workflow(), true) && ! $transfer->status->isTerminal() || $transfer->status === $step || ($transfer->status === \App\Enums\TransferStatus::Completed && true); @endphp
                    <li class="flex items-center gap-3 text-sm">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full {{ $transfer->status === $step || ($step !== \App\Enums\TransferStatus::Completed && array_search($transfer->status, \App\Enums\TransferStatus::workflow(), true) > array_search($step, \App\Enums\TransferStatus::workflow(), true)) ? 'bg-clinical text-white' : 'bg-slate-100 text-muted' }}">
                            {{ $transfer->status === $step || array_search($transfer->status, \App\Enums\TransferStatus::workflow(), true) > array_search($step, \App\Enums\TransferStatus::workflow(), true) ? '✓' : '○' }}
                        </span>
                        {{ $step->label() }}
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    <div class="space-y-4">
        @can('accept', $transfer)
            @if (! $transfer->status->isTerminal() && ! in_array($transfer->status, [\App\Enums\TransferStatus::Accepted, \App\Enums\TransferStatus::ReadyForTransfer, \App\Enums\TransferStatus::InTransit, \App\Enums\TransferStatus::Arrived], true))
                <form method="POST" action="{{ route('transfers.accept', $transfer) }}" class="rounded-xl border border-line bg-white p-5 shadow-sm">
                    @csrf
                    <label class="mb-1 block text-sm">Assign bed</label>
                    <select name="bed_id" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                        <option value="">Auto-select available</option>
                        @foreach ($availableBeds as $bed)
                            <option value="{{ $bed->id }}">{{ $bed->code }}</option>
                        @endforeach
                    </select>
                    <button class="mt-3 w-full rounded-lg bg-success py-2 text-sm font-semibold text-white">Accept</button>
                </form>
                <form method="POST" action="{{ route('transfers.request-info', $transfer) }}" class="rounded-xl border border-line bg-white p-5 shadow-sm">
                    @csrf
                    <textarea name="info_request" required rows="3" class="w-full rounded-lg border border-line px-3 py-2 text-sm" placeholder="Request info"></textarea>
                    <button class="mt-3 w-full rounded-lg border border-line py-2 text-sm">Request Info</button>
                </form>
                <form method="POST" action="{{ route('transfers.decline', $transfer) }}" class="rounded-xl border border-line bg-white p-5 shadow-sm">
                    @csrf
                    <textarea name="decline_reason" required rows="3" class="w-full rounded-lg border border-line px-3 py-2 text-sm" placeholder="Decline reason"></textarea>
                    <button class="mt-3 w-full rounded-lg bg-danger py-2 text-sm font-semibold text-white">Decline</button>
                </form>
            @endif
        @endcan

        @can('complete', $transfer)
            @if ($transfer->status === \App\Enums\TransferStatus::Accepted)
                <form method="POST" action="{{ route('transfers.ready', $transfer) }}">@csrf<button class="w-full rounded-lg bg-info py-2 text-sm font-semibold text-white">Mark ready</button></form>
            @endif
            @if (in_array($transfer->status, [\App\Enums\TransferStatus::Accepted, \App\Enums\TransferStatus::ReadyForTransfer], true))
                <form method="POST" action="{{ route('transfers.transit', $transfer) }}">@csrf<button class="w-full rounded-lg bg-waiting py-2 text-sm font-semibold text-white">Mark in transit</button></form>
            @endif
            @if (in_array($transfer->status, [\App\Enums\TransferStatus::Accepted, \App\Enums\TransferStatus::ReadyForTransfer, \App\Enums\TransferStatus::InTransit, \App\Enums\TransferStatus::Arrived], true))
                <form method="POST" action="{{ route('transfers.complete', $transfer) }}">@csrf<button class="w-full rounded-lg bg-clinical py-2 text-sm font-semibold text-white">Complete transfer</button></form>
            @endif
        @endcan

        <a href="{{ route('transfers.history', $transfer) }}" class="block rounded-lg border border-line bg-white px-4 py-2 text-center text-sm">Status history</a>
    </div>
</div>
@endsection
