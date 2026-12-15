@props(['label', 'value', 'icon', 'hint' => null, 'tone' => 'slate'])

@php
    $iconClasses = match ($tone) {
        'emerald' => 'bg-[#2ee5b5]/12 text-[#2ee5b5] ring-[#2ee5b5]/25',
        'blue' => 'bg-sky-500/12 text-sky-400 ring-sky-400/25',
        default => 'bg-white/6 text-slate-300 ring-white/10',
    };
@endphp

<div {{ $attributes->class('obsidian-card min-w-0 rounded-2xl p-4 sm:p-6') }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-slate-400">{{ $label }}</p>
        <span class="hidden size-10 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset sm:flex {{ $iconClasses }}">
            <x-icon :name="$icon" />
        </span>
    </div>
    <p class="mt-3 text-xl font-bold tracking-tight wrap-break-word text-white tabular-nums sm:text-2xl xl:text-3xl">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-xs text-slate-400">{{ $hint }}</p>
    @endif
</div>
