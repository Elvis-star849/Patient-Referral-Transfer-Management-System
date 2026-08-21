@extends('layouts.app')

@section('title', 'Roles')
@section('heading', 'Roles & Permissions')

@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ($roles as $role)
        <a href="{{ route('admin.roles.edit', $role) }}" class="rounded-xl border border-line bg-white p-5 shadow-sm">
            <div class="font-semibold">{{ $role->name }}</div>
            <div class="mt-1 text-sm text-muted">{{ $role->permissions->count() }} permissions</div>
        </a>
    @endforeach
</div>
@endsection
