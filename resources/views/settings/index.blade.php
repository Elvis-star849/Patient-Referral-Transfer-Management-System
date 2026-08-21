@extends('layouts.app')

@section('title', 'Settings')
@section('heading', 'Settings')

@section('content')
<form method="POST" action="{{ route('settings.update') }}" class="mx-auto max-w-xl space-y-4 rounded-xl border border-line bg-white p-6 shadow-sm">
    @csrf
    <div>
        <label class="mb-1 block text-sm">Hospital details / display name</label>
        <input name="hospital_name" value="{{ $settings['hospital_name'] ?? '' }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm">Referral numbering format</label>
        <input name="referral_number_format" value="{{ $settings['referral_number_format'] ?? 'REF-'.now()->year.'-' }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm">Transfer numbering format</label>
        <input name="transfer_number_format" value="{{ $settings['transfer_number_format'] ?? 'TR-' }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm">Maximum upload size (KB)</label>
        <input type="number" name="max_upload_kb" value="{{ $settings['max_upload_kb'] ?? 10240 }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <div>
        <label class="mb-1 block text-sm">Session timeout (minutes)</label>
        <input type="number" name="session_timeout" value="{{ $settings['session_timeout'] ?? 120 }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
    </div>
    <button class="rounded-lg bg-medical-900 px-4 py-2 text-sm font-semibold text-white">Save settings</button>
</form>
@endsection
