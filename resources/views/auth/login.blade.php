@extends('layouts.guest')

@section('title', 'Welcome Back')

@section('content')
<div class="grid min-h-screen lg:grid-cols-2" x-data="{ email: '{{ old('email') }}', password: '' }">
    <div class="hidden flex-col justify-between bg-medical-900 p-12 text-white lg:flex">
        <div>
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-2xl font-bold">+</div>
                <div>
                    <div class="text-2xl font-semibold">PRTMS</div>
                    <div class="text-sm text-sky-100/70">Patient Referral & Transfer Management</div>
                </div>
            </div>
        </div>

        <div class="flex flex-1 items-center justify-center">
            <svg viewBox="0 0 420 280" class="w-full max-w-md text-sky-100/90" fill="none" aria-hidden="true">
                <rect x="70" y="80" width="280" height="150" rx="12" fill="currentColor" opacity="0.12"/>
                <rect x="110" y="40" width="200" height="190" rx="10" fill="currentColor" opacity="0.18"/>
                <rect x="180" y="150" width="60" height="80" rx="4" fill="#fff" opacity="0.85"/>
                <rect x="140" y="90" width="40" height="28" rx="3" fill="#fff" opacity="0.5"/>
                <rect x="240" y="90" width="40" height="28" rx="3" fill="#fff" opacity="0.5"/>
                <rect x="140" y="130" width="40" height="28" rx="3" fill="#fff" opacity="0.5"/>
                <rect x="240" y="130" width="40" height="28" rx="3" fill="#fff" opacity="0.5"/>
                <circle cx="210" cy="70" r="18" fill="#0F766E"/>
                <path d="M210 60v20M200 70h20" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
            </svg>
        </div>

        <p class="text-sm text-sky-100/60">Where is the patient now? Where are they going? What is the status?</p>
    </div>

    <div class="flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            <h1 class="text-[28px] font-semibold text-ink">Welcome Back</h1>
            <div class="mt-2 h-px w-16 bg-medical-900"></div>
            <p class="mt-3 text-sm text-muted">Sign in to continue to PRTMS.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('status'))
                <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label class="mb-1.5 block text-sm font-medium">Email</label>
                    <input type="email" name="email" x-model="email" required autofocus class="w-full rounded-lg border border-line px-3 py-2.5 text-sm outline-none focus:border-medical-700 focus:ring-2 focus:ring-medical-100">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium">Password</label>
                    <input type="password" name="password" x-model="password" required class="w-full rounded-lg border border-line px-3 py-2.5 text-sm outline-none focus:border-medical-700 focus:ring-2 focus:ring-medical-100">
                </div>
                <button type="submit" class="w-full rounded-lg bg-medical-900 py-2.5 text-sm font-semibold text-white hover:bg-medical-800">
                    Sign In
                </button>
            </form>

            <div class="mt-5 text-center">
                <a href="{{ route('password.request') }}" class="text-sm text-medical-800 hover:underline">Forgot password?</a>
            </div>

            <div class="mt-8">
                <div class="text-xs font-semibold uppercase tracking-wide text-muted">Demo accounts</div>
                <p class="mt-1 text-xs text-muted">Password for every user: <span class="font-medium text-ink">password</span>. Click a name to fill the form.</p>
                <ul class="mt-3 space-y-1 rounded-xl border border-line bg-white p-2">
                    @foreach ($users as $user)
                        <li>
                            <button
                                type="button"
                                class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left hover:bg-surface"
                                @click="email = '{{ $user->email }}'; password = 'password'"
                            >
                                <span>
                                    <span class="block text-sm font-medium text-ink">{{ $user->displayName() }}</span>
                                    <span class="block text-xs text-muted">{{ $user->email }}</span>
                                </span>
                                <span class="shrink-0 text-right">
                                    <span class="block text-xs font-medium text-medical-800">{{ $user->roles->pluck('name')->join(', ') ?: 'No role' }}</span>
                                    <span class="block text-[11px] text-muted">{{ $user->facility?->name ?? 'All facilities' }}</span>
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
