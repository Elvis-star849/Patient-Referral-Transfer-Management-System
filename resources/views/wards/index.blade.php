@extends('layouts.app')

@section('title', 'Wards')
@section('heading', 'Wards')

@section('content')
<div class="mb-6 flex justify-end">
    @can('create', App\Models\Ward::class)
        <a href="{{ route('wards.create') }}" class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">+ New Ward</a>
    @endcan
</div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($wards as $ward)
        @php
            $total = $ward->beds->count();
            $occupied = $ward->beds->where('status', \App\Enums\BedStatus::Occupied)->count();
            $available = $ward->beds->where('status', \App\Enums\BedStatus::Available)->count();
            $occ = $total ? round(($occupied / $total) * 100, 1) : 0;
        @endphp
        <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
            <h3 class="text-lg font-semibold">{{ $ward->name }}</h3>
            <dl class="mt-4 space-y-1 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Beds</dt><dd>{{ $total }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Occupied</dt><dd>{{ $occupied }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Available</dt><dd>{{ $available }}</dd></div>
            </dl>
            <div class="mt-4 text-sm font-medium">Occupancy: {{ $occ }}%</div>
            <a href="{{ route('wards.show', $ward) }}" class="mt-4 inline-flex rounded-lg border border-line px-3 py-1.5 text-sm">View Ward</a>
        </div>
    @endforeach
</div>
@endsection
