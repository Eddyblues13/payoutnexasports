@use('App\TransactionStatus')

@props(['status'])

<span {{ $attributes->class([
    'rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset',
    'bg-[#2ee5b5]/12 text-[#2ee5b5] ring-[#2ee5b5]/25' => $status === TransactionStatus::Completed,
    'bg-amber-400/12 text-amber-300 ring-amber-400/25' => $status === TransactionStatus::Pending,
    'bg-rose-400/12 text-rose-300 ring-rose-400/25' => $status === TransactionStatus::Failed,
]) }}>{{ $status->label() }}</span>
