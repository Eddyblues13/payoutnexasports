@use('App\BookingStatus')

@props(['status'])

<span {{ $attributes->class([
    'rounded-full px-2 py-0.5 text-[11px] font-semibold whitespace-nowrap ring-1 ring-inset',
    'bg-amber-400/12 text-amber-300 ring-amber-400/25' => $status === BookingStatus::Pending,
    'bg-[#2ee5b5]/12 text-[#2ee5b5] ring-[#2ee5b5]/25' => $status === BookingStatus::Confirmed,
    'bg-white/6 text-slate-400 ring-white/10' => $status === BookingStatus::Cancelled,
]) }}>{{ $status->label() }}</span>
