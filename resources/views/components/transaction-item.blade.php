@use('Illuminate\Support\Number')

@props(['transaction'])

<li class="flex items-center gap-3 px-5 py-4 sm:gap-4 sm:px-6">
    <span @class([
        'flex size-10 shrink-0 items-center justify-center rounded-full ring-1 ring-inset',
        'bg-[#2ee5b5]/12 text-[#2ee5b5] ring-[#2ee5b5]/20' => $transaction->isCredit(),
        'bg-white/6 text-slate-300 ring-white/10' => ! $transaction->isCredit(),
    ])>
        <x-icon :name="$transaction->isCredit() ? 'arrow-down-left' : 'arrow-up-right'" class="size-4" />
    </span>
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-medium text-white">{{ $transaction->title() }}</p>
        <p class="truncate text-xs text-slate-400">
            {{ $transaction->created_at->format('M j, Y · g:i A') }}
            @if ($transaction->destination)
                · {{ $transaction->destination }}
            @endif
            @if ($transaction->reference)
                · Ref {{ $transaction->reference }}
            @endif
        </p>
    </div>
    <div class="flex flex-col items-end gap-1">
        <span @class([
            'font-mono text-sm font-semibold whitespace-nowrap tabular-nums',
            'text-[#2ee5b5]' => $transaction->isCredit(),
            'text-white' => ! $transaction->isCredit(),
        ])>{{ $transaction->isCredit() ? '+' : '−' }}{{ Number::currency($transaction->amount_in_cents / 100) }}</span>
        <x-transaction-status-badge :status="$transaction->status" />
    </div>
</li>
