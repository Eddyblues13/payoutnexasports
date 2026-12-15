@use('App\TransactionType')
@use('Illuminate\Support\Number')

@php
    $typeFilters = [
        ['value' => null, 'label' => 'All'],
        ['value' => TransactionType::Credit, 'label' => 'Credits'],
        ['value' => TransactionType::Withdrawal, 'label' => 'Withdrawals'],
    ];
@endphp

<x-layouts.app title="Wallet">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Wallet</h1>
        <p class="mt-1 text-slate-400">Your payout balance breakdown and full settlement ledger.</p>
    </div>

    {{-- Balance breakdown --}}
    <div class="mt-8 grid grid-cols-1 gap-4 lg:grid-cols-3 lg:gap-6">
        <div class="relative flex min-w-0 flex-col justify-between overflow-hidden rounded-2xl border border-[#2ee5b5]/30 bg-linear-to-br from-[#0e2722] via-[#0a1a18] to-[#080f14] p-5 text-white shadow-xl sm:p-6">
            <div class="absolute -top-16 -right-16 size-44 rounded-full bg-[#2ee5b5]/15 blur-2xl" aria-hidden="true"></div>
            <div class="relative">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-[#2ee5b5]">Available Balance</p>
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#2ee5b5]/15 text-[#2ee5b5] ring-1 ring-[#2ee5b5]/30 ring-inset">
                        <x-icon name="wallet" />
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold tracking-tight wrap-break-word tabular-nums sm:text-4xl">{{ Number::currency($availableBalanceInCents / 100) }}</p>
                <p class="mt-2 text-xs text-slate-300">Credited funds minus completed and pending withdrawals</p>
            </div>
            <a href="{{ route('withdraw') }}" class="relative mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#2ee5b5] px-4 py-2.5 text-sm font-bold text-[#041510] shadow-sm transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                <x-icon name="withdraw" class="size-4" />
                Withdraw Funds
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 lg:col-span-2 lg:gap-6">
            <x-stat-card label="Total Credited" :value="Number::currency($totalCreditedInCents / 100)" hint="All-time completed credits" icon="arrow-down-left" tone="emerald" />
            <x-stat-card label="Total Withdrawn" :value="Number::currency($totalWithdrawnInCents / 100)" hint="Completed payouts" icon="arrow-up-right" />
            <x-stat-card label="Pending Withdrawals" :value="Number::currency($pendingWithdrawalsInCents / 100)" hint="Reserved until our team reviews them" icon="clock" />
            <x-stat-card label="Pending Credits" :value="Number::currency($pendingCreditsInCents / 100)" hint="Added once they are approved" icon="clock" tone="blue" />
        </div>
    </div>

    {{-- Transaction history --}}
    <section class="obsidian-card mt-8 rounded-2xl" aria-labelledby="history-heading">
        <div class="flex flex-col gap-3 border-b border-white/8 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <h2 id="history-heading" class="text-lg font-semibold text-white">Transaction History</h2>

            <nav aria-label="Filter by type">
                <ul class="flex gap-2">
                    @foreach ($typeFilters as $filter)
                        @php($isActive = $type === $filter['value'])
                        <li>
                            <a
                                href="{{ route('wallet', array_filter(['type' => $filter['value']?->value])) }}"
                                @if ($isActive) aria-current="true" @endif
                                @class([
                                    'inline-flex rounded-full px-3.5 py-1.5 text-sm font-semibold whitespace-nowrap transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]',
                                    'bg-[#2ee5b5] text-[#041510]' => $isActive,
                                    'border border-white/10 bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white' => ! $isActive,
                                ])
                            >{{ $filter['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        @if ($transactions->isEmpty())
            <div class="flex flex-col items-center px-6 py-16 text-center">
                <span class="flex size-14 items-center justify-center rounded-2xl bg-white/5 text-slate-500">
                    <x-icon name="inbox" class="size-7" />
                </span>
                <p class="mt-4 font-semibold text-white">No transactions yet</p>
                <p class="mt-1 max-w-sm text-sm text-slate-400">
                    {{ $type ? 'Nothing matches this filter yet.' : 'Your credits and withdrawals will show up here as soon as they happen.' }}
                </p>
            </div>
        @else
            <ul class="divide-y divide-white/6">
                @foreach ($transactions as $transaction)
                    <x-transaction-item :transaction="$transaction" />
                @endforeach
            </ul>

            @if ($transactions->hasPages())
                <div class="border-t border-white/8 px-5 py-4 sm:px-6">
                    {{ $transactions->links() }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.app>
