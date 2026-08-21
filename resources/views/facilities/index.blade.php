@extends('layouts.app')

@section('title', 'Facilities')
@section('heading', 'Hospitals / Facilities')

@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ($facilities as $facility)
        <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
            <div class="font-semibold">{{ $facility->name }}</div>
            <div class="mt-1 text-sm text-muted">{{ $facility->code }} · {{ $facility->province }}</div>
            <div class="mt-3 text-sm">{{ $facility->departments_count }} departments · {{ $facility->wards_count }} wards</div>
        </div>
    @endforeach
</div>
@endsection
