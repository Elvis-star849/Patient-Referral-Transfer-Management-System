@extends('layouts.app')

@section('title', 'Audit logs')
@section('heading', 'Audit Logs')

@section('content')
<form method="get" class="mb-4"><input name="q" value="{{ request('q') }}" placeholder="Search" class="rounded-lg border border-line px-3 py-2 text-sm"></form>
<div class="space-y-3">
    @foreach ($logs as $log)
        <div class="rounded-xl border border-line bg-white p-4 shadow-sm">
            <div class="text-xs text-muted">{{ $log->created_at?->format('d M H:i') }}</div>
            <div class="mt-1 text-sm">{{ $log->description }}</div>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $logs->links() }}</div>
<p class="mt-4 text-xs text-muted">Audit logs cannot be edited.</p>
@endsection
