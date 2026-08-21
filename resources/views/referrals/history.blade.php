@extends('layouts.app')

@section('title', 'Referral history')
@section('heading', $referral->referral_number.' history')

@section('content')
<div class="mx-auto max-w-2xl rounded-xl border border-line bg-white p-6 shadow-sm">
    @foreach ($referral->statusHistories as $history)
        <div class="border-b border-line py-3 last:border-0">
            <div class="text-sm font-medium">{{ $history->to_status->label() }}</div>
            <div class="text-xs text-muted">{{ $history->changed_at?->format('d M Y H:i') }} · {{ $history->changedBy?->displayName() }}</div>
            @if ($history->notes)<p class="mt-1 text-sm">{{ $history->notes }}</p>@endif
        </div>
    @endforeach
</div>
@endsection
