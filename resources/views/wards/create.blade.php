@extends('layouts.app')

@section('title', $ward->name ?? 'New ward')
@section('heading', isset($ward) ? 'Edit Ward' : 'New Ward')

@section('content')
<form method="POST" action="{{ isset($ward) ? route('wards.update', $ward) : route('wards.store') }}" class="mx-auto max-w-lg rounded-xl border border-line bg-white p-6 shadow-sm">
    @csrf
    @if (isset($ward)) @method('PUT') @endif
    <div class="space-y-4">
        <div>
            <label class="mb-1 block text-sm">Department</label>
            <select name="department_id" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id', $ward->department_id ?? null) == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm">Name</label>
            <input name="name" value="{{ old('name', $ward->name ?? '') }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-sm">Code</label>
            <input name="code" value="{{ old('code', $ward->code ?? '') }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        </div>
        <button class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Save</button>
    </div>
</form>
@endsection
