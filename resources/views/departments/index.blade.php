@extends('layouts.app')

@section('title', 'Departments')
@section('heading', 'Departments')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($departments as $department)
        <a href="{{ route('departments.show', $department) }}" class="rounded-xl border border-line bg-white p-5 shadow-sm">
            <div class="font-semibold">{{ $department->name }}</div>
            <div class="mt-1 text-sm text-muted">{{ $department->wards->count() }} wards</div>
        </a>
    @endforeach
</div>
@endsection
