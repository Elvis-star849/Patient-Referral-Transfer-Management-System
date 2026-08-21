@extends('layouts.app')

@section('title', 'Users')
@section('heading', 'Users')

@section('content')
<div class="mb-6 flex justify-between">
    <form method="get"><input name="q" value="{{ request('q') }}" placeholder="Search" class="rounded-lg border border-line px-3 py-2 text-sm"></form>
    <a href="{{ route('admin.users.create') }}" class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">+ Add user</a>
</div>
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Hospital</th><th class="px-4 py-3"></th></tr></thead>
        <tbody>
            @foreach ($users as $user)
                <tr class="border-t border-line">
                    <td class="px-4 py-3">{{ $user->displayName() }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3">{{ $user->roles->pluck('name')->join(', ') }}</td>
                    <td class="px-4 py-3">{{ $user->facility?->name ?? '—' }}</td>
                    <td class="px-4 py-3"><a class="text-medical-800" href="{{ route('admin.users.edit', $user) }}">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
