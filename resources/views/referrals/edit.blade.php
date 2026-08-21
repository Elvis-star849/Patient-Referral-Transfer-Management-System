@extends('layouts.app')

@section('title', 'Edit referral')
@section('heading', 'Edit Referral')

@section('content')
<form method="POST" action="{{ route('referrals.update', $referral) }}" enctype="multipart/form-data" class="mx-auto max-w-3xl space-y-4 rounded-xl border border-line bg-white p-6 shadow-sm">
    @csrf
    @method('PUT')
    <input type="hidden" name="patient_id" value="{{ $referral->patient_id }}">
    <input type="hidden" name="receiving_facility_id" value="{{ $referral->receiving_facility_id }}">
    <input type="hidden" name="priority" value="{{ $referral->priority->value }}">
    <div>
        <label class="mb-1 block text-sm">Required Service</label>
        <input name="requested_service" value="{{ $referral->requested_service }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm">Reason</label>
        <textarea name="reason" required rows="3" class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ $referral->reason }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm">Clinical Summary</label>
        <textarea name="clinical_summary" rows="4" class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ $referral->clinical_summary }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm">Provisional Diagnosis</label>
        <input name="provisional_diagnosis" value="{{ $referral->provisional_diagnosis }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm">Add documents</label>
        <input type="file" name="documents[]" multiple class="text-sm">
    </div>
    <button class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Save</button>
</form>
@endsection
