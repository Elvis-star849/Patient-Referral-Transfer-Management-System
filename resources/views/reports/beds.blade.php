@extends('layouts.app')

@section('title', 'Bed occupancy')
@section('heading', 'Bed Occupancy')

@section('content')
<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Ward</th><th class="px-4 py-3">Beds</th><th class="px-4 py-3">Occupied</th><th class="px-4 py-3">Available</th><th class="px-4 py-3">Occupancy</th></tr></thead>
        <tbody>
            @foreach ($wards as $ward)
                @php $total = max($ward->beds->count(), 1); $occ = $ward->beds->where('status', \App\Enums\BedStatus::Occupied)->count(); @endphp
                <tr class="border-t border-line">
                    <td class="px-4 py-3">{{ $ward->name }}</td>
                    <td class="px-4 py-3">{{ $ward->beds->count() }}</td>
                    <td class="px-4 py-3">{{ $occ }}</td>
                    <td class="px-4 py-3">{{ $ward->beds->where('status', \App\Enums\BedStatus::Available)->count() }}</td>
                    <td class="px-4 py-3">{{ round(($occ / $total) * 100, 1) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
