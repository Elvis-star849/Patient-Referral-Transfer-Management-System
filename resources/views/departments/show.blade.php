@extends('layouts.app')

@section('title', $department->name)
@section('heading', $department->name)

@section('content')
<p class="mb-4 text-sm text-muted">{{ $department->facility->name }}</p>
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ($department->wards as $ward)
        <a href="{{ route('wards.show', $ward) }}" class="rounded-xl border border-line bg-white p-5 shadow-sm">
            <div class="font-semibold">{{ $ward->name }}</div>
            <div class="text-sm text-muted">{{ $ward->beds->count() }} beds</div>
        </a>
    @endforeach
</div>
@endsection
