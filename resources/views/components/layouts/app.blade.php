@props(['title' => 'Dashboard'])

@php
    $navigation = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
        ['route' => 'wallet', 'label' => 'Wallet', 'icon' => 'wallet'],
        ['route' => 'deposit', 'label' => 'Add Funds', 'icon' => 'circle-plus'],
        ['route' => 'withdraw', 'label' => 'Withdraw', 'icon' => 'withdraw'],
        ['route' => 'plans', 'label' => 'Plans', 'icon' => 'trophy'],
        ['route' => 'tips', 'label' => 'Tips', 'icon' => 'lightbulb'],
        ['route' => 'bookings', 'label' => 'Bookings', 'icon' => 'calendar'],
        ['route' => 'settings', 'label' => 'Settings', 'icon' => 'user'],
    ];

    $user = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="dark">

        <title>{{ $title }} · {{ config('app.name', 'Laravel') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#050709] font-sans text-slate-100 antialiased selection:bg-[#2ee5b5] selection:text-[#041510]">
        {{-- Top bar --}}
        <header class="sticky top-0 z-40 border-b border-white/8 bg-[#050709]/85 backdrop-blur-xl">
            <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6">
                <div class="flex items-center gap-2">
                    <button type="button" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false" class="-ml-2 rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-[#2ee5b5] lg:hidden">
                        <span class="sr-only">Open navigation</span>
                        <x-icon name="menu" class="size-6" />
                    </button>
                    <x-app-logo />
                </div>

                <div class="flex items-center gap-1">
                    <details class="group relative">
                        <summary class="relative flex cursor-pointer list-none rounded-lg p-2.5 text-slate-400 transition hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-[#2ee5b5] group-open:bg-white/10 [&::-webkit-details-marker]:hidden">
                            <span class="sr-only">Notifications</span>
                            <x-icon name="bell" />
                            @if ($unreadNotificationsCount > 0)
                                <span class="absolute top-1 right-1 flex min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] leading-4 font-semibold text-white tabular-nums ring-2 ring-[#050709]">{{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}<span class="sr-only"> unread</span></span>
                            @endif
                        </summary>
                        <div class="absolute right-0 mt-2 w-[min(20rem,calc(100vw-2rem))] rounded-2xl border border-white/12 bg-[#0c1015] p-2 shadow-2xl shadow-black/70">
                            <div class="flex items-center justify-between gap-3 px-2 py-2">
                                <p class="text-sm font-semibold text-white">Notifications</p>
                                @if ($unreadNotificationsCount > 0)
                                    <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                                        @csrf
                                        <button type="submit" class="rounded text-xs font-semibold text-[#2ee5b5] hover:text-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">Mark all as read</button>
                                    </form>
                                @endif
                            </div>

                            @if ($recentNotifications->isEmpty())
                                <div class="flex flex-col items-center rounded-xl bg-white/5 px-4 py-6 text-center">
                                    <x-icon name="bell" class="size-6 text-slate-500" />
                                    <p class="mt-2 text-sm text-slate-400">You're all caught up.</p>
                                </div>
                            @else
                                <ul class="max-h-80 space-y-1 overflow-y-auto">
                                    @foreach ($recentNotifications as $notification)
                                        <li>
                                            <a href="{{ $notification->data['url'] ?? route('dashboard') }}" class="flex gap-3 rounded-xl px-3 py-2.5 transition hover:bg-white/5 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                                <span @class([
                                                    'mt-1.5 size-2 shrink-0 rounded-full',
                                                    'bg-[#2ee5b5]' => $notification->unread(),
                                                    'bg-white/15' => $notification->read(),
                                                ])></span>
                                                <span class="min-w-0">
                                                    <span class="block text-sm text-slate-200">{{ $notification->data['message'] ?? '' }}</span>
                                                    <span class="mt-0.5 block text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </details>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Log out" class="flex rounded-lg p-2.5 text-slate-400 transition hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-[#2ee5b5]">
                            <span class="sr-only">Log out</span>
                            <x-icon name="logout" />
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Mobile backdrop --}}
        <div id="sidebar-backdrop" data-sidebar-toggle class="fixed inset-0 z-40 hidden bg-black/60 backdrop-blur-sm data-open:block lg:hidden" aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-white/8 bg-[#080b10] transition-transform duration-300 ease-out data-open:translate-x-0 lg:top-16 lg:z-30 lg:w-64 lg:translate-x-0">
            <div class="flex h-16 items-center justify-between border-b border-white/8 px-4 lg:hidden">
                <x-app-logo />
                <button type="button" data-sidebar-toggle class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white">
                    <span class="sr-only">Close navigation</span>
                    <x-icon name="x" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto p-4" aria-label="Main">
                <ul class="space-y-1">
                    @foreach ($navigation as $item)
                        @php($isActive = request()->routeIs($item['route']))
                        <li>
                            <a
                                href="{{ route($item['route']) }}"
                                @if ($isActive) aria-current="page" @endif
                                @class([
                                    'flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition focus-visible:outline-2 focus-visible:outline-[#2ee5b5]',
                                    'bg-[#2ee5b5] font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/15' => $isActive,
                                    'font-medium text-slate-400 hover:bg-white/5 hover:text-white' => ! $isActive,
                                ])
                            >
                                <x-icon :name="$item['icon']" />
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="border-t border-white/8 p-4">
                <a href="{{ route('settings') }}" class="flex items-center gap-3 rounded-xl border border-white/8 bg-white/[0.03] p-3 transition hover:border-white/15 hover:bg-white/[0.06] focus-visible:outline-2 focus-visible:outline-[#2ee5b5]">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-linear-to-br from-sky-500 to-[#2ee5b5] text-sm font-bold text-[#041510]">{{ $user->initials() }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                    </div>
                </a>
            </div>
        </aside>

        <div class="lg:pl-64">
            <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-10 lg:py-10">
                <x-flash-messages />

                {{ $slot }}
            </main>
        </div>

        <x-chat-widget />
    </body>
</html>
