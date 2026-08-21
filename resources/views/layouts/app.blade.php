<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · PRTMS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-sans text-ink antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:flex">
        <div
            x-show="sidebarOpen"
            x-cloak
            class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"
            @click="sidebarOpen = false"
        ></div>

        <aside
            class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col bg-medical-900 text-white transition-transform lg:static lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        >
            <div class="flex items-center gap-3 px-5 py-5">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-lg font-bold">+</div>
                <div>
                    <div class="text-lg font-semibold tracking-wide">PRTMS</div>
                    <div class="text-[11px] text-sky-100/70">Referral & Transfer</div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 pb-6">
                @php $lastHeading = null; @endphp
                @foreach ($navigation as $item)
                    @if (isset($item['heading']))
                        <div class="mt-5 mb-1 px-3 text-[10px] font-semibold uppercase tracking-[0.16em] text-sky-100/50">
                            {{ $item['heading'] }}
                        </div>
                    @else
                        <a
                            href="{{ route($item['route'], $item['params'] ?? []) }}"
                            class="mb-0.5 flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs($item['active'] ?? $item['route']) ? 'bg-white/15 text-white' : 'text-sky-100/75 hover:bg-white/10 hover:text-white' }}"
                        >
                            <span class="opacity-80">@include('components.nav-icon', ['icon' => $item['icon'] ?? 'dot'])</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-line bg-white px-4 py-3 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-lg p-2 text-muted hover:bg-slate-100 lg:hidden" @click="sidebarOpen = true">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h1 class="text-[20px] font-semibold text-ink">@yield('heading', 'Dashboard')</h1>
                        @hasSection('subheading')
                            <p class="text-xs text-muted">@yield('subheading')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <form action="{{ route('search') }}" method="get" class="hidden md:block">
                        <label class="relative block">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0Z"/></svg>
                            </span>
                            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search patients, REF, TR..." class="w-64 rounded-lg border border-line bg-surface py-2 pl-9 pr-3 text-sm outline-none focus:border-medical-700 focus:ring-2 focus:ring-medical-100">
                        </label>
                    </form>

                    <a href="{{ route('notifications.index') }}" class="relative rounded-lg p-2 text-muted hover:bg-slate-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 1 1-6 0"/></svg>
                        @if ($unreadNotificationCount)
                            <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-danger px-1 text-[10px] font-semibold text-white">{{ $unreadNotificationCount }}</span>
                        @endif
                    </a>

                    <div class="hidden text-right sm:block">
                        <div class="text-sm font-medium">{{ auth()->user()->displayName() }}</div>
                        <div class="text-[11px] text-muted">{{ auth()->user()->facility?->name ?? 'All facilities' }}</div>
                    </div>

                    <div class="relative" x-data="{ open: false }">
                        <button type="button" class="flex h-9 w-9 items-center justify-center rounded-full bg-medical-100 text-sm font-semibold text-medical-900" @click="open = !open">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </button>
                        <div x-show="open" x-cloak @click.outside="open = false" class="absolute right-0 mt-2 w-44 rounded-xl border border-line bg-white p-1 shadow-sm">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="block w-full rounded-lg px-3 py-2 text-left text-sm text-ink hover:bg-surface">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-8">
                <x-flash />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
