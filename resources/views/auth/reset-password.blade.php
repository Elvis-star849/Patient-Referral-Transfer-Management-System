@extends('layouts.guest')

@section('title', 'Reset password')

@section('content')
<div class="flex min-h-screen items-center justify-center px-6">
    <div class="w-full max-w-sm">
        <h1 class="text-2xl font-semibold">Reset password</h1>
        <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="email" name="email" value="{{ $email }}" required class="w-full rounded-lg border border-line px-3 py-2.5 text-sm">
            <input type="password" name="password" required placeholder="New password" class="w-full rounded-lg border border-line px-3 py-2.5 text-sm">
            <input type="password" name="password_confirmation" required placeholder="Confirm password" class="w-full rounded-lg border border-line px-3 py-2.5 text-sm">
            <button class="w-full rounded-lg bg-medical-900 py-2.5 text-sm font-semibold text-white">Reset password</button>
        </form>
    </div>
</div>
@endsection
