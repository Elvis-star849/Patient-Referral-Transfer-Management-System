@php $user = $user ?? null; @endphp
@extends('layouts.app')

@section('title', $user ? 'Edit user' : 'New user')
@section('heading', $user ? 'Edit User' : 'New User')

@section('content')
<form method="POST" action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" class="mx-auto max-w-xl space-y-4 rounded-xl border border-line bg-white p-6 shadow-sm">
    @csrf
    @if ($user) @method('PUT') @endif
    <input name="name" value="{{ old('name', $user?->name) }}" required placeholder="Full name" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    <input name="title" value="{{ old('title', $user?->title) }}" placeholder="Title (Dr, Sr)" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    <input type="email" name="email" value="{{ old('email', $user?->email) }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    <input name="phone" value="{{ old('phone', $user?->phone) }}" placeholder="Phone" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    <input type="password" name="password" placeholder="{{ $user ? 'Leave blank to keep password' : 'Password' }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    @if (auth()->user()->isSuperAdmin())
        <select name="facility_id" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            <option value="">No facility</option>
            @foreach ($facilities as $facility)
                <option value="{{ $facility->id }}" @selected(old('facility_id', $user?->facility_id) == $facility->id)>{{ $facility->name }}</option>
            @endforeach
        </select>
    @endif
    <select name="role" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        @foreach ($roles as $role)
            <option value="{{ $role->name }}" @selected(old('role', $user?->roles->first()?->name) === $role->name)>{{ $role->name }}</option>
        @endforeach
    </select>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user?->is_active ?? true))> Active</label>
    <button class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Save</button>
</form>
@endsection
