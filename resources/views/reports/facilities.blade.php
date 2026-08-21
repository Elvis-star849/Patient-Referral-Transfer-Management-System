@extends('layouts.app')

@section('title', 'Hospital performance')
@section('heading', 'Hospital Performance')

@section('content')
<div class="grid gap-4 sm:grid-cols-2">
    <x-stat-card label="Currently admitted" :value="$admitted" />
    <x-stat-card label="Available beds" :value="$availableBeds" />
</div>
@endsection
