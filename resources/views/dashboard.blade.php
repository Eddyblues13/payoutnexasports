@use('Illuminate\Support\Number')

<x-layouts.app title="Dashboard">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Dashboard</h1>
            <p class="mt-1 text-slate-400">Welcome back, {{ $firstName }}</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full border border-[#2ee5b5]/30 bg-[#2ee5b5]/10 px-3 py-1 text-xs font-semibold text-[#2ee5b5]">
            <span class="size-1.5 rounded-full bg-[#2ee5b5]" aria-hidden="true"></span>
            Payout Queue Online
        </span>
    </div>

    {{-- Balance overview --}}
    <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-3 lg:gap-6">
        <div class="relative col-span-2 overflow-hidden rounded-2xl border border-[#2ee5b5]/30 bg-linear-to-br from-[#0e2722] via-[#0a1a18] to-[#080f14] p-5 text-white shadow-xl sm:p-6 md:col-span-1">
            <div class="absolute -top-16 -right-16 size-44 rounded-full bg-[#2ee5b5]/15 blur-2xl" aria-hidden="true"></div>
            <div class="relative flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-[#2ee5b5]">Available Balance</p>
                <span class="flex size-10 items-center justify-center rounded-xl bg-[#2ee5b5]/15 text-[#2ee5b5] ring-1 ring-[#2ee5b5]/30 ring-inset">
                    <x-icon name="wallet" />
                </span>
            </div>
            <p class="relative mt-3 text-3xl font-extrabold tracking-tight text-white tabular-nums sm:text-4xl">{{ Number::currency($availableBalanceInCents / 100) }}</p>
            <p class="relative mt-2 text-xs text-slate-300">Ready to withdraw</p>
        </div>

        <div class="obsidian-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-slate-400">Total Credited</p>
                <span class="hidden size-10 items-center justify-center rounded-xl bg-[#2ee5b5]/12 text-[#2ee5b5] ring-1 ring-[#2ee5b5]/25 ring-inset sm:flex">
                    <x-icon name="arrow-down-left" />
                </span>
            </div>
            <p class="mt-3 text-xl font-bold tracking-tight text-[#2ee5b5] tabular-nums sm:text-3xl">{{ Number::currency($totalCreditedInCents / 100) }}</p>
            <p class="mt-2 text-xs text-slate-400">All-time credits</p>
        </div>

        <div class="obsidian-card rounded-2xl p-4 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-slate-400">Total Withdrawn</p>
                <span class="hidden size-10 items-center justify-center rounded-xl bg-white/6 text-slate-300 ring-1 ring-white/10 ring-inset sm:flex">
                    <x-icon name="arrow-up-right" />
                </span>
            </div>
            <p class="mt-3 text-xl font-bold tracking-tight text-white tabular-nums sm:text-3xl">{{ Number::currency($totalWithdrawnInCents / 100) }}</p>
            <p class="mt-2 text-xs text-slate-400">Completed payouts</p>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="mt-6 grid grid-cols-2 gap-3 sm:flex sm:flex-wrap">
        <a href="{{ route('withdraw') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#2ee5b5] px-5 py-3 text-sm font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/15 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
            <x-icon name="withdraw" class="size-4" />
            Withdraw
        </a>
        <a href="{{ route('deposit') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#2ee5b5]/30 bg-[#2ee5b5]/10 px-5 py-3 text-sm font-semibold text-[#2ee5b5] transition hover:bg-[#2ee5b5]/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
            <x-icon name="circle-plus" class="size-4" />
            Add Funds
        </a>
        <a href="{{ route('wallet') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-[#0c1015] px-5 py-3 text-sm font-semibold text-slate-200 transition hover:border-white/20 hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
            <x-icon name="wallet" class="size-4" />
            View Wallet
        </a>
        <button type="button" data-open-chat class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-[#0c1015] px-5 py-3 text-sm font-semibold text-slate-200 transition hover:border-white/20 hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
            <x-icon name="chat" class="size-4" />
            Contact Support
        </button>
    </div>

    {{-- Live Trading Graphics Desk inside Dashboard --}}
    <section data-live-chart="dashboard" data-chart-variant="full" data-default-asset="XAUUSD" data-default-timeframe="15M" class="obsidian-card mt-8 rounded-2xl p-4 sm:p-6" aria-labelledby="live-market-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/8 pb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-[#2ee5b5]" aria-hidden="true"></span>
                    <h2 id="live-market-heading" class="text-base font-bold text-white">Live Market &amp; Payout Feed</h2>
                </div>
                <p class="mt-0.5 text-xs text-slate-400">Real-time candlesticks and target levels synchronized with your payout wallet.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="flex items-center gap-1" role="group" aria-label="Select trading asset">
                    @foreach (['XAUUSD' => 'XAU/USD', 'BTCUSD' => 'BTC/USD', 'EURUSD' => 'EUR/USD'] as $key => $label)
                        <button
                            type="button"
                            data-chart-asset="{{ $key }}"
                            aria-pressed="{{ $key === 'XAUUSD' ? 'true' : 'false' }}"
                            @if ($key === 'XAUUSD') data-active @endif
                            class="rounded-full border border-white/10 bg-[#070a0e] px-3 py-1 text-xs font-semibold text-slate-400 transition hover:text-white data-active:border-[#2ee5b5]/40 data-active:bg-[#2ee5b5]/15 data-active:text-[#2ee5b5]"
                        >{{ $label }}</button>
                    @endforeach
                </div>

                <div class="flex items-center rounded-full border border-white/10 bg-[#070a0e] p-0.5" role="group" aria-label="Chart timeframe">
                    @foreach (['5M', '15M', '1H'] as $tf)
                        <button
                            type="button"
                            data-chart-tf="{{ $tf }}"
                            aria-pressed="{{ $tf === '15M' ? 'true' : 'false' }}"
                            @if ($tf === '15M') data-active @endif
                            class="rounded-full px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-400 transition hover:text-white data-active:bg-[#2ee5b5] data-active:text-[#041510]"
                        >{{ $tf }}</button>
                    @endforeach
                </div>

                <button type="button" data-chart-live-toggle class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[11px] font-medium text-slate-300 transition hover:text-white">
                    Pause live
                </button>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-baseline gap-2.5">
                <span data-chart-pair class="text-base font-bold text-white">XAU/USD</span>
                <span data-chart-price class="font-mono text-lg font-bold text-white tabular-nums">3,786.40</span>
                <span data-chart-change class="rounded-full bg-[#2ee5b5]/15 px-2 py-0.5 font-mono text-[11px] font-semibold text-[#2ee5b5]">+2.48%</span>
            </div>
            <p data-chart-ohlc class="font-mono text-xs text-slate-400 tabular-nums">O 3,781.20  H 3,789.40  L 3,779.80  C 3,786.40</p>
        </div>

        <div class="mt-3 overflow-hidden rounded-xl border border-white/8 bg-[#06090d] p-2">
            <canvas data-chart-canvas class="block h-56 w-full cursor-crosshair sm:h-64" role="img" aria-label="Live market candlestick chart for your payout dashboard"></canvas>
        </div>
    </section>

    <div class="mt-8 grid grid-cols-1 items-start gap-6 xl:grid-cols-3">
        {{-- Recent activity --}}
        <section class="obsidian-card rounded-2xl xl:col-span-2" aria-labelledby="recent-activity-heading">
            <div class="flex items-center justify-between gap-3 border-b border-white/8 px-5 py-4 sm:px-6">
                <h2 id="recent-activity-heading" class="text-lg font-semibold text-white">Recent Activity</h2>
                <a href="{{ route('wallet') }}" class="text-sm font-semibold text-[#2ee5b5] hover:text-[#55f2c8]">View all</a>
            </div>

            @if ($recentTransactions->isEmpty())
                <div class="flex flex-col items-center px-6 py-16 text-center">
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-white/5 text-slate-500">
                        <x-icon name="inbox" class="size-7" />
                    </span>
                    <p class="mt-4 font-semibold text-white">No transactions yet</p>
                    <p class="mt-1 max-w-sm text-sm text-slate-400">Your credits and withdrawals will show up here as soon as they happen.</p>
                </div>
            @else
                <ul class="divide-y divide-white/6">
                    @foreach ($recentTransactions as $transaction)
                        <x-transaction-item :transaction="$transaction" />
                    @endforeach
                </ul>
            @endif
        </section>

        <div class="grid grid-cols-1 items-start gap-6 sm:grid-cols-2 xl:grid-cols-1">
            {{-- Next booking --}}
            <section class="obsidian-card rounded-2xl p-5 sm:p-6" aria-labelledby="next-booking-heading">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="next-booking-heading" class="text-base font-semibold text-white">Next Booking</h2>
                    <a href="{{ route('bookings') }}" class="text-sm font-semibold text-[#2ee5b5] hover:text-[#55f2c8]">{{ $nextBooking ? 'View all' : 'Book a session' }}</a>
                </div>

                @if ($nextBooking)
                    <div class="mt-4 flex items-start gap-4">
                        <div class="flex w-14 shrink-0 flex-col items-center rounded-xl bg-[#2ee5b5]/12 py-2 text-[#2ee5b5]">
                            <span class="text-[11px] font-semibold uppercase">{{ $nextBooking->scheduled_for->format('M') }}</span>
                            <span class="text-xl leading-none font-bold">{{ $nextBooking->scheduled_for->format('j') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-white">{{ $nextBooking->topic }}</p>
                            <p class="mt-0.5 text-xs text-slate-400">{{ $nextBooking->scheduled_for->format('l · g:i A') }} UTC</p>
                            <x-booking-status-badge :status="$nextBooking->status" class="mt-2 inline-block" />
                        </div>
                    </div>
                @else
                    <p class="mt-3 text-sm text-slate-400">No upcoming bookings. Book a session whenever you'd like payout verification help from our team.</p>
                @endif
            </section>

            {{-- Latest tips --}}
            <section class="obsidian-card rounded-2xl p-5 sm:p-6" aria-labelledby="latest-tips-heading">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="latest-tips-heading" class="text-base font-semibold text-white">Latest Tips</h2>
                    <a href="{{ route('tips') }}" class="text-sm font-semibold text-[#2ee5b5] hover:text-[#55f2c8]">View all</a>
                </div>

                @if ($latestTips->isEmpty())
                    <p class="mt-3 text-sm text-slate-400">New payout guides from our team will appear here.</p>
                @else
                    <ul class="mt-2 divide-y divide-white/6">
                        @foreach ($latestTips as $tip)
                            <li>
                                <a href="{{ route('tips.show', $tip) }}" class="group flex items-start gap-3 py-3 focus-visible:outline-2 focus-visible:outline-[#2ee5b5]">
                                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-amber-400/12 text-amber-400">
                                        <x-icon name="lightbulb" class="size-4" />
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-medium text-white group-hover:text-[#2ee5b5]">{{ $tip->title }}</span>
                                        <span class="mt-0.5 block text-xs text-slate-400">{{ $tip->published_at->format('M j, Y') }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
