@php
    $appName = config('app.name', 'Laravel');
    $signInUrl = route('login');
    $getStartedUrl = route('register');
    $primaryPayoutUrl = auth()->check() ? route('withdraw') : $getStartedUrl;

    $tickerItems = [
        ['user' => '@miramichaeltra', 'quote' => "Thank you {$appName} for my fast USDT payout!", 'amount' => '+$1,420.00'],
        ['user' => 'Brian Sibisi', 'quote' => "Grateful to {$appName}, received my PayPal withdrawal in minutes!", 'amount' => '+$2,350.00'],
        ['user' => '@iliyaharunatra', 'quote' => "Big thanks {$appName}, Zelle payout landed right on time!", 'amount' => '+$890.00'],
        ['user' => '@jangjeremiahtr', 'quote' => "Thank you {$appName} — Cash App payout cleared with zero stress!", 'amount' => '+$3,180.00'],
        ['user' => '@devonklein_fx', 'quote' => "Appreciating {$appName} for zero-fee TRC20 settlements!", 'amount' => '+$4,250.00'],
        ['user' => 'Sophia Reyes', 'quote' => "Thanks {$appName} team, third payout received smoothly this month!", 'amount' => '+$1,680.00'],
    ];

    $doubleChecks = [
        ['label' => 'Reads your live available wallet balance', 'value' => '$4,250.80'],
        ['label' => 'Destination format & network verified', 'value' => 'TRC20 / $Cashtag'],
        ['label' => 'Pending withdrawal reserves locked cleanly', 'value' => 'Zero double-spend'],
        ['label' => 'Net payout & arrival window calculated', 'value' => '~9 min · $0 fee'],
    ];

    $miniCharts = [
        ['title' => '4H Structure', 'pair' => 'XAU/USD', 'delta' => '+2.48%', 'bars' => [28, 36, 32, 48, 44, 62, 58, 76, 72, 92]],
        ['title' => '15M Breakout', 'pair' => 'BTC/USD', 'delta' => '+3.14%', 'bars' => [40, 35, 45, 52, 49, 68, 64, 79, 86, 95]],
        ['title' => 'Payout Equity', 'pair' => 'Net Wallet', 'delta' => '+18.4%', 'bars' => [22, 30, 38, 42, 55, 61, 70, 82, 88, 100]],
    ];

    $liveSettlements = [
        ['rail' => 'USDT TRC20', 'pair' => 'XAU/USD', 'amount' => '+$1,840.00', 'time' => '2m ago'],
        ['rail' => 'Cash App', 'pair' => 'BTC/USD', 'amount' => '+$1,290.00', 'time' => '6m ago'],
        ['rail' => 'Zelle', 'pair' => 'EUR/USD', 'amount' => '+$940.00', 'time' => '11m ago'],
        ['rail' => 'PayPal', 'pair' => 'NAS100', 'amount' => '+$2,610.00', 'time' => '18m ago'],
    ];

    $testimonies = [
        [
            'theme' => 'terminal',
            'badges' => [['text' => 'TP hit', 'tone' => 'mint'], ['text' => 'Payout Sent', 'tone' => 'dark']],
            'pair' => 'XAU/USD',
            'profit' => '+$372.00',
            'rows' => [
                ['k' => 'Side / Lot', 'v' => 'Sell 0.08 at 3786.82'],
                ['k' => 'Open Time', 'v' => 'Dec 8, 2026 08:14'],
                ['k' => 'Close Time', 'v' => 'Dec 9, 2026 02:40'],
                ['k' => 'Close Type', 'v' => 'Take Profit'],
                ['k' => 'Payout Rail', 'v' => 'USDT (TRC20)'],
                ['k' => 'Net Settled', 'v' => '$372.00'],
            ],
            'quote' => 'My experience using this payout desk is really amazing. A friend introduced me and my very first trade hit TP and paid out cleanly.',
            'author' => '@miramichaeltra',
            'initials' => 'M',
            'date' => 'Dec 2026',
            'paid' => '$372.00 Paid',
        ],
        [
            'theme' => 'ticket-light',
            'badges' => [['text' => 'Profited', 'tone' => 'mint'], ['text' => 'XAU/USD', 'tone' => 'charcoal']],
            'rows' => [
                ['k' => 'Order No.', 'v' => '2172175930'],
                ['k' => 'Open Price', 'v' => '3776.87'],
                ['k' => 'Close Price', 'v' => '3790.01'],
                ['k' => 'Close Type', 'v' => 'Due TP'],
                ['k' => 'Payout Rail', 'v' => 'PayPal'],
                ['k' => 'Net Settled', 'v' => '$1,314.00'],
                ['k' => 'Lot(s)', 'v' => '0.01'],
            ],
            'quote' => 'Thanks a lot! Locked the gold move, requested my payout to PayPal, and got the confirmation receipt in minutes.',
            'author' => 'Brian Sibisi',
            'initials' => 'BS',
            'date' => 'Dec 2026',
            'paid' => '$1,314.00 Paid',
        ],
        [
            'theme' => 'chart-light',
            'badges' => [['text' => 'Win', 'tone' => 'mint'], ['text' => 'XAU/USD', 'tone' => 'charcoal']],
            'levels' => ['3823.319', '3800.708', '3793.828', '3773.073', '3766.999'],
            'quote' => 'Spotted the breakout level on the live chart, waited for confirmation, and withdrew profits to Zelle the same afternoon.',
            'author' => '@iliyaharunatra',
            'initials' => 'I',
            'date' => 'Dec 2026',
            'paid' => '$890.00 Paid',
        ],
        [
            'theme' => 'ledger-dark',
            'badges' => [['text' => 'Settled', 'tone' => 'mint'], ['text' => 'Cash App', 'tone' => 'dark']],
            'orders' => [
                ['sym' => 'BTCUSDm buy 0.01', 'range' => '49191.33 → 49417.60', 'date' => '2026.12.09'],
                ['sym' => 'BTCUSDm buy 0.01', 'range' => '49640.46 → 49812.21', 'date' => '2026.12.09'],
                ['sym' => 'BTCUSDm buy 0.01', 'range' => '50663.06 → 50712.86', 'date' => '2026.12.09'],
                ['sym' => 'Payout → Cash App', 'range' => 'Cleared in 6 mins', 'date' => '+$2,140.00'],
            ],
            'quote' => 'I hit my first TP within hours and requested payout straight to Cash App. Fast review and live tracking the whole way.',
            'author' => '@jangjeremiahtr',
            'initials' => 'J',
            'date' => 'Dec 2026',
            'paid' => '$2,140.00 Paid',
        ],
        [
            'theme' => 'crypto-dark',
            'badges' => [['text' => 'Confirmed', 'tone' => 'mint'], ['text' => 'USDT TRC20', 'tone' => 'dark']],
            'pair' => 'TRON SETTLEMENT',
            'profit' => '+$4,250.00',
            'rows' => [
                ['k' => 'Destination', 'v' => 'TJRyWwFs…Cug5tDeC'],
                ['k' => 'Network', 'v' => 'TRON (TRC20)'],
                ['k' => 'Tx Hash', 'v' => '94f8a2…d01c7e'],
                ['k' => 'Platform Fee', 'v' => '$0.00'],
                ['k' => 'Arrival Time', 'v' => '4 min 18 sec'],
                ['k' => 'Status', 'v' => 'Completed'],
            ],
            'quote' => 'Moving four figures on TRC20 was effortless. The address format guard caught an ERC20 paste error before I submitted.',
            'author' => '@devonklein_fx',
            'initials' => 'DK',
            'date' => 'Dec 2026',
            'paid' => '$4,250.00 Paid',
        ],
        [
            'theme' => 'ticket-light',
            'badges' => [['text' => 'Cleared', 'tone' => 'mint'], ['text' => 'Zelle', 'tone' => 'charcoal']],
            'rows' => [
                ['k' => 'Payout Ref', 'v' => 'ZL-2026-9941'],
                ['k' => 'Instrument', 'v' => 'NAS100 Index'],
                ['k' => 'Gross Gain', 'v' => '$1,680.00'],
                ['k' => 'Fee Deducted', 'v' => '$0.00'],
                ['k' => 'Rail', 'v' => 'Zelle Instant'],
                ['k' => 'Clearance', 'v' => '6 mins'],
                ['k' => 'Status', 'v' => 'Deposited'],
            ],
            'quote' => 'Live support verified my first payout method in under a minute and my Zelle withdrawal landed right after.',
            'author' => 'Sophia Reyes',
            'initials' => 'SR',
            'date' => 'Dec 2026',
            'paid' => '$1,680.00 Paid',
        ],
    ];

    $steps = [
        ['title' => 'Fund or build your balance', 'body' => 'Track live trading profits, bonuses, and deposits inside one real-time obsidian wallet ledger.'],
        ['title' => 'Pre-flight destination check', 'body' => 'Choose Cash App, Zelle, PayPal, or USDT (TRC20). Our engine verifies your address format and reserves funds cleanly.'],
        ['title' => 'Receive fast verified payouts', 'body' => 'Follow live payout status updates and notifications from queue submission to cleared settlement.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="dark">
        <meta name="description" content="{{ $appName }} — Fast, verified trading payouts to Cash App, Zelle, PayPal, and Crypto (USDT TRC20) with live market charts and verified member receipts.">

        <title>{{ $appName }} — Instant Payouts &amp; Live Trading Settlement Platform</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#050709] font-sans text-slate-100 antialiased selection:bg-[#2ee5b5] selection:text-[#041510]">
        {{-- Skip link --}}
        <a href="#main-content" class="visually-hidden focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:bg-[#2ee5b5] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-[#041510]">Skip to content</a>

        {{-- Header --}}
        <header class="sticky top-0 z-40 border-b border-white/8 bg-[#050709]/85 backdrop-blur-xl">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-2 px-4 sm:gap-4 sm:px-6 lg:h-18 lg:px-8">
                <x-app-logo />

                <nav class="hidden items-center gap-7 text-sm font-medium text-slate-400 lg:flex" aria-label="Primary">
                    <a href="#payout-engine" class="whitespace-nowrap transition hover:text-white">Payout Engine</a>
                    <a href="#live-trading" class="whitespace-nowrap transition hover:text-white">Live Charts</a>
                    <a href="#testimonies" class="whitespace-nowrap transition hover:text-white">Receipts</a>
                    <a href="#how-it-works" class="whitespace-nowrap transition hover:text-white">How it works</a>
                </nav>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    @auth
                        <a href="{{ route('withdraw') }}" class="hidden rounded-full px-3.5 py-2 text-sm font-medium whitespace-nowrap text-slate-300 transition hover:bg-white/5 hover:text-white sm:inline-flex">
                            Withdraw
                        </a>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-full bg-[#2ee5b5] px-3.5 py-1.5 text-xs font-bold whitespace-nowrap text-[#041510] shadow-lg shadow-[#2ee5b5]/20 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:px-5 sm:py-2 sm:text-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ $signInUrl }}" class="hidden items-center rounded-full px-4 py-2 text-sm font-medium whitespace-nowrap text-slate-300 transition hover:bg-white/5 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:inline-flex">
                            Sign in
                        </a>
                        <a href="{{ $getStartedUrl }}" class="inline-flex items-center rounded-full bg-[#2ee5b5] px-3.5 py-2 text-xs font-bold whitespace-nowrap text-[#041510] shadow-lg shadow-[#2ee5b5]/20 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:px-5 sm:py-2 sm:text-sm">
                            Request Payout
                        </a>
                    @endauth

                    <details class="group relative lg:hidden">
                        <summary class="flex size-9 cursor-pointer list-none items-center justify-center rounded-full border border-white/12 bg-white/5 text-slate-200 transition hover:border-white/25 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] [&::-webkit-details-marker]:hidden">
                            <span class="sr-only">Toggle navigation menu</span>
                            <x-icon name="menu" class="size-4.5 group-open:hidden" />
                            <x-icon name="x" class="hidden size-4.5 group-open:block" />
                        </summary>
                        <nav aria-label="Mobile" class="absolute right-0 mt-2.5 w-56 rounded-2xl border border-white/12 bg-[#0c1015] p-2 shadow-2xl shadow-black/80">
                            <ul class="space-y-1 text-sm font-medium text-slate-300">
                                <li><a href="#payout-engine" class="block rounded-xl px-3.5 py-2.5 transition hover:bg-white/6 hover:text-white">Payout Engine</a></li>
                                <li><a href="#live-trading" class="block rounded-xl px-3.5 py-2.5 transition hover:bg-white/6 hover:text-white">Live Charts</a></li>
                                <li><a href="#testimonies" class="block rounded-xl px-3.5 py-2.5 transition hover:bg-white/6 hover:text-white">Receipts</a></li>
                                <li><a href="#how-it-works" class="block rounded-xl px-3.5 py-2.5 transition hover:bg-white/6 hover:text-white">How it works</a></li>
                                @auth
                                    <li class="border-t border-white/8 pt-1 sm:hidden"><a href="{{ route('withdraw') }}" class="block rounded-xl px-3.5 py-2.5 text-[#2ee5b5] transition hover:bg-white/6">Withdraw</a></li>
                                @else
                                    <li class="border-t border-white/8 pt-1 sm:hidden"><a href="{{ $signInUrl }}" class="block rounded-xl px-3.5 py-2.5 text-[#2ee5b5] transition hover:bg-white/6">Sign in</a></li>
                                @endauth
                            </ul>
                        </nav>
                    </details>
                </div>
            </div>
        </header>

        <main id="main-content" tabindex="-1">
            {{-- Hero Section (matching Screenshot 4 layout & device showcase) --}}
            <section class="relative isolate overflow-hidden pt-10 pb-14 sm:pt-16 sm:pb-20 lg:pt-20 lg:pb-24">
                <div class="hero-grid absolute inset-0 -z-10" aria-hidden="true"></div>
                <div class="absolute top-12 right-[10%] -z-10 h-112 w-112 rounded-full bg-[#2ee5b5]/12 blur-3xl" aria-hidden="true"></div>
                <div class="absolute -bottom-24 left-[15%] -z-10 h-80 w-80 rounded-full bg-sky-500/8 blur-3xl" aria-hidden="true"></div>

                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-10">
                        {{-- Left hero copy --}}
                        <div class="lg:col-span-6">
                            <p class="inline-flex items-center gap-2 text-xs font-semibold tracking-[0.14em] text-[#2ee5b5] uppercase">
                                <span class="relative flex size-2" aria-hidden="true">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#2ee5b5] opacity-75 motion-reduce:hidden"></span>
                                    <span class="relative inline-flex size-2 rounded-full bg-[#2ee5b5]"></span>
                                </span>
                                Live Trading · Instant Payout Platform
                            </p>

                            <h1 class="mt-5 text-5xl leading-[1.01] font-extrabold tracking-[-0.035em] text-balance text-white sm:text-6xl lg:text-[4.25rem]">
                                Trade live.<br>
                                Claim your<br>
                                <span class="text-[#2ee5b5]">instant</span><br>
                                <span class="text-[#2ee5b5]">payout.</span>
                            </h1>

                            <p class="mt-6 max-w-lg text-base leading-relaxed text-pretty text-slate-400 sm:text-lg">
                                Track live market setups, convert profits directly to your wallet, and withdraw to Cash App, Zelle, PayPal, or Crypto (USDT TRC20). Every payout is pre-checked—then proven live.
                            </p>

                            {{-- Dual dark action pills matching Screenshot 4 --}}
                            <div class="mt-8 flex flex-wrap items-center gap-3.5">
                                <a href="{{ $primaryPayoutUrl }}" class="group inline-flex min-w-[11.5rem] items-center gap-3 rounded-xl border border-white/15 bg-[#0d1218] px-4 py-3 transition hover:border-[#2ee5b5]/50 hover:bg-[#111821] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#2ee5b5] text-[#041510]">
                                        <x-icon name="withdraw" class="size-4.5" />
                                    </span>
                                    <span class="text-left">
                                        <span class="block text-[10px] font-medium tracking-wider text-slate-400 uppercase">Instant Dispatch</span>
                                        <span class="block text-sm font-semibold text-white">Request a Payout</span>
                                    </span>
                                </a>

                                <a href="#live-trading" class="group inline-flex min-w-[11.5rem] items-center gap-3 rounded-xl border border-white/15 bg-[#0d1218] px-4 py-3 transition hover:border-white/35 hover:bg-[#111821] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white/8 text-[#2ee5b5] ring-1 ring-white/10 ring-inset">
                                        <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17" /><polyline points="16 7 22 7 22 13" /></svg>
                                    </span>
                                    <span class="text-left">
                                        <span class="block text-[10px] font-medium tracking-wider text-slate-400 uppercase">Real-Time Feed</span>
                                        <span class="block text-sm font-semibold text-white">Live Trading Charts</span>
                                    </span>
                                </a>
                            </div>

                            {{-- Payout rails --}}
                            <div class="mt-6 flex flex-wrap items-center gap-2">
                                <span class="mr-1 text-xs font-medium text-slate-500">Rails:</span>
                                @foreach (['Cash App', 'Zelle', 'PayPal', 'USDT TRC20'] as $rail)
                                    <span class="rounded-full border border-white/10 bg-white/[0.03] px-3 py-1 text-xs font-medium text-slate-300">{{ $rail }}</span>
                                @endforeach
                            </div>

                            {{-- Bottom hero metrics strip --}}
                            <dl class="mt-9 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-white/8 pt-6 text-sm">
                                <div class="flex items-baseline gap-2">
                                    <dt class="font-bold text-white tabular-nums">132k+</dt>
                                    <dd class="text-slate-400">payouts settled</dd>
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <dt class="font-bold text-white tabular-nums">4 rails</dt>
                                    <dd class="text-slate-400">instant channels</dd>
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <dt class="font-bold text-[#2ee5b5] tabular-nums">~9 min</dt>
                                    <dd class="text-slate-400">avg verification</dd>
                                </div>
                            </dl>
                        </div>

                        {{-- Right dual tilted device frames matching Screenshot 4 --}}
                        <div class="lg:col-span-6">
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 sm:gap-5">
                                {{-- Phone 1: Live Trading Chart + Payout Trigger --}}
                                <div class="flex flex-col">
                                    <div data-live-chart="hero" data-chart-variant="hero" data-default-asset="XAUUSD" data-default-timeframe="15M" class="rounded-[2rem] border border-white/14 bg-[#0a0e13] p-3.5 shadow-2xl shadow-black/80 transition duration-500 lg:-rotate-1.5 lg:hover:rotate-0">
                                        {{-- Top bar inside phone --}}
                                        <div class="flex items-center justify-between gap-2 pb-2.5">
                                            <div class="flex items-center gap-1.5">
                                                <span class="flex size-5 items-center justify-center rounded-md bg-linear-to-br from-sky-500 to-[#2ee5b5] text-[#041510]">
                                                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17" /></svg>
                                                </span>
                                                <span class="text-xs font-bold text-white">{{ $appName }}</span>
                                            </div>
                                            <span class="rounded-full border border-[#2ee5b5]/30 bg-[#2ee5b5]/10 px-2 py-0.5 text-[10px] font-semibold text-[#2ee5b5]">Live Chart</span>
                                        </div>

                                        {{-- Pair + timeframe switcher --}}
                                        <div class="flex items-center justify-between gap-2 border-y border-white/8 py-2">
                                            <div class="flex items-center gap-1">
                                                @foreach (['XAUUSD' => 'XAU', 'BTCUSD' => 'BTC', 'EURUSD' => 'EUR'] as $key => $short)
                                                    <button
                                                        type="button"
                                                        data-chart-asset="{{ $key }}"
                                                        aria-pressed="{{ $key === 'XAUUSD' ? 'true' : 'false' }}"
                                                        @if ($key === 'XAUUSD') data-active @endif
                                                        class="rounded-md px-2 py-1 text-[11px] font-semibold text-slate-400 transition hover:text-white data-active:bg-white/12 data-active:text-white"
                                                    >{{ $short }}</button>
                                                @endforeach
                                            </div>
                                            <div class="flex items-center gap-1">
                                                @foreach (['4H', '15M', '5M'] as $tf)
                                                    <button
                                                        type="button"
                                                        data-chart-tf="{{ $tf }}"
                                                        aria-pressed="{{ $tf === '15M' ? 'true' : 'false' }}"
                                                        @if ($tf === '15M') data-active @endif
                                                        class="rounded px-1.5 py-0.5 text-[10px] font-medium text-slate-500 transition hover:text-slate-200 data-active:bg-[#2ee5b5]/15 data-active:text-[#2ee5b5]"
                                                    >{{ $tf }}</button>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="mt-2 flex items-center justify-between text-[11px]">
                                            <span class="inline-flex items-center gap-1.5 font-medium text-[#2ee5b5]">
                                                <span class="size-1.5 rounded-full bg-[#2ee5b5]" aria-hidden="true"></span>
                                                Payout ready
                                            </span>
                                            <span data-chart-price class="font-mono font-semibold text-white tabular-nums">3,786.40</span>
                                        </div>

                                        {{-- Live Canvas Chart inside phone --}}
                                        <div class="mt-2 overflow-hidden rounded-xl border border-white/8 bg-[#06090d]">
                                            <canvas data-chart-canvas class="block h-44 w-full" role="img" aria-label="Live candlestick chart inside mobile payout preview"></canvas>
                                        </div>

                                        {{-- Bottom metrics card inside phone --}}
                                        <div class="mt-2.5 rounded-xl border border-white/10 bg-[#0d131a] p-3">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-1.5">
                                                    <span data-chart-pair class="text-xs font-bold text-white">XAU/USD</span>
                                                    <span class="rounded bg-[#2ee5b5]/15 px-1.5 py-0.5 text-[10px] font-bold text-[#2ee5b5]">PROFIT</span>
                                                </div>
                                                <span data-chart-change class="font-mono text-[11px] font-semibold text-[#2ee5b5]">+2.48%</span>
                                            </div>

                                            <div class="mt-2.5 grid grid-cols-2 gap-2 text-[11px]">
                                                <div>
                                                    <p class="text-[9px] tracking-wider text-slate-500 uppercase">Payout Ready</p>
                                                    <p data-chart-payout class="font-mono font-bold text-[#2ee5b5] tabular-nums">+$1,840.00</p>
                                                </div>
                                                <div>
                                                    <p class="text-[9px] tracking-wider text-slate-500 uppercase">Target Rail</p>
                                                    <p data-chart-rail class="font-mono font-semibold text-white">USDT TRC20</p>
                                                </div>
                                            </div>

                                            <div class="mt-2.5 flex flex-wrap gap-1.5 text-[10px] font-medium text-[#2ee5b5]">
                                                <span class="rounded-full border border-[#2ee5b5]/25 bg-[#2ee5b5]/10 px-2 py-0.5">✓ Balance checked</span>
                                                <span class="rounded-full border border-[#2ee5b5]/25 bg-[#2ee5b5]/10 px-2 py-0.5">✓ $0 fee</span>
                                            </div>
                                        </div>

                                        <div class="mt-2.5 flex items-center gap-2 px-1 text-[10px] text-slate-400">
                                            <span>Live feed</span>
                                            <span class="h-1 flex-1 overflow-hidden rounded-full bg-white/10">
                                                <span class="block h-full w-4/5 rounded-full bg-[#2ee5b5]"></span>
                                            </span>
                                            <span class="font-mono text-white">9.0s</span>
                                        </div>
                                    </div>

                                    <div class="mt-3.5 flex items-center gap-2.5 px-1">
                                        <span class="flex size-5 shrink-0 items-center justify-center rounded-full bg-[#2ee5b5] text-[11px] font-bold text-[#041510]">1</span>
                                        <p class="text-xs text-slate-400"><strong class="font-semibold text-white">Live Chart</strong> · Track gains &amp; payout trigger</p>
                                    </div>
                                </div>

                                {{-- Phone 2: Live Payout Desk & Community Receipts --}}
                                <div class="flex flex-col sm:mt-4">
                                    <div class="rounded-[2rem] border border-white/14 bg-[#0a0e13] p-3.5 shadow-2xl shadow-black/80 transition duration-500 lg:rotate-1.5 lg:hover:rotate-0">
                                        <div class="flex items-center justify-between gap-2 pb-2.5">
                                            <div class="flex items-center gap-1.5">
                                                <span class="flex size-5 items-center justify-center rounded-md bg-linear-to-br from-sky-500 to-[#2ee5b5] text-[#041510]">
                                                    <x-icon name="wallet" class="size-3" />
                                                </span>
                                                <span class="text-xs font-bold text-white">Payout Desk</span>
                                            </div>
                                            <span class="inline-flex items-center gap-1 rounded-full border border-rose-500/30 bg-rose-500/10 px-2 py-0.5 text-[10px] font-semibold text-rose-300">
                                                <span class="size-1.5 rounded-full bg-rose-400" aria-hidden="true"></span>
                                                Live
                                            </span>
                                        </div>

                                        <div class="flex items-center justify-between gap-1.5 border-y border-white/8 py-2 text-[10px]">
                                            <span class="inline-flex items-center gap-1 font-medium text-[#2ee5b5]">
                                                <span class="size-1.5 rounded-full bg-[#2ee5b5]" aria-hidden="true"></span>
                                                142 active
                                            </span>
                                            <span class="rounded bg-white/5 px-1.5 py-0.5 font-mono text-slate-300">Cash App · $12.4k</span>
                                            <span class="rounded bg-white/5 px-1.5 py-0.5 font-mono text-slate-300">USDT · $38.9k</span>
                                        </div>

                                        {{-- Two telemetry mini cards --}}
                                        <div class="mt-2.5 grid grid-cols-2 gap-2">
                                            <div class="rounded-xl border border-white/8 bg-[#0d131a] p-2.5">
                                                <p class="text-[9px] font-semibold tracking-wider text-slate-400 uppercase">Payouts Right Now</p>
                                                <p class="mt-1 text-[11px] leading-snug font-semibold text-white">Traders cashing out <span class="text-[#2ee5b5]">XAU/USD</span> gains</p>
                                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-rose-500/30">
                                                    <div class="h-full w-4/5 rounded-full bg-[#2ee5b5]"></div>
                                                </div>
                                                <p class="mt-1 text-[9px] text-slate-500">1,365 payouts today</p>
                                            </div>
                                            <div class="rounded-xl border border-white/8 bg-[#0d131a] p-2.5">
                                                <p class="text-[9px] font-semibold tracking-wider text-slate-400 uppercase">Fastest Rail · 24H</p>
                                                <p class="mt-1 text-xs font-bold text-white">USDT <span class="text-[#2ee5b5]">Instant</span></p>
                                                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10">
                                                    <div class="h-full w-11/12 rounded-full bg-[#2ee5b5]"></div>
                                                </div>
                                                <p class="mt-1 text-[9px] text-slate-500">~4 min TRC20 average</p>
                                            </div>
                                        </div>

                                        {{-- Live feed posts inside Phone 2 --}}
                                        <div class="mt-2.5 space-y-2">
                                            <div class="rounded-xl border border-white/8 bg-[#0d131a] p-2.5">
                                                <div class="flex items-center justify-between text-[9px] text-slate-500">
                                                    <span class="font-semibold text-slate-400 uppercase">● New York Payout</span>
                                                    <span>2m ago · Verified</span>
                                                </div>
                                                <p class="mt-1 text-[11px] leading-snug text-slate-200">XAU/USD hit TP at 3,790 — settled <strong class="text-[#2ee5b5]">+$1,420.00</strong> to Cash App in 7 mins.</p>
                                                <div class="mt-2 flex items-center justify-between">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="flex size-5 items-center justify-center rounded-full bg-[#2ee5b5]/20 text-[9px] font-bold text-[#2ee5b5]">AU</span>
                                                        <span class="text-[10px] font-medium text-slate-300">Angela Unuame</span>
                                                    </div>
                                                    <span class="rounded-full bg-[#2ee5b5]/15 px-2 py-0.5 font-mono text-[9px] font-semibold text-[#2ee5b5]">Paid</span>
                                                </div>
                                            </div>

                                            <div class="rounded-xl border border-white/8 bg-[#0d131a] p-2.5">
                                                <div class="flex items-center justify-between text-[9px] text-slate-500">
                                                    <span class="font-semibold text-slate-400 uppercase">● Crypto Desk</span>
                                                    <span>9m ago · TRC20</span>
                                                </div>
                                                <p class="mt-1 text-[11px] font-medium text-slate-200">First payout for the week cleared ✓</p>
                                                <div class="mt-1.5 flex items-center justify-between rounded-lg border border-[#2ee5b5]/20 bg-[#061210] px-2.5 py-1.5 font-mono text-[10px]">
                                                    <span class="text-slate-400">TJRy…tDeC</span>
                                                    <span class="font-bold text-[#2ee5b5]">+$2,350.00</span>
                                                </div>
                                            </div>
                                        </div>

                                        <a href="#testimonies" class="mt-2.5 flex items-center justify-between rounded-xl border border-[#2ee5b5]/30 bg-[#071815] px-3 py-2 text-xs transition hover:border-[#2ee5b5]/60">
                                            <span class="flex items-center gap-1.5 font-medium text-white">
                                                <span class="size-1.5 rounded-full bg-[#2ee5b5]" aria-hidden="true"></span>
                                                See all payout receipts
                                            </span>
                                            <span class="rounded-full bg-[#2ee5b5] px-2.5 py-0.5 text-[11px] font-bold text-[#041510]">Open →</span>
                                        </a>
                                    </div>

                                    <div class="mt-3.5 flex items-center gap-2.5 px-1">
                                        <span class="flex size-5 shrink-0 items-center justify-center rounded-full border border-white/20 bg-white/10 text-[11px] font-bold text-white">2</span>
                                        <p class="text-xs text-slate-400"><strong class="font-semibold text-white">Payout Desk</strong> · Verify &amp; settle live</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Moving Payout Testimonies Ticker Bar --}}
            <section class="border-y border-white/8 bg-[#080b0f]" aria-label="Live member payout testimonies" data-ticker-root>
                <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6">
                    <div class="ticker-viewport min-w-0 flex-1">
                        <div class="ticker-track" data-ticker-track data-running="true">
                            <div class="flex shrink-0 items-center gap-10">
                                @foreach ($tickerItems as $item)
                                    <div class="flex shrink-0 items-center gap-2 font-mono text-xs whitespace-nowrap">
                                        <span class="size-1.5 rounded-full bg-[#2ee5b5]" aria-hidden="true"></span>
                                        <span class="font-semibold text-white">{{ $item['user'] }}</span>
                                        <span class="text-slate-600" aria-hidden="true">·</span>
                                        <span class="text-slate-300">“{{ $item['quote'] }}”</span>
                                        <span class="text-slate-600" aria-hidden="true">·</span>
                                        <span class="font-semibold text-[#2ee5b5]">{{ $item['amount'] }} received</span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="flex shrink-0 items-center gap-10" aria-hidden="true">
                                @foreach ($tickerItems as $item)
                                    <div class="flex shrink-0 items-center gap-2 font-mono text-xs whitespace-nowrap">
                                        <span class="size-1.5 rounded-full bg-[#2ee5b5]"></span>
                                        <span class="font-semibold text-white">{{ $item['user'] }}</span>
                                        <span class="text-slate-600">·</span>
                                        <span class="text-slate-300">“{{ $item['quote'] }}”</span>
                                        <span class="text-slate-600">·</span>
                                        <span class="font-semibold text-[#2ee5b5]">{{ $item['amount'] }} received</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <button type="button" data-ticker-toggle aria-label="Pause live payout ticker" class="shrink-0 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[11px] font-medium text-slate-300 transition hover:border-white/25 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                        Pause
                    </button>
                </div>
            </section>

            {{-- Payout Engine Bento Grid (matching Screenshots 1 & 2) --}}
            <section id="payout-engine" class="scroll-mt-20 py-20 sm:py-28">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-3xl">
                        <p class="text-xs font-semibold tracking-[0.14em] text-[#2ee5b5] uppercase">The Payout Engine</p>
                        <h2 class="mt-3 text-4xl leading-[1.06] font-extrabold tracking-[-0.03em] text-balance text-white sm:text-5xl lg:text-6xl">
                            Built to pay <span class="text-[#2ee5b5]">fast,</span><br>
                            not just promise.
                        </h2>
                        <p class="mt-5 max-w-2xl text-base leading-relaxed text-pretty text-slate-400 sm:text-lg">
                            Every payout follows a real verification checklist: available balance check, destination syntax validation, reserve lock, and rail routing. Every step is checked before funds move.
                        </p>
                    </div>

                    {{-- Bento Grid --}}
                    <div class="mt-14 grid grid-cols-1 gap-5 lg:grid-cols-12">
                        {{-- Row 1 Left: Every payout, double-checked --}}
                        <article class="obsidian-card rounded-3xl p-6 sm:p-8 lg:col-span-7">
                            <h3 class="text-xl font-bold tracking-tight text-white sm:text-2xl">Every payout, double-checked</h3>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-400">
                                Before a withdrawal enters the queue, our payout engine confirms every detail makes sense. Anything mismatched gets caught immediately.
                            </p>

                            <ul class="mt-6 space-y-2.5">
                                @foreach ($doubleChecks as $check)
                                    <li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-white/8 bg-[#070a0e] px-4 py-3">
                                        <span class="flex items-center gap-3 text-sm font-medium text-slate-200">
                                            <span class="flex size-5 shrink-0 items-center justify-center rounded-full bg-[#2ee5b5] text-[#041510]">
                                                <x-icon name="check" class="size-3.5" stroke-width="3" />
                                            </span>
                                            {{ $check['label'] }}
                                        </span>
                                        <span class="font-mono text-xs font-medium text-slate-400 tabular-nums">{{ $check['value'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </article>

                        {{-- Row 1 Right: ~9 min From request to payout --}}
                        <article class="obsidian-card flex flex-col justify-between rounded-3xl p-6 sm:p-8 lg:col-span-5">
                            <div>
                                <p class="text-6xl leading-none font-extrabold tracking-tight text-[#2ee5b5] tabular-nums sm:text-7xl">
                                    ~9 <span class="text-3xl font-bold text-white sm:text-4xl">min</span>
                                </p>
                                <h3 class="mt-4 text-xl font-bold tracking-tight text-white">From request to payout</h3>
                                <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
                                    If a primary channel ever slows down, our settlement desk quietly routes through redundant verified rails and settles whichever lands first.
                                </p>
                            </div>

                            <div class="mt-8 flex items-center justify-between rounded-xl border border-white/8 bg-[#070a0e] px-4 py-3 text-xs">
                                <span class="flex items-center gap-2 font-medium text-slate-300">
                                    <span class="size-2 rounded-full bg-[#2ee5b5]" aria-hidden="true"></span>
                                    Settlement queue healthy
                                </span>
                                <span class="font-mono font-semibold text-[#2ee5b5]">4 / 4 Rails Active</span>
                            </div>
                        </article>

                        {{-- Row 2 Left: No surprise holds? We'll say so. (matches Screenshot 2) --}}
                        <article class="obsidian-card rounded-3xl p-6 sm:p-8 lg:col-span-6">
                            <h3 class="text-xl font-bold tracking-tight text-white sm:text-2xl">No surprise holds? We'll say so.</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                No silent freezes. When a payout hits a minimum balance rule or verification threshold, you get the exact reason and limits upfront.
                            </p>

                            <div class="mt-6 space-y-3">
                                <div class="rounded-xl border border-white/8 bg-[#070a0e] p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#2ee5b5]">
                                            <x-icon name="arrow-up-right" class="size-4" />
                                            Instant Payout Active
                                        </span>
                                        <span class="font-mono text-xs font-medium text-slate-300 tabular-nums">$1.00 – $25,000</span>
                                    </div>
                                    <p class="mt-1.5 text-xs text-slate-400">Cash App, Zelle, PayPal &amp; USDT (TRC20) verified and dispatching normally.</p>
                                </div>

                                <div class="rounded-xl border border-white/8 bg-[#070a0e] p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-rose-400">
                                            <x-icon name="arrow-down-left" class="size-4" />
                                            Manual Review Trigger
                                        </span>
                                        <span class="font-mono text-xs font-medium text-slate-300">Flagged Early</span>
                                    </div>
                                    <p class="mt-1.5 text-xs text-slate-400">Only triggered when destination format fails validation or exceeds tier limit.</p>
                                </div>
                            </div>
                        </article>

                        {{-- Row 2 Right: Wrong address? We catch it. (matches Screenshot 2) --}}
                        <article class="obsidian-card rounded-3xl p-6 sm:p-8 lg:col-span-6">
                            <h3 class="text-xl font-bold tracking-tight text-white sm:text-2xl">Wrong address? We catch it.</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                {{ $appName }} validates your $Cashtag, Zelle contact, PayPal email, and TRC20 prefix before submitting, so a typo never costs you a payout.
                            </p>

                            <div data-network-guard data-guard-state="warning" class="mt-6 rounded-2xl border border-amber-500/25 bg-[#151209] p-5 transition">
                                <p class="text-base font-bold text-white">Check your network</p>
                                <p data-guard-message class="mt-1.5 text-xs leading-relaxed text-slate-300">
                                    This looks like an <strong class="text-white">ERC20 (0x…)</strong> address, but you selected <strong class="text-white">USDT (TRC20)</strong>.
                                </p>

                                <div class="mt-4 flex flex-wrap items-center gap-2.5">
                                    <button type="button" data-guard-switch class="rounded-full bg-[#2ee5b5] px-4 py-2 text-xs font-bold text-[#041510] transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                        Verify as TRC20
                                    </button>
                                    <button type="button" data-guard-keep class="rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                        Reset Preview
                                    </button>
                                </div>
                            </div>
                        </article>

                        {{-- Row 3 Left: Three live trading views (matches Screenshot 2 bottom-left) --}}
                        <article class="obsidian-card rounded-3xl p-6 sm:p-8 lg:col-span-6">
                            <h3 class="text-xl font-bold tracking-tight text-white sm:text-2xl">Three live market views</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                4H for macro structure, 15M for clean entries, and a real-time payout equity curve tracking withdrawable profits.
                            </p>

                            <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                @foreach ($miniCharts as $chart)
                                    <div class="rounded-2xl border {{ $loop->last ? 'border-dashed border-[#2ee5b5]/35 bg-[#07100e]' : 'border-white/8 bg-[#070a0e]' }} p-3.5 sm:p-3">
                                        <div class="flex items-center justify-between gap-2 text-xs sm:text-[10px]">
                                            <span class="font-semibold text-slate-300">{{ $chart['title'] }}</span>
                                            <span class="font-mono text-[#2ee5b5]">{{ $chart['delta'] }}</span>
                                        </div>
                                        <div class="mt-3 flex h-16 items-end gap-1" aria-hidden="true">
                                            @foreach ($chart['bars'] as $bar)
                                                <span class="flex-1 rounded-xs {{ $loop->index % 3 === 1 ? 'bg-rose-400/75' : 'bg-[#2ee5b5]' }}" style="height: {{ $bar }}%"></span>
                                            @endforeach
                                        </div>
                                        <p class="mt-2 font-mono text-[10px] text-slate-500">{{ $chart['pair'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </article>

                        {{-- Row 3 Right: 4 payout rails, every day (matches Screenshot 2 bottom-right) --}}
                        <article class="obsidian-card flex flex-col justify-between rounded-3xl p-6 sm:p-8 lg:col-span-6">
                            <div>
                                <h3 class="text-xl font-bold tracking-tight text-white sm:text-2xl">4 payout rails, every day</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                    Cash App, Zelle, PayPal, and Crypto (USDT TRC20). Request fast withdrawals on your schedule, 24/7.
                                </p>
                            </div>

                            <div class="mt-6">
                                <div class="grid grid-cols-10 gap-1.5" aria-hidden="true">
                                    @for ($seg = 1; $seg <= 10; $seg++)
                                        <span class="h-2.5 rounded-full {{ $seg <= 7 ? 'bg-[#2ee5b5] shadow-sm shadow-[#2ee5b5]/40' : 'bg-white/10' }}"></span>
                                    @endfor
                                </div>
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 font-mono text-xs">
                                    <span class="text-slate-400">7 batch settlements cleared today</span>
                                    <span class="text-[#2ee5b5]">24/7 queue open</span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            {{-- Live Trading Graphics & Payout Telemetry Section --}}
            <section id="live-trading" class="scroll-mt-20 border-t border-white/8 py-16 sm:py-24">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-xs font-semibold tracking-[0.14em] text-[#2ee5b5] uppercase">Live Trading Graphics</p>
                            <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.03em] text-balance text-white sm:text-5xl">
                                Real-time charts,<br>
                                <span class="text-[#2ee5b5]">ready for payout.</span>
                            </h2>
                        </div>
                        <p class="max-w-md text-sm leading-relaxed text-pretty text-slate-400 sm:text-base">
                            Watch live candlesticks, key profit targets, and active market flow update alongside your instant withdrawal rail estimator.
                        </p>
                    </div>

                    <div data-live-chart="terminal" data-chart-variant="full" data-default-asset="XAUUSD" data-default-timeframe="15M" class="obsidian-card mt-10 overflow-hidden rounded-3xl p-4 sm:p-6">
                        {{-- Terminal Header Bar --}}
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/8 pb-4">
                            <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Select trading instrument">
                                @foreach ([
                                    'XAUUSD' => 'XAU/USD',
                                    'BTCUSD' => 'BTC/USD',
                                    'EURUSD' => 'EUR/USD',
                                    'NAS100' => 'NAS100',
                                    'US30' => 'US30',
                                ] as $key => $label)
                                    <button
                                        type="button"
                                        data-chart-asset="{{ $key }}"
                                        aria-pressed="{{ $key === 'XAUUSD' ? 'true' : 'false' }}"
                                        @if ($key === 'XAUUSD') data-active @endif
                                        class="rounded-full border border-white/10 bg-[#070a0e] px-3.5 py-1.5 text-xs font-semibold text-slate-400 transition hover:border-white/25 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] data-active:border-[#2ee5b5]/40 data-active:bg-[#2ee5b5]/15 data-active:text-[#2ee5b5]"
                                    >{{ $label }}</button>
                                @endforeach
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <div class="flex items-center rounded-full border border-white/10 bg-[#070a0e] p-1" role="group" aria-label="Chart timeframe">
                                    @foreach (['1M', '5M', '15M', '1H', '4H'] as $tf)
                                        <button
                                            type="button"
                                            data-chart-tf="{{ $tf }}"
                                            aria-pressed="{{ $tf === '15M' ? 'true' : 'false' }}"
                                            @if ($tf === '15M') data-active @endif
                                            class="rounded-full px-2.5 py-1 font-mono text-[11px] font-semibold text-slate-400 transition hover:text-white focus-visible:outline-2 focus-visible:outline-[#2ee5b5] data-active:bg-[#2ee5b5] data-active:text-[#041510]"
                                        >{{ $tf }}</button>
                                    @endforeach
                                </div>

                                <button type="button" data-chart-live-toggle class="rounded-full border border-white/12 bg-white/5 px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:border-white/30 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                    Pause live
                                </button>
                            </div>
                        </div>

                        {{-- Live Quote Strip --}}
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex flex-wrap items-baseline gap-3">
                                <span data-chart-pair class="text-xl font-bold text-white">XAU/USD</span>
                                <span data-chart-name class="text-xs font-medium text-slate-500">Gold Spot</span>
                                <span data-chart-price class="font-mono text-2xl font-bold text-white tabular-nums">3,786.40</span>
                                <span data-chart-change class="rounded-full bg-[#2ee5b5]/15 px-2.5 py-0.5 font-mono text-xs font-semibold text-[#2ee5b5]">+2.48%</span>
                            </div>
                            <p data-chart-ohlc class="font-mono text-xs text-slate-400 tabular-nums">O 3,781.20  H 3,789.40  L 3,779.80  C 3,786.40</p>
                        </div>

                        {{-- Chart + Payout Side Panel --}}
                        <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-12">
                            <figure class="lg:col-span-8">
                                <div class="overflow-hidden rounded-2xl border border-white/8 bg-[#06090d] p-2">
                                    <canvas data-chart-canvas class="block h-80 w-full cursor-crosshair sm:h-92" role="img" aria-label="Interactive live trading candlestick chart with take profit and stop loss payout levels"></canvas>
                                </div>
                                <figcaption class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                                    <span>Hover or tap chart to inspect candles · EMA(9) blue · TP payout zone mint</span>
                                    <span class="font-mono text-slate-400">24H Range: <strong data-chart-low class="text-slate-200">3,764.10</strong> – <strong data-chart-high class="text-slate-200">3,798.90</strong></span>
                                </figcaption>
                            </figure>

                            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-white/8 bg-[#080b0f] p-4 sm:p-5 lg:col-span-4">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs font-semibold tracking-wider text-[#2ee5b5] uppercase">Payout Conversion</p>
                                        <span class="rounded-full bg-[#2ee5b5]/15 px-2 py-0.5 text-[11px] font-semibold text-[#2ee5b5]">0% Fee</span>
                                    </div>

                                    <div class="mt-3 rounded-xl border border-white/8 bg-[#0c1015] p-3.5">
                                        <p class="text-xs text-slate-400">Session Gain Ready to Withdraw</p>
                                        <p data-chart-payout class="mt-1 font-mono text-3xl font-extrabold tracking-tight text-white tabular-nums">+$1,840.00</p>
                                        <div class="mt-3 flex items-center justify-between border-t border-white/8 pt-2.5 text-xs">
                                            <span class="text-slate-400">Selected Rail: <strong data-rail-selected-label class="text-white">USDT TRC20</strong></span>
                                            <span data-rail-eta class="font-mono font-semibold text-[#2ee5b5]">~4 min</span>
                                        </div>
                                    </div>

                                    <p class="mt-4 text-xs font-medium text-slate-400">Preview settlement speed</p>
                                    <div data-rail-selector class="mt-2 grid grid-cols-2 gap-2">
                                        @foreach ([
                                            ['label' => 'USDT TRC20', 'eta' => '~4 min', 'active' => true],
                                            ['label' => 'Cash App', 'eta' => '~6 min', 'active' => false],
                                            ['label' => 'Zelle', 'eta' => '~9 min', 'active' => false],
                                            ['label' => 'PayPal', 'eta' => '~12 min', 'active' => false],
                                        ] as $railOption)
                                            <button
                                                type="button"
                                                data-rail-option="{{ $railOption['label'] }}"
                                                data-rail-eta="{{ $railOption['eta'] }}"
                                                aria-pressed="{{ $railOption['active'] ? 'true' : 'false' }}"
                                                @if ($railOption['active']) data-active @endif
                                                class="rounded-xl border border-white/10 bg-[#0c1015] px-3 py-2 text-left text-xs font-medium text-slate-300 transition hover:border-white/25 hover:text-white focus-visible:outline-2 focus-visible:outline-[#2ee5b5] data-active:border-[#2ee5b5]/45 data-active:bg-[#2ee5b5]/10 data-active:text-[#2ee5b5]"
                                            >
                                                <span class="block font-semibold">{{ $railOption['label'] }}</span>
                                                <span class="block font-mono text-[10px] opacity-75">{{ $railOption['eta'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="border-t border-white/8 pt-4">
                                    <p class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Latest Cleared Payouts</p>
                                    <ul class="mt-2.5 space-y-2">
                                        @foreach ($liveSettlements as $settlement)
                                            <li class="flex items-center justify-between text-xs">
                                                <span class="text-slate-300">{{ $settlement['rail'] }} <span class="text-slate-500">· {{ $settlement['pair'] }}</span></span>
                                                <span class="font-mono font-semibold text-[#2ee5b5]">{{ $settlement['amount'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <a href="{{ $primaryPayoutUrl }}" class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-[#2ee5b5] px-4 py-2.5 text-sm font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/15 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                        Withdraw Balance
                                        <x-icon name="arrow-right" class="size-4" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Testimonies & Verified Payout Receipts Carousel (matching Screenshot 3!) --}}
            <section id="testimonies" class="scroll-mt-20 border-t border-white/8 bg-[#06080b] py-20 sm:py-28">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div data-carousel aria-roledescription="carousel" aria-label="Verified payout receipts and member testimonies">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold tracking-[0.14em] text-[#2ee5b5] uppercase">Real Results &amp; Testimonies</p>
                                <h2 class="mt-3 text-4xl leading-none font-extrabold tracking-[-0.03em] text-white sm:text-5xl lg:text-6xl">
                                    Receipts don't lie.
                                </h2>
                            </div>

                            <div class="flex items-center gap-2.5">
                                <button type="button" data-carousel-prev aria-label="Previous testimony" class="flex size-11 items-center justify-center rounded-full border border-white/15 bg-[#0d1218] text-slate-200 transition hover:border-[#2ee5b5]/60 hover:text-[#2ee5b5] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                    <x-icon name="arrow-left" class="size-4.5" />
                                </button>
                                <button type="button" data-carousel-next aria-label="Next testimony" class="flex size-11 items-center justify-center rounded-full border border-white/15 bg-[#0d1218] text-slate-200 transition hover:border-[#2ee5b5]/60 hover:text-[#2ee5b5] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                                    <x-icon name="arrow-right" class="size-4.5" />
                                </button>
                            </div>
                        </div>

                        {{-- Carousel Track --}}
                        <div data-carousel-track tabindex="0" role="group" aria-label="Payout testimony cards" class="carousel-track mt-10 pb-2 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2ee5b5]">
                            @foreach ($testimonies as $card)
                                <article
                                    role="group"
                                    aria-roledescription="slide"
                                    aria-label="{{ $loop->iteration }} of {{ $loop->count }}"
                                    data-marker-name="Show testimony {{ $loop->iteration }} by {{ $card['author'] }}"
                                    class="carousel-slide flex flex-col overflow-hidden rounded-2xl border border-white/10 bg-[#0d1117]"
                                >
                                    {{-- Top visual proof / receipt area matching Screenshot 3 --}}
                                    <div @class([
                                        'relative h-64 overflow-hidden p-4',
                                        'bg-[#0a1016] text-slate-200' => in_array($card['theme'], ['terminal', 'ledger-dark', 'crypto-dark']),
                                        'bg-[#f4f6f9] text-slate-900' => in_array($card['theme'], ['ticket-light', 'chart-light']),
                                    ])>
                                        {{-- Top status badges --}}
                                        <div class="relative z-10 flex items-center gap-1.5">
                                            @foreach ($card['badges'] as $badge)
                                                <span @class([
                                                    'rounded-full px-2.5 py-0.5 text-[11px] font-bold',
                                                    'bg-[#2ee5b5] text-[#041510]' => $badge['tone'] === 'mint' && in_array($card['theme'], ['ticket-light', 'chart-light']),
                                                    'bg-emerald-500/20 text-[#2ee5b5] ring-1 ring-[#2ee5b5]/30' => $badge['tone'] === 'mint' && ! in_array($card['theme'], ['ticket-light', 'chart-light']),
                                                    'bg-slate-800 text-white' => $badge['tone'] === 'charcoal',
                                                    'bg-white/10 text-slate-200 ring-1 ring-white/15' => $badge['tone'] === 'dark',
                                                ])>{{ $badge['text'] }}</span>
                                            @endforeach
                                        </div>

                                        @if ($card['theme'] === 'terminal' || $card['theme'] === 'crypto-dark')
                                            <div class="mt-3 flex items-baseline justify-between border-b border-white/10 pb-2">
                                                <span class="font-mono text-xs font-bold text-white">{{ $card['pair'] }}</span>
                                                <span class="font-mono text-sm font-bold text-[#2ee5b5]">{{ $card['profit'] }}</span>
                                            </div>
                                            <dl class="mt-2.5 space-y-1.5 font-mono text-[11px]">
                                                @foreach ($card['rows'] as $row)
                                                    <div class="flex items-center justify-between gap-2">
                                                        <dt class="text-slate-500">{{ $row['k'] }}</dt>
                                                        <dd class="truncate font-semibold {{ $loop->last ? 'text-[#2ee5b5]' : 'text-slate-200' }}">{{ $row['v'] }}</dd>
                                                    </div>
                                                @endforeach
                                            </dl>
                                        @elseif ($card['theme'] === 'ticket-light')
                                            <dl class="mt-4 space-y-2 border-t border-slate-200 pt-3 font-mono text-[11px]">
                                                @foreach ($card['rows'] as $row)
                                                    <div class="flex items-center justify-between gap-2">
                                                        <dt class="text-slate-500">{{ $row['k'] }}</dt>
                                                        <dd class="font-semibold {{ $row['k'] === 'Net Settled' || $row['k'] === 'Gross Gain' ? 'text-emerald-700' : 'text-slate-800' }}">{{ $row['v'] }}</dd>
                                                    </div>
                                                @endforeach
                                            </dl>
                                        @elseif ($card['theme'] === 'chart-light')
                                            <div class="mt-3 h-44 rounded-lg border border-slate-200 bg-white p-2">
                                                <svg viewBox="0 0 240 130" class="h-full w-full" aria-hidden="true">
                                                    @foreach ([20, 45, 70, 95, 115] as $idx => $yPos)
                                                        <line x1="0" y1="{{ $yPos }}" x2="188" y2="{{ $yPos }}" stroke="{{ $idx === 2 ? '#0d9488' : '#e2e8f0' }}" stroke-width="1" stroke-dasharray="{{ $idx === 1 || $idx === 2 ? '3 3' : '' }}" />
                                                        <text x="194" y="{{ $yPos + 3 }}" font-size="8" font-family="monospace" fill="#475569">{{ $card['levels'][$idx] }}</text>
                                                    @endforeach
                                                    <rect x="85" y="45" width="98" height="25" fill="rgba(16,185,129,0.12)" />
                                                    <rect x="85" y="70" width="98" height="25" fill="rgba(244,63,94,0.10)" />
                                                    @foreach ([
                                                        [18, 86, 102, false], [30, 82, 95, true], [42, 75, 88, true], [54, 79, 92, false],
                                                        [66, 70, 84, true], [78, 65, 77, true], [90, 58, 72, true], [102, 62, 74, false],
                                                        [114, 52, 66, true], [126, 46, 58, true], [138, 49, 60, false], [150, 36, 51, true],
                                                        [162, 29, 44, true], [174, 23, 34, true]
                                                    ] as [$x, $top, $bot, $bull])
                                                        <line x1="{{ $x + 3 }}" y1="{{ $top - 5 }}" x2="{{ $x + 3 }}" y2="{{ $bot + 5 }}" stroke="{{ $bull ? '#0d9488' : '#e11d48' }}" stroke-width="1.2" />
                                                        <rect x="{{ $x }}" y="{{ $top }}" width="6" height="{{ $bot - $top }}" fill="{{ $bull ? '#10b981' : '#f43f5e' }}" rx="1" />
                                                    @endforeach
                                                </svg>
                                            </div>
                                        @elseif ($card['theme'] === 'ledger-dark')
                                            <ul class="mt-3 space-y-2 font-mono text-[10.5px]">
                                                @foreach ($card['orders'] as $order)
                                                    <li class="flex items-center justify-between border-b border-white/6 pb-1.5 last:border-b-0">
                                                        <div>
                                                            <p class="font-semibold {{ $loop->last ? 'text-[#2ee5b5]' : 'text-sky-400' }}">{{ $order['sym'] }}</p>
                                                            <p class="text-[10px] text-slate-400">{{ $order['range'] }}</p>
                                                        </div>
                                                        <span class="font-semibold {{ $loop->last ? 'text-[#2ee5b5]' : 'text-slate-500' }}">{{ $order['date'] }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>

                                    {{-- Testimony quote & author footer --}}
                                    <div class="flex flex-1 flex-col justify-between p-5">
                                        <p class="text-sm leading-relaxed text-slate-300">“{{ $card['quote'] }}”</p>

                                        <div class="mt-5 flex items-center gap-3 border-t border-white/8 pt-4">
                                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/10 text-xs font-bold text-white">{{ $card['initials'] }}</span>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs font-semibold text-white">{{ $card['author'] }}</p>
                                                <p class="mt-0.5 text-[11px] text-slate-500">
                                                    {{ $card['date'] }}
                                                    <span aria-hidden="true"> · </span>
                                                    <span class="font-mono font-semibold text-[#2ee5b5]">{{ $card['paid'] }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <p data-carousel-status class="visually-hidden" role="status" aria-live="polite"></p>
                        <nav data-carousel-markers class="mt-6 flex items-center justify-center gap-2" aria-label="Choose testimony slide"></nav>
                    </div>
                </div>
            </section>

            {{-- How payouts work --}}
            <section id="how-it-works" class="scroll-mt-20 border-t border-white/8 py-20 sm:py-24">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-2xl text-center">
                        <p class="text-xs font-semibold tracking-[0.14em] text-[#2ee5b5] uppercase">How It Works</p>
                        <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-balance text-white sm:text-4xl">Get paid out in three clean steps</h2>
                    </div>

                    <ol class="mt-14 grid gap-6 md:grid-cols-3">
                        @foreach ($steps as $step)
                            <li class="obsidian-card rounded-3xl p-6 sm:p-7">
                                <span class="flex size-10 items-center justify-center rounded-full bg-[#2ee5b5] text-sm font-extrabold text-[#041510]">{{ $loop->iteration }}</span>
                                <h3 class="mt-5 text-lg font-bold text-white">{{ $step['title'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $step['body'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            {{-- Call to action --}}
            <section class="px-4 pb-20 sm:px-6 sm:pb-28 lg:px-8">
                <div class="relative isolate mx-auto max-w-6xl overflow-hidden rounded-3xl border border-[#2ee5b5]/25 bg-linear-to-br from-[#0c1d1a] via-[#091116] to-[#070a0e] px-6 py-14 text-center shadow-2xl sm:px-12 sm:py-20">
                    <div class="hero-grid absolute inset-0 -z-10 opacity-70" aria-hidden="true"></div>
                    <div class="absolute -top-24 left-1/2 -z-10 size-80 -translate-x-1/2 rounded-full bg-[#2ee5b5]/15 blur-3xl" aria-hidden="true"></div>

                    <p class="text-xs font-semibold tracking-[0.14em] text-[#2ee5b5] uppercase">Start Settling Faster</p>
                    <h2 class="mx-auto mt-3 max-w-2xl text-3xl font-extrabold tracking-tight text-balance text-white sm:text-5xl">Ready to claim your next payout?</h2>
                    <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-pretty text-slate-300 sm:text-lg">
                        Open your {{ $appName }} wallet in minutes and withdraw to Cash App, Zelle, PayPal, or Crypto (USDT TRC20).
                    </p>

                    <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('withdraw') }}" class="inline-flex w-full max-w-xs items-center justify-center rounded-full bg-[#2ee5b5] px-7 py-3.5 text-sm font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/20 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:w-auto">
                                Request Payout Now
                            </a>
                            <a href="{{ route('dashboard') }}" class="inline-flex w-full max-w-xs items-center justify-center rounded-full border border-white/15 bg-white/5 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:w-auto">
                                Open Dashboard
                            </a>
                        @else
                            <a href="{{ $getStartedUrl }}" class="inline-flex w-full max-w-xs items-center justify-center rounded-full bg-[#2ee5b5] px-7 py-3.5 text-sm font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/20 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:w-auto">
                                Create Payout Account
                            </a>
                            <a href="{{ $signInUrl }}" class="inline-flex w-full max-w-xs items-center justify-center rounded-full border border-white/15 bg-white/5 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:w-auto">
                                Sign In
                            </a>
                        @endauth
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="border-t border-white/8 bg-[#050709]">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 pt-8 pb-24 text-sm text-slate-400 sm:flex-row sm:px-6 lg:px-8">
                <x-app-logo />
                <div class="flex flex-wrap items-center gap-6 text-xs text-slate-400">
                    <a href="#live-trading" class="transition hover:text-white">Live Charts</a>
                    <a href="#payout-engine" class="transition hover:text-white">Payout Engine</a>
                    <a href="#testimonies" class="transition hover:text-white">Receipts</a>
                    <a href="{{ $signInUrl }}" class="transition hover:text-white">Sign in</a>
                </div>
                <p class="text-xs text-slate-500">&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
            </div>
        </footer>

        <x-chat-widget />
    </body>
</html>
