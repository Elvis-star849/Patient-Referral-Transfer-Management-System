@extends('layouts.guest')

@section('title', 'Forgot password')

@section('content')
<div class="flex min-h-screen items-center justify-center px-6">
    <div class="w-full max-w-sm">
        <h1 class="text-2xl font-semibold">Forgot password</h1>
        <p class="mt-2 text-sm text-muted">Enter your email and we will send a reset link if the account exists.</p>
        <x-flash />
        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf
            <input type="email" name="email" required class="w-full rounded-lg border border-line px-3 py-2.5 text-sm" placeholder="Email">
            <button class="w-full rounded-lg bg-medical-900 py-2.5 text-sm font-semibold text-white">Send reset link</button>
        </form>
        <a href="{{ route('login') }}" class="mt-4 inline-block text-sm text-medical-800">Back to sign in</a>
    </div>
</div>
@endsection
