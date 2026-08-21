@php
    $patient = $patient ?? null;
    $action = $patient ? route('patients.update', $patient) : route('patients.store');
@endphp

@extends('layouts.app')

@section('title', $patient ? 'Edit patient' : 'Register patient')
@section('heading', $patient ? 'Edit Patient' : 'Register Patient')

@section('content')
<form method="POST" action="{{ $action }}" class="mx-auto max-w-4xl space-y-6">
    @csrf
    @if ($patient) @method('PUT') @endif

    <section class="rounded-xl border border-line bg-white p-6 shadow-sm">
        <h3 class="text-xl font-semibold">Personal Information</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm">First Name</label>
                <input name="first_name" value="{{ old('first_name', $patient?->first_name) }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Middle Name</label>
                <input name="middle_name" value="{{ old('middle_name', $patient?->middle_name) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Surname</label>
                <input name="surname" value="{{ old('surname', $patient?->surname) }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $patient?->date_of_birth?->format('Y-m-d')) }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Sex</label>
                <select name="sex" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                    @foreach (\App\Enums\Sex::cases() as $sex)
                        <option value="{{ $sex->value }}" @selected(old('sex', $patient?->sex?->value) === $sex->value)>{{ $sex->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm">National ID</label>
                <input name="national_id" value="{{ old('national_id', $patient?->national_id) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Marital Status</label>
                <select name="marital_status" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                    <option value="">Select</option>
                    @foreach (\App\Enums\MaritalStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('marital_status', $patient?->marital_status) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-line bg-white p-6 shadow-sm">
        <h3 class="text-xl font-semibold">Contact</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm">Phone Number</label>
                <input name="phone" value="{{ old('phone', $patient?->phone) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Alternative Phone</label>
                <input name="alternative_phone" value="{{ old('alternative_phone', $patient?->alternative_phone) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Email</label>
                <input type="email" name="email" value="{{ old('email', $patient?->email) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-sm">Address</label>
                <input name="address" value="{{ old('address', $patient?->address) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Province</label>
                <input name="province" value="{{ old('province', $patient?->province) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">District</label>
                <input name="district" value="{{ old('district', $patient?->district) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-line bg-white p-6 shadow-sm">
        <h3 class="text-xl font-semibold">Emergency Contact</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm">Name</label>
                <input name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient?->emergency_contact_name) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Relationship</label>
                <input name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $patient?->emergency_contact_relationship) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm">Phone</label>
                <input name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $patient?->emergency_contact_phone) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
        </div>
    </section>

    <div class="flex justify-end gap-3">
        <a href="{{ $patient ? route('patients.show', $patient) : route('patients.index') }}" class="rounded-lg border border-line bg-white px-4 py-2 text-sm">Cancel</a>
        <button class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">{{ $patient ? 'Save changes' : 'Register patient' }}</button>
    </div>
</form>
@endsection
