@use('App\Http\Requests\StoreWithdrawalRequest')
@use('App\PayoutMethod')
@use('Illuminate\Support\Number')

@php
    $selectedMethod = PayoutMethod::tryFrom((string) old('method')) ?? $payoutMethods[0];
    $canWithdraw = $availableBalanceInCents >= StoreWithdrawalRequest::MIN_AMOUNT * 100;
@endphp

<x-layouts.app title="Withdraw">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Withdraw</h1>
        <p class="mt-1 text-slate-400">Request a fast payout to Cash App, Zelle, PayPal or crypto (USDT TRC20).</p>
    </div>

    <div class="mt-8 grid grid-cols-1 items-start gap-6 lg:grid-cols-5">
        {{-- Payout request --}}
        <section class="obsidian-card rounded-2xl p-5 sm:p-6 lg:col-span-3" aria-labelledby="request-heading">
            <div class="flex flex-col gap-4 rounded-xl border border-[#2ee5b5]/30 bg-linear-to-br from-[#0e2722] via-[#0a1a18] to-[#080f14] p-4 text-white sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-[#2ee5b5]">Available to withdraw</p>
                    <p class="text-2xl font-extrabold tracking-tight tabular-nums">{{ Number::currency($availableBalanceInCents / 100) }}</p>
                </div>
                <a href="{{ route('wallet') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#2ee5b5] hover:text-[#55f2c8]">
                    View wallet
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>

            <h2 id="request-heading" class="mt-6 text-lg font-semibold text-white">Request a payout</h2>

            @unless ($canWithdraw)
                <p class="mt-2 rounded-xl border border-amber-500/25 bg-amber-500/10 px-4 py-3 text-sm text-amber-200">You need at least {{ Number::currency(StoreWithdrawalRequest::MIN_AMOUNT) }} available to request a withdrawal.</p>
            @endunless

            <form method="POST" action="{{ route('withdraw.store') }}" data-confirm="Request this withdrawal? The amount will be reserved until our team reviews it." class="mt-5 space-y-5">
                @csrf

                <fieldset>
                    <legend class="text-sm font-medium text-slate-300">Payout method</legend>
                    <div class="mt-2 grid grid-cols-2 gap-3">
                        @foreach ($payoutMethods as $method)
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-white/12 bg-[#070a0e] px-4 py-3 text-sm font-medium text-slate-200 transition hover:border-white/25 has-checked:border-[#2ee5b5] has-checked:bg-[#2ee5b5]/10 has-checked:text-[#2ee5b5] has-checked:ring-1 has-checked:ring-[#2ee5b5] has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-[#2ee5b5]">
                                <input
                                    type="radio"
                                    name="method"
                                    value="{{ $method->value }}"
                                    data-payout-method
                                    data-placeholder="{{ $method->destinationPlaceholder() }}"
                                    data-instructions="{{ $method->destinationInstructions() }}"
                                    @checked($selectedMethod === $method)
                                    class="size-4 accent-[#2ee5b5]"
                                >
                                {{ $method->label() }}
                            </label>
                        @endforeach
                    </div>
                    @error('method')
                        <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </fieldset>

                <x-input-field label="Send to" name="destination" :placeholder="$selectedMethod->destinationPlaceholder()" :hint="$selectedMethod->destinationInstructions()" autocomplete="off" maxlength="255" required />

                <x-input-field label="Amount (USD)" name="amount" type="number" inputmode="decimal" step="0.01" :min="StoreWithdrawalRequest::MIN_AMOUNT" :max="number_format($availableBalanceInCents / 100, 2, '.', '')" placeholder="0.00" required />

                <button type="submit" @disabled(! $canWithdraw) class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#2ee5b5] px-4 py-3 text-sm font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/15 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] disabled:cursor-not-allowed disabled:opacity-50">
                    <x-icon name="withdraw" class="size-4" />
                    Request withdrawal
                </button>
            </form>
        </section>

        {{-- Recent requests --}}
        <section class="obsidian-card rounded-2xl lg:col-span-2" aria-labelledby="requests-heading">
            <div class="border-b border-white/8 px-5 py-4 sm:px-6">
                <h2 id="requests-heading" class="text-lg font-semibold text-white">Your requests</h2>
                <p class="text-xs text-slate-400">Pending requests are verified by our payout desk, usually within a business day.</p>
            </div>

            @if ($withdrawals->isEmpty())
                <div class="flex flex-col items-center px-6 py-12 text-center">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-white/5 text-slate-500">
                        <x-icon name="withdraw" class="size-6" />
                    </span>
                    <p class="mt-3 text-sm font-semibold text-white">No withdrawals yet</p>
                    <p class="mt-1 text-xs text-slate-400">Your payout requests will appear here.</p>
                </div>
            @else
                <ul class="divide-y divide-white/6">
                    @foreach ($withdrawals as $withdrawal)
                        <x-transaction-item :transaction="$withdrawal" />
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-layouts.app>
