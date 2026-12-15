@props(['title'])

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
        <div class="flex min-h-screen">
            {{-- Form column --}}
            <div class="relative isolate flex flex-1 flex-col px-4 py-6 sm:px-6 lg:px-12">
                <div class="hero-grid absolute inset-0 -z-10 lg:hidden" aria-hidden="true"></div>

                <header>
                    <x-app-logo class="w-fit" />
                </header>

                <main class="flex flex-1 items-center justify-center py-12">
                    <div class="w-full max-w-sm transition duration-500 ease-out starting:translate-y-3 starting:opacity-0 motion-reduce:transition-none">
                        <x-flash-messages />

                        {{ $slot }}
                    </div>
                </main>

                <footer class="text-center text-xs text-slate-500 lg:text-left">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                </footer>
            </div>

            {{-- Obsidian Payout & Live Trading Brand Panel --}}
            <aside class="relative isolate hidden w-[46%] max-w-2xl flex-col justify-between overflow-hidden border-l border-white/8 bg-[#080c11] p-12 text-white lg:flex xl:p-16">
                <div class="hero-grid absolute inset-0 -z-10" aria-hidden="true"></div>
                <div class="absolute -top-28 -right-28 -z-10 size-96 rounded-full bg-[#2ee5b5]/12 blur-3xl" aria-hidden="true"></div>
                <div class="absolute -bottom-36 -left-24 -z-10 size-96 rounded-full bg-sky-500/10 blur-3xl" aria-hidden="true"></div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-[#2ee5b5]/30 bg-[#2ee5b5]/10 px-3.5 py-1.5 text-xs font-semibold tracking-wider text-[#2ee5b5] uppercase">
                    <span class="size-1.5 rounded-full bg-[#2ee5b5]" aria-hidden="true"></span>
                    Instant payouts · Live trading desk
                </span>

                <div>
                    <h2 class="max-w-md text-4xl leading-tight font-extrabold tracking-tight text-balance xl:text-5xl">
                        Your payout &amp; <span class="text-[#2ee5b5]">live trading</span> hub
                    </h2>
                    <p class="mt-4 max-w-md text-base leading-relaxed text-slate-400">
                        Monitor real-time profit conversions, pass instant destination checks, and withdraw cleanly on your schedule.
                    </p>

                    <ul class="mt-8 space-y-3.5 text-sm">
                        @foreach ([
                            'Live trading telemetry connected to your payout balance',
                            'Pre-flight address & network guard for Cash App, Zelle, PayPal & USDT',
                            '24/7 verified payout queue with live chat support',
                        ] as $benefit)
                            <li class="flex items-center gap-3">
                                <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2ee5b5] text-[#041510]">
                                    <x-icon name="check" class="size-3.5" stroke-width="3" />
                                </span>
                                <span class="text-slate-200">{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Verified payout proof snippet --}}
                    <div class="mt-8 rounded-2xl border border-white/10 bg-[#0c1118] p-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="rounded-full bg-[#2ee5b5]/15 px-2.5 py-0.5 font-semibold text-[#2ee5b5]">Verified Receipt</span>
                            <span class="font-mono font-bold text-white">+$1,314.00 · PayPal</span>
                        </div>
                        <p class="mt-2.5 text-xs leading-relaxed text-slate-300">“Locked the gold move, requested my payout to PayPal, and got the confirmation receipt in minutes.”</p>
                        <p class="mt-2 text-[11px] font-medium text-slate-500">Brian Sibisi · Dec 2026</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-[#0c1118] p-4">
                    <p class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase">Supported payout rails</p>
                    <ul class="mt-2.5 flex flex-wrap gap-2">
                        @foreach (['Cash App', 'Zelle', 'PayPal', 'Crypto (USDT TRC20)'] as $payoutMethod)
                            <li class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-xs font-medium text-slate-200">{{ $payoutMethod }}</li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </body>
</html>
