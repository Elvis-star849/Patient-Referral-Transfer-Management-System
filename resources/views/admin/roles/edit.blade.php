@extends('layouts.app')

@section('title', $role->name)
@section('heading', $role->name)

@section('content')
<form method="POST" action="{{ route('admin.roles.update', $role) }}" class="rounded-xl border border-line bg-white p-6 shadow-sm">
    @csrf
    @method('PUT')
    @foreach ($grouped as $group => $permissions)
        <h3 class="mt-6 first:mt-0 text-sm font-semibold uppercase tracking-wide text-muted">{{ $group }}</h3>
        <div class="mt-2 grid gap-2 sm:grid-cols-2">
            @foreach ($permissions as $permission)
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="permissions[]" value="{{ $permission }}" @checked($role->hasPermissionTo($permission))>
                    {{ $permission }}
                </label>
            @endforeach
        </div>
    @endforeach
    <button class="mt-6 rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Save permissions</button>
</form>
@endsection
