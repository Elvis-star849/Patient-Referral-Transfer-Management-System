@extends('layouts.app')

@section('title', 'Notifications')
@section('heading', 'Notifications')

@section('content')
<div class="mb-4 flex justify-end">
    <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="text-sm text-medical-800">Mark all as read</button></form>
</div>
<div class="space-y-3">
    @forelse ($notifications as $notification)
        @php
            $severity = $notification->data['severity'] ?? 'info';
            $dot = ['emergency' => 'bg-danger', 'urgent' => 'bg-waiting', 'green' => 'bg-success', 'amber' => 'bg-warning', 'info' => 'bg-info'][$severity] ?? 'bg-info';
        @endphp
        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
            @csrf
            <button class="flex w-full items-start gap-3 rounded-xl border border-line bg-white p-4 text-left shadow-sm {{ $notification->read_at ? 'opacity-70' : '' }}">
                <span class="mt-1 h-3 w-3 rounded-full {{ $dot }}"></span>
                <span>
                    <span class="block font-medium">{{ $notification->data['title'] ?? 'Notification' }}</span>
                    <span class="mt-1 block text-sm text-muted">{{ $notification->data['body'] ?? '' }}</span>
                    <span class="mt-1 block text-xs text-muted">{{ $notification->created_at->diffForHumans() }}</span>
                </span>
            </button>
        </form>
    @empty
        <p class="rounded-xl border border-line bg-white p-8 text-center text-sm text-muted">No notifications.</p>
    @endforelse
</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
